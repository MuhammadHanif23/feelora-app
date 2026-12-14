<?php

use App\Models\Conversation;
use App\Models\Letter;
use App\Models\User;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;

it('menampilkan landing page dengan bagian tentang dan statistik', function () {
    $this->get('/')->assertOk()
        ->assertSee('Tentang Feelora')
        ->assertSee('Feelora dalam angka');
});

it('mengarahkan dashboard sesuai peran', function () {
    $this->actingAs(User::factory()->create())->get('/dashboard')->assertRedirect(route('student.home'));
    $this->actingAs(User::factory()->counselor()->create())->get('/dashboard')->assertRedirect(route('counselor.dashboard'));
    $this->actingAs(User::factory()->admin()->create())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
});

it('menolak mahasiswa membuka area konselor dan admin', function () {
    $student = User::factory()->create();
    $this->actingAs($student)->get('/ruang-konselor')->assertRedirect(route('student.home'));
    $this->actingAs($student)->get('/admin')->assertRedirect(route('student.home'));
});

it('alur kotak surat: pending -> dijawab -> terlihat di riwayat mahasiswa', function () {
    $student = User::factory()->create();
    $counselor = User::factory()->counselor()->create();

    $this->actingAs($student)->post('/app/surat', [
        'subject' => 'Aku lelah sekali',
        'body' => 'Akhir-akhir ini aku merasa sangat lelah dengan semua tugas kuliah.',
        'mood' => 'sedih',
    ])->assertRedirect();

    $letter = Letter::firstOrFail();
    expect($letter->status)->toBe('pending')->and($letter->user_id)->toBe($student->id);

    // konselor melihat kode, bukan identitas
    $this->actingAs($counselor)->get('/ruang-konselor/surat/'.$letter->id)
        ->assertOk()->assertSee($letter->code)->assertDontSee($student->email);

    $this->actingAs($counselor)->post('/ruang-konselor/surat/'.$letter->id.'/balas', [
        'reply' => 'Terima kasih sudah bercerita, kamu sudah berusaha keras.',
    ])->assertRedirect();

    expect($letter->fresh()->status)->toBe('dijawab');

    $this->actingAs($student)->get('/app/riwayat?tab=surat')
        ->assertOk()->assertSee('Dijawab')->assertSee('Terima kasih sudah bercerita');
});

it('chatbot memakai balasan cadangan saat OpenRouter belum diatur, lalu judul bisa diganti dan dihapus', function () {
    config(['services.openrouter.api_key' => null]);
    $student = User::factory()->create();

    $id = $this->actingAs($student)->postJson('/app/chat', ['type' => 'bot'])->assertOk()->json('id');

    $res = $this->actingAs($student)->postJson("/app/chat/{$id}/messages", ['body' => 'Aku cemas soal skripsi'])
        ->assertOk()->json();
    expect($res['messages'])->toHaveCount(2)->and($res['ai_online'])->toBeFalse();

    $this->actingAs($student)->patchJson("/app/chat/{$id}", ['title' => 'Curhat skripsi'])->assertOk();
    expect(Conversation::find($id)->title)->toBe('Curhat skripsi');

    $this->actingAs($student)->deleteJson("/app/chat/{$id}")->assertOk();
    expect(Conversation::find($id))->toBeNull();
});

it('mengirim percakapan chatbot ke OpenRouter dan menyimpan balasannya', function () {
    config([
        'services.openrouter.api_key' => 'test-openrouter-key',
        'services.openrouter.model' => 'nousresearch/hermes-4-70b',
    ]);
    Http::fake([
        'https://openrouter.ai/api/v1/chat/completions' => Http::response([
            'choices' => [['message' => ['content' => 'Aku mendengarkan.']]],
        ]),
    ]);
    $student = User::factory()->create();
    $id = $this->actingAs($student)->postJson('/app/chat', ['type' => 'bot'])->assertOk()->json('id');

    $this->actingAs($student)->postJson("/app/chat/{$id}/messages", ['body' => 'Aku sedang cemas'])
        ->assertOk()->assertJsonPath('ai_online', true)->assertJsonPath('messages.1.body', 'Aku mendengarkan.');

    Http::assertSent(function (ClientRequest $request) {
        $messages = $request->data()['messages'];

        return $request->url() === 'https://openrouter.ai/api/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer test-openrouter-key')
            && $request->data()['model'] === 'nousresearch/hermes-4-70b'
            && $messages[0]['role'] === 'system'
            && $messages[count($messages) - 1] === ['role' => 'user', 'content' => 'Aku sedang cemas'];
    });
});

it('memakai balasan cadangan jika OpenRouter mengembalikan error', function () {
    config(['services.openrouter.api_key' => 'test-openrouter-key']);
    Http::fake([
        'https://openrouter.ai/api/v1/chat/completions' => Http::response([], 503),
    ]);
    $student = User::factory()->create();
    $id = $this->actingAs($student)->postJson('/app/chat', ['type' => 'bot'])->assertOk()->json('id');

    $this->actingAs($student)->postJson("/app/chat/{$id}/messages", ['body' => 'Aku sedang cemas'])
        ->assertOk()->assertJsonPath('ai_online', false);
});

it('mahasiswa tidak bisa mengakses obrolan milik orang lain', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();
    $id = $this->actingAs($a)->postJson('/app/chat', ['type' => 'bot'])->json('id');

    $this->actingAs($b)->patchJson("/app/chat/{$id}", ['title' => 'x'])->assertForbidden();
    $this->actingAs($b)->deleteJson("/app/chat/{$id}")->assertForbidden();
});

it('obrolan mahasiswa dan konselor saling terlihat', function () {
    $student = User::factory()->create();
    $counselor = User::factory()->counselor()->create();

    $id = $this->actingAs($student)->postJson('/app/chat', ['type' => 'konselor', 'counselor_id' => $counselor->id, 'anonymous' => true])->json('id');
    $this->actingAs($student)->postJson("/app/chat/{$id}/messages", ['body' => 'Halo kak'])->assertOk();

    $this->actingAs($counselor)->postJson("/ruang-konselor/obrolan/{$id}/messages", ['body' => 'Halo, aku dengerin'])->assertOk();

    $poll = $this->actingAs($student)->getJson("/app/chat/{$id}/messages?after=0")->assertOk()->json('messages');
    expect($poll)->toHaveCount(1)->and($poll[0]['body'])->toBe('Halo, aku dengerin');
});

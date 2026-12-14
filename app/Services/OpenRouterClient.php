<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Klien OpenRouter untuk Teman AI Feelora (model Hermes dari Nous Research).
 * Dipanggil langsung dari server Laravel (tanpa perantara), jadi aman dipakai di hosting
 * selama server bisa membuat koneksi HTTPS keluar ke openrouter.ai.
 */
class OpenRouterClient
{
    public function configured(): bool
    {
        return filled(config('services.openrouter.api_key'));
    }

    /**
     * @param  array<int, array{role:string,content:string}>  $messages
     * @return array{reply:?string,status:?int,error:?string}
     */
    public function chat(array $messages): array
    {
        $apiKey = trim((string) config('services.openrouter.api_key'));
        if ($apiKey === '') {
            return ['reply' => null, 'status' => null, 'error' => 'OPENROUTER_API_KEY belum diisi'];
        }

        $models = array_values(array_unique(array_filter([
            config('services.openrouter.model'),
            config('services.openrouter.fallback_model'),
        ])));

        $result = ['reply' => null, 'status' => null, 'error' => 'Model OpenRouter belum diatur'];
        foreach ($models as $model) {
            $result = $this->request($apiKey, (string) $model, $messages);
            if ($result['reply'] !== null) {
                return $result;
            }
        }

        return $result;
    }

    /** @return array{reply:?string,status:?int,error:?string} */
    private function request(string $apiKey, string $model, array $messages): array
    {
        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withToken($apiKey)
                ->withHeaders([
                    'HTTP-Referer' => (string) config('app.url'),
                    'X-Title' => (string) config('app.name'),
                ])
                ->timeout((int) config('services.openrouter.timeout', 30))
                ->connectTimeout(10)
                ->post((string) config('services.openrouter.url'), [
                    'model' => $model,
                    'messages' => array_merge([[
                        'role' => 'system',
                        'content' => $this->systemPrompt(),
                    ]], $messages),
                    'temperature' => 0.7,
                    'max_tokens' => 700,
                    // Hermes 4 punya mode berpikir; matikan agar balasan cepat dan langsung.
                    'reasoning' => ['enabled' => false],
                ]);
        } catch (ConnectionException $e) {
            Log::warning('OpenRouter tidak bisa dihubungi.', ['model' => $model, 'error' => mb_substr($e->getMessage(), 0, 200)]);

            return ['reply' => null, 'status' => null, 'error' => 'Koneksi ke OpenRouter gagal'];
        }

        $status = $response->status();
        if (! $response->successful()) {
            Log::warning('Permintaan OpenRouter gagal.', [
                'model' => $model,
                'status' => $status,
                'body' => mb_substr((string) $response->body(), 0, 300),
            ]);

            return ['reply' => null, 'status' => $status, 'error' => 'OpenRouter HTTP '.$status];
        }

        $reply = $response->json('choices.0.message.content');
        if (is_string($reply)) {
            // Beberapa model Hermes menulis proses berpikir di dalam <think>…</think>; jangan tampilkan.
            $reply = preg_replace('/<think>.*?<\/think>/s', '', $reply) ?? $reply;
        }

        if (! is_string($reply) || trim($reply) === '') {
            Log::warning('OpenRouter tidak mengembalikan teks balasan.', ['model' => $model, 'status' => $status]);

            return ['reply' => null, 'status' => $status, 'error' => 'Respons OpenRouter tidak berisi teks balasan'];
        }

        return ['reply' => trim($reply), 'status' => $status, 'error' => null];
    }

    private function systemPrompt(): string
    {
        return 'Kamu adalah Teman AI Feelora, pendamping percakapan untuk mahasiswa. Jawab dalam bahasa Indonesia dengan hangat, empatik, dan ringkas. Dengarkan tanpa menghakimi, jangan mendiagnosis atau mengklaim sebagai tenaga profesional, dan jangan mendorong tindakan berbahaya. Jika pengguna menunjukkan risiko menyakiti diri atau bunuh diri, utamakan keselamatan dan dorong mereka segera menghubungi orang tepercaya atau layanan darurat. Jika perlu, ajak mereka mengambil satu langkah aman sekarang.';
    }
}

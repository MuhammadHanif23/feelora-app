<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Counselor;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

/* -------- Publik -------- */
Route::get('/', [PageController::class, 'home'])->name('home');
Route::redirect('/tentang', '/#tentang')->name('about');
Route::get('/konselor-kami', [PageController::class, 'counselors'])->name('counselors.public');
Route::get('/kuesioner', [PageController::class, 'quiz'])->name('quiz');

/* -------- Pengalihan sesuai peran -------- */
Route::get('/dashboard', [PageController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

/* -------- Profil (semua peran) -------- */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/* -------- Mahasiswa -------- */
Route::middleware(['auth', 'role:mahasiswa'])->prefix('app')->name('student.')->group(function () {
    Route::get('/', [Student\HomeController::class, 'index'])->name('home');
    Route::post('/mood', [Student\HomeController::class, 'mood'])->name('mood');

    Route::get('/chatbot', [Student\ChatController::class, 'bot'])->name('bot');
    Route::get('/konselor', [Student\ChatController::class, 'counselors'])->name('counselors');
    Route::post('/chat', [Student\ChatController::class, 'store'])->name('chat.store');
    Route::post('/chat/{conversation}/messages', [Student\ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{conversation}/messages', [Student\ChatController::class, 'poll'])->name('chat.poll');
    Route::patch('/chat/{conversation}', [Student\ChatController::class, 'rename'])->name('chat.rename');
    Route::delete('/chat/{conversation}', [Student\ChatController::class, 'destroy'])->name('chat.destroy');

    Route::get('/surat', [Student\LetterController::class, 'create'])->name('letter.create');
    Route::post('/surat', [Student\LetterController::class, 'store'])->middleware('throttle:6,1')->name('letter.store');
    Route::get('/riwayat', [Student\HistoryController::class, 'index'])->name('history');
    Route::post('/rating', [Student\RatingController::class, 'store'])->name('rating');
});

/* -------- Konselor -------- */
Route::middleware(['auth', 'role:konselor,admin'])->prefix('ruang-konselor')->name('counselor.')->group(function () {
    Route::get('/', [Counselor\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/surat', [Counselor\LetterController::class, 'index'])->name('letters');
    Route::get('/surat/{letter}', [Counselor\LetterController::class, 'show'])->name('letters.show');
    Route::post('/surat/{letter}/balas', [Counselor\LetterController::class, 'reply'])->name('letters.reply');

    Route::get('/obrolan', [Counselor\ChatController::class, 'index'])->name('chats');
    Route::post('/obrolan/{conversation}/messages', [Counselor\ChatController::class, 'send'])->name('chat.send');
    Route::get('/obrolan/{conversation}/messages', [Counselor\ChatController::class, 'poll'])->name('chat.poll');
    Route::patch('/obrolan/{conversation}', [Counselor\ChatController::class, 'rename'])->name('chat.rename');
    Route::delete('/obrolan/{conversation}', [Counselor\ChatController::class, 'destroy'])->name('chat.destroy');

    Route::get('/profil', [Counselor\ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profil', [Counselor\ProfileController::class, 'update'])->name('profile.update');
});

/* -------- Admin -------- */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users');
    Route::post('/pengguna', [Admin\UserController::class, 'store'])->name('users.store');
    Route::patch('/pengguna/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/pengguna/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/surat', [Admin\LetterController::class, 'index'])->name('letters');
});

require __DIR__.'/auth.php';

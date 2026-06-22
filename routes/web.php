<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/inbox',[MailController::class, 'inbox'])->name('mail.inbox');
    Route::get('/sent',[MailController::class, 'sent'])->name('mail.sent');
    Route::get('/drafts',[MailController::class, 'drafts'])->name('mail.drafts');
    Route::get('/trashes',[MailController::class, 'trashes'])->name('mail.trashes');
    Route::get('/mail/{mail}',     [MailController::class, 'show'])->name('mail.show');
    Route::get('/compose',         [MailController::class, 'compose'])->name('mail.compose');
    Route::post('/mail',           [MailController::class, 'send'])->name('mail.send');
    Route::patch('/mail/{mail}/trash', [MailController::class, 'trash'])->name('mail.trash');
    Route::delete('/mail/{mail}',  [MailController::class, 'destroy'])->name('mail.destroy');
});

require __DIR__.'/auth.php';

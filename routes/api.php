<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();

    Route::get('/inbox',           [MailController::class, 'inbox'])->name('mail.inbox');
    Route::get('/sent',            [MailController::class, 'sent'])->name('mail.sent');
    Route::get('/mail/{mail}',     [MailController::class, 'show'])->name('mail.show');
    Route::get('/compose',         [MailController::class, 'compose'])->name('mail.compose');
    Route::post('/mail',           [MailController::class, 'send'])->name('mail.send');
    Route::patch('/mail/{mail}/trash', [MailController::class, 'trash'])->name('mail.trash');
    Route::delete('/mail/{mail}',  [MailController::class, 'destroy'])->name('mail.destroy');

})->middleware('auth:sanctum');

<?php

use App\Http\Controllers\DeployWebhookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KidController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\PlayController;
use App\Http\Controllers\SpeechController;
use Illuminate\Support\Facades\Route;

Route::post('/deploy-webhook', [DeployWebhookController::class, 'handle'])->name('deploy-webhook');

Route::get('/tts', [SpeechController::class, 'show'])->middleware('throttle:120,1')->name('tts');

Route::get('/kids', [KidController::class, 'index'])->name('kids');
Route::post('/kids/{kid}/select', [KidController::class, 'select'])->name('kids.select');

Route::middleware('kid')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/stickers', [HomeController::class, 'stickers'])->name('stickers');
    Route::post('/grade', [HomeController::class, 'grade'])->name('grade');

    Route::get('/journey', [HomeController::class, 'legacyJourney']);
    Route::get('/journey/{subject}', [HomeController::class, 'journey'])->whereIn('subject', ['math', 'english'])->name('journey');

    Route::get('/play/{subject}', [PlayController::class, 'continue'])->whereIn('subject', ['math', 'english'])->name('play.continue');
    Route::get('/play/{subject}/{station}', [PlayController::class, 'show'])->whereIn('subject', ['math', 'english'])->whereNumber('station')->name('play');
    Route::post('/rounds/{round}/finish', [PlayController::class, 'finish'])->name('rounds.finish');
});

Route::post('/parent/unlock', [ParentController::class, 'unlock'])->name('parent.unlock');
Route::middleware('parent.unlocked')->group(function () {
    Route::get('/parent', [ParentController::class, 'show'])->name('parent');
    Route::post('/parent/lock', [ParentController::class, 'lock'])->name('parent.lock');
    Route::post('/parent/kids', [ParentController::class, 'storeKid'])->name('parent.kids.store');
    Route::put('/parent/kids/{kid}', [ParentController::class, 'updateKid'])->name('parent.kids.update');
    Route::delete('/parent/kids/{kid}', [ParentController::class, 'destroyKid'])->name('parent.kids.destroy');
    Route::post('/parent/kids/{kid}/unlock-to', [ParentController::class, 'unlockTo'])->name('parent.unlock-to');
    Route::post('/parent/kids/{kid}/reset', [ParentController::class, 'reset'])->name('parent.reset');
});

<?php

use App\Http\Controllers\DemoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\QueueDemoController;
use App\Http\Controllers\ReverbDemoController;
use App\Http\Controllers\SsrDemoController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('home');

Route::resource('posts', PostController::class);

Route::get('/demos', [DemoController::class, 'index'])->name('demos.index');
Route::get('/demos/ssr', SsrDemoController::class)->name('demos.ssr');
Route::get('/demos/reverb', [ReverbDemoController::class, 'show'])->name('demos.reverb');
Route::post('/demos/reverb/pings', [ReverbDemoController::class, 'storePing'])->name('demos.reverb.pings.store');
Route::get('/demos/queue', [QueueDemoController::class, 'show'])->name('demos.queue');
Route::post('/demos/queue/runs', [QueueDemoController::class, 'storeRun'])->name('demos.queue.runs.store');

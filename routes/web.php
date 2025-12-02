<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimulationController;

Route::get('/', function () {
    return view('simulation');
})->name('home');

Route::get('/simulation', [SimulationController::class, 'showForm'])->name('simulation.form');
Route::post('/simulate', [SimulationController::class, 'runSimulation'])->name('simulation.run');
Route::get('/results', function () {
    return view('results');
})->name('results');
Route::get('/test-queue', [App\Http\Controllers\TestController::class, 'testQueueData'])->name('test.queue');

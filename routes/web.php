<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FibonacciController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\PivotController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::redirect('/calculator', '/pivot')->name('calculator');

Route::get('/pivot', [PivotController::class, 'create'])->name('pivot.create');
Route::post('/pivot', [PivotController::class, 'store'])->name('pivot.store');
Route::get('/fibonacci', [FibonacciController::class, 'create'])->name('fibonacci.create');
Route::post('/fibonacci', [FibonacciController::class, 'store'])->name('fibonacci.store');

Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
Route::get('/history/{calculation}', [HistoryController::class, 'show'])->name('history.show');
Route::patch('/history/{calculation}/notes', [HistoryController::class, 'updateNotes'])->name('history.notes.update');
Route::delete('/history/{calculation}', [HistoryController::class, 'destroy'])->name('history.destroy');

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');

Route::resource('instruments', InstrumentController::class)->except(['show']);
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');



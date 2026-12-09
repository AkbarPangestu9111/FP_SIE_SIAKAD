<?php

use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DrillDownController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\WhatIfController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/drilldown', [DrillDownController::class, 'index'])->name('drilldown');
Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis');

Route::get('/whatif', [WhatIfController::class, 'index'])->name('whatif');
Route::get('/whatif/hitung', [WhatIfController::class, 'hitung'])->name('whatif.hitung');

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');

Route::get('/export/kpi-prodi', [ExportController::class, 'kpiProdi'])->name('export.kpi');

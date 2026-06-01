<?php

use App\Http\Controllers\ReportProcessController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/processes', [ReportProcessController::class, 'index'])->name('processes.index');
Route::get('/processes/{reportProcess}/download', [ReportProcessController::class, 'download'])->name('processes.download');

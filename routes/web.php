<?php

use App\Http\Controllers\FormRecordController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FormRecordController::class, 'index'])->name('form.index');
Route::post('/store', [FormRecordController::class, 'store'])->name('form.store');
Route::get('/edit/{id}', [FormRecordController::class, 'edit'])->name('form.edit');
Route::put('/update/{id}', [FormRecordController::class, 'update'])->name('form.update');
Route::get('/delete/{id}', [FormRecordController::class, 'destroy'])->name('form.delete');
Route::view('/git', 'git')->name('form.git');
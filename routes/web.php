<?php

use App\Http\Controllers\ExamDocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExamDocumentController::class, 'create'])->name('documents.create');
Route::post('/documents', [ExamDocumentController::class, 'store'])->middleware('throttle:uploads')->name('documents.store');
Route::get('/documents/{document}', [ExamDocumentController::class, 'show'])->name('documents.show');
Route::get('/documents/{document}/download', [ExamDocumentController::class, 'download'])->middleware(['signed', 'throttle:downloads'])->name('documents.download');

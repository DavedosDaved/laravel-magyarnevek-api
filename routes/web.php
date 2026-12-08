<?php

use App\Http\Controllers\FirstLetterController;
use App\Http\Controllers\NameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('names.index');
});

Route::get('/names', [NameController::class, 'index'])->name('names.index');
Route::get('/names/{name}', [NameController::class, 'show'])->name('names.show');

Route::get('/firstletters', [FirstLetterController::class, 'index'])->name('firstletters.index');
Route::get('/firstletters/{letter}', [FirstLetterController::class, 'show'])->name('firstletters.show');

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\MatrixController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::get('/criteria', function () {
//     return view('criteria');
// })->middleware(['auth', 'verified'])->name('criteria');

// Route::get('/alternatives', function () {
//     return view('alternatives');
// })->middleware(['auth', 'verified'])->name('alternatives');

Route::get('/reports', function () {
    return view('alternatives');
})->middleware(['auth', 'verified'])->name('reports');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('criteria', [CriterionController::class, 'index'])->name('criteria');
Route::post('criteria', [CriterionController::class, 'store'])->name('criteria.store');
Route::delete('criteria/{criterion}', [CriterionController::class, 'destroy'])->name('criteria.destroy');

Route::get('alternatives', [AlternativeController::class, 'index'])->name('alternatives');
Route::post('alternatives', [AlternativeController::class, 'store'])->name('alternatives.store');
Route::delete('alternatives/{alternative}', [AlternativeController::class, 'destroy'])->name('alternatives.destroy');

Route::get('/matrix', [MatrixController::class, 'index'])->name('matrix');
Route::post('/matrix/calculate', [MatrixController::class, 'calculate'])->name('matrix.calculate');



require __DIR__.'/auth.php';

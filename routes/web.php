<?php


use App\Http\Controllers\Admin\OptionController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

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




Route::prefix('/blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/new', [BlogController::class, 'create'])->name('create')->middleware('auth');
    Route::post('/new', [BlogController::class, 'store'])->name('store')->middleware('auth');
    Route::get('/{post}/{edit}', [BlogController::class, 'edit'])->name('edit')->middleware('auth');
    Route::patch('/{post}/{edit}', [BlogController::class, 'update'])->name('update')->middleware('auth');
    Route::get('/{post}', [BlogController::class, 'show'])->name('show');
});

/*Route::prefix('/admin')->name('admin.')->group(function () {
    Route::get('/property', [PropertyController::class, 'create'])->name('property.create');
    Route::get('/', [PropertyController::class, 'index'])->name('index');
    Route::post('/property', [PropertyController::class, 'store'])->name('property.store');
});*/


$idRegex = '[0-9]+';
$slugRegex = '[0-9a-z\-]+';

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home.index');
Route::get('/properties', [\App\Http\Controllers\PropertyController::class, 'index'])->name('property.index');
Route::get('/properties/{slug}-{property}', [\App\Http\Controllers\PropertyController::class, 'show'])->name('property.show')->where([
    'property' => $idRegex,
    'slug' => $slugRegex
]);


Route::post('/properties/{property}/contact', [\App\Http\Controllers\PropertyController::class, 'contact'])->name('property.contact')->where([
    'property' => $idRegex,
]);


Route::get('/login', [\App\Http\Controllers\AuthController::class, 'login'])->middleware('guest')->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'doLogin']);
Route::delete('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('logout');




Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('property', PropertyController::class)->except('show');
    Route::resource('option', OptionController::class)->except('show');
});




/*Route::prefix('admin')->name('admin.')->group(function() {
    Route::resource('property', PropertyController::class)->except('show');
});*/



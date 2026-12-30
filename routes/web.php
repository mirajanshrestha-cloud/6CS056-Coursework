<?php
use App\Http\Controllers\{AuthController, BookController};
use App\Http\Middleware\EnsureAdmin;
use App\Models\{Book, User};
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index'])->name('books.index');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/books/{book}/favourite', [BookController::class, 'favourite'])->name('books.favourite');
});

Route::middleware(['auth', EnsureAdmin::class])->get('/admin', fn () => response()->json([
    'members' => User::where('role', 'member')->count(),
    'books' => Book::count(),
]));
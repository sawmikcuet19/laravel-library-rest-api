<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\MemberController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use function Symfony\Component\Clock\now;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

//authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('v1')->group(function () {
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('authors', AuthorController::class);

        //books
        Route::apiResource('books', BookController::class);

        //members
        Route::apiResource('members', MemberController::class);

        //borrowings
        Route::apiResource('borrowings', BorrowingController::class)->only(['index', 'store', 'show']);
        Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook']);
        Route::get('borrowings/overdue/list', [BorrowingController::class, 'overdue']);

        //statistics
        Route::get('statistics', function () {
            return response()->json([
                'total_books' => \App\Models\Book::count(),
                'total_authors' => \App\Models\Author::count(),
                'total_members' => App\Models\Member::count(),
                'books_borrowed' => App\Models\Borrowing::where('status', 'borrowed')->count(),
                'overdue_borrowings' => App\Models\Borrowing::where('status', 'overdue')->where('due_date', '<', now())->count()
            ]);
        });
    });

    //version 2
    Route::prefix('v2')->group(function () {
        Route::get('latest/five/books', [BookController::class, 'firstfivebooks']);

    });

});

<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\FcmTokenController;
use App\Http\Controllers\ManagmentBookController;
use App\Http\Controllers\RecommendationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/ph',function(Request $request){
    return $request;
});
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/sendVerification',[AuthController::class,'sendRegisterVerification']);
Route::post('/register',[AuthController::class,'register']);
Route::post('/resendVerification',[AuthController::class,'resendRegister']);
Route::post('/sendloginVerification',[AuthController::class,'loginVerification']);
Route::post('/sendVerificationforgetPassword',[AuthController::class,'forgetPasswordVerification']);
Route::post('/forgetPassword',[AuthController::class,'forgetPassword']);
Route::post('/resendVerificationforgetPassword',[AuthController::class,'reForgetPasswordVerification']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/resendloginVerification',[AuthController::class,'reLoginVerification']);
Route::middleware(['auth:sanctum','ensure.user'])->group(function(){
    Route::get('/logout',[AuthController::class,'logout']);
    Route::get('/MyProfile',[AccountController::class,'showProfile']);
    Route::post('/MyProfile/Edit',[AccountController::class,'editData']);
    Route::post('/MyProfile/ResstPassword',[AccountController::class,'resetPassword']);
    Route::delete('/MyProfile/DeleteAccount',[AccountController::class,'deleteAccount']);
    Route::get('/showAllBooks',[BookController::class,'showBooks']);
    Route::get('/showAllBooks/{ID}',[BookController::class,'showBook']);
    Route::get('/showBorrowBooks',[BookController::class,'showBorrowBooks']);
    Route::get('/showBorrowBooks/{ID}',[BookController::class,'showBorrowBook']);
    Route::get('/showAllCategorys',[BookController::class,'showCategorys']);
    Route::get('/showAllCategorys/{ID}',[BookController::class,'showDetailsOfCategory']);
    Route::get('/showAllCategorys/{ID}/showBooks',[BookController::class,'showBookByCategory']);
    Route::get('/showAllAuthors',[BookController::class,'showAuthors']);
    Route::get('/showAllAuthors/{ID}',[BookController::class,'showAuthor']);
    Route::get('/showAllAuthors/{ID}/showBooks',[BookController::class,'showBooksByAuthor']);
    Route::get('/showAllSeries',[BookController::class,'showSeries']);
    Route::get('/showAllSeries/{ID}',[BookController::class,'showSerie']);
    Route::get('/showAllBooks/{ID}/showComments',[CommentsController::class,'showComments']);
    Route::post('/showAllBooks/{ID}/showComments/postComment',[CommentsController::class,'postComment']);
    Route::delete('/showAllBooks/{book_id}/showComments/deleteComment/{comment_id}',[CommentsController::class,'deleteComment']);
    Route::post('/showAllBooks/{book_id}/showComments/editComment/{comment_id}',[CommentsController::class,'editComment']);
    Route::get('/showAllBooks/{ID}/addtoFav',[FavoritesController::class,'addBook']);
    Route::get('/showMyFavorite',[FavoritesController::class,'showFav']);
    Route::delete('/showMyFavorite/deleteBook/{ID}',[FavoritesController::class,'deleteBook']);
    Route::get('/showMyCard',[CardController::class,'showMyCard']);
    Route::get('/ShowHistory',[CardController::class,'ShowHistory']);
    Route::get('/ShowRecommendation',[RecommendationController::class,'recommend']);
    Route::get('/notification',[CardController::class,'Notification']);
    Route::get('/notification/unread',[CardController::class,'unreadNotification']);
    // Route::get('/sendNot',[FcmTokenController::class,'me']);
});
Route::get('/editStatus',[CardController::class,'editStatus']);
Route::get('/checkBookNot',[CardController::class,'checkreturnedbook']);
Route::get('/checkCardNot',[CardController::class,'checkactiveCard']);
Route::get('/foundMissImage',[Controller::class,'aa']);

Route::post('/AdminLogin',[AdminAuthController::class,'login']);
Route::middleware(['auth:sanctum','ensure.admin'])->group(function () {
    Route::get('/AdminLogout',[AdminAuthController::class,'logout']);
    Route::delete('/MyEmail/DeleteEmail',[AdminAuthController::class,'deleteMe']);
    Route::post('/MyEmail/ResetPassword',[AdminAuthController::class,'resetPassword']);
    Route::delete('/AdminShowProfile/DeleteAnEmail/{ID}',[AdminAuthController::class,'deleteAcc']);
    Route::get('/AdminShowProfile',[AdminAuthController::class,'show']);
    Route::get('/AdminShowUsers',[AdminAuthController::class,'showUsers']);
    Route::post('/AdminAddEmail',[AdminAuthController::class,'addEmail']);
    Route::post('/addBook',[ManagmentBookController::class,'addBook']);
    Route::post('/addBorrowBook',[ManagmentBookController::class,'addBorrow']);
    Route::post('/addAuthor',[ManagmentBookController::class,'addAuthor']);
    Route::post('/addSeries',[ManagmentBookController::class,'addSeries']);
    Route::post('/AddCategory',[ManagmentBookController::class,'addCategory']);
    Route::get('/AdminshowAllBooks',[BookController::class,'AshowBooks']);
    Route::get('/AdminshowAllBooks/{ID}',[BookController::class,'showBook']); 
    Route::delete('/AdminshowAllBooks/{ID}/DeleteBook',[ManagmentBookController::class,'deleteBook']);
    Route::post('/AdminshowAllBooks/{ID}/editBook',[ManagmentBookController::class,'editBook']);
    Route::get('/AdminshowBorrowBooks',[BookController::class,'AshowBorrowBooks']);
    Route::delete('/AdminshowBorrowBooks/{ID}/DeleteBorrow',[ManagmentBookController::class,'deleteBorrow']);
    Route::post('/AdminshowBorrowBooks/{ID}/editBorrow',[ManagmentBookController::class,'editBorrow']);
    Route::get('/AdminshowBorrowBooks/{ID}',[BookController::class,'showBorrowBook']);
    Route::get('/AdminshowAllCategorys',[BookController::class,'AshowCategorys']);
    Route::get('/AdminshowAllCategorys/{ID}',[BookController::class,'showDetailsOfCategory']);
    Route::delete('/AdminshowAllCategorys/{ID}/DeleteCategory',[ManagmentBookController::class,'deleteCategory']);
    Route::post('/AdminshowAllCategorys/{ID}/editCategory',[ManagmentBookController::class,'editCategory']);
    Route::get('/AdminshowAllCategorys/{ID}/showBooks',[BookController::class,'showBookByCategory']);
    Route::get('/AdminshowAllAuthors',[BookController::class,'AshowAuthors']);
    Route::get('/AdminshowAllAuthors/{ID}',[BookController::class,'showAuthor']);
    Route::delete('/AdminshowAllAuthors/{ID}/DeleteAuthor',[ManagmentBookController::class,'deleteAuthor']);
    Route::post('/AdminshowAllAuthors/{ID}/editAuthor',[ManagmentBookController::class,'editAuthor']);
    Route::get('/AdminshowAllAuthors/{ID}/showBooks',[BookController::class,'showBooksByAuthor']);
    Route::get('/AdminshowAllSeries',[BookController::class,'AshowSeries']);
    Route::get('/AdminshowAllSeries/{ID}',[BookController::class,'showSerie']);
    Route::delete('/AdminshowAllSeries/{ID}/DeleteSeries',[ManagmentBookController::class,'deleteSeries']);
    Route::post('/AdminshowAllSeries/{ID}/editSeries',[ManagmentBookController::class,'editSeries']);
    Route::get('/AdminshowAllBooks/{ID}/showComments',[CommentsController::class,'showComments']);
    Route::post('/addCard',[CardController::class,'addCard']);
    Route::get('/showCards',[CardController::class,'showCards']);
    Route::get('/showCards/{ID}',[CardController::class,'showcard']);
    Route::post('/borrowBook',[CardController::class,'borrowBook']);
    Route::get('/showBorrowingBook',[CardController::class,'showBorrowingBook']);
    Route::get('/showBorrowingBook/{ID}',[CardController::class,'returnBook']);
    Route::get('/ShowStatisticsBorrowing',[RecommendationController::class,'mostBorrowing']);
    Route::get('/ShowStatisticsFavorites',[FavoritesController::class,'mostFavorite']);
});
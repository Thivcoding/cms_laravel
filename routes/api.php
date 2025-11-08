<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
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

// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// public show ui
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{slug}', [ArticleController::class, 'show']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

Route::get('/comments', [CommentController::class,'index']);      
Route::post('/comments', [CommentController::class,'store']);      
Route::get('/comments/article/{id}', [CommentController::class,'getByArticle']);      

route::middleware(['auth:api'])->group(function(){

    // User Management
    Route::get('/users', [UserController::class, 'index']);
    // Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Categories CRUD
    Route::controller(CategoryController::class)->group(function(){
        Route::post('/categories', 'store');     
        Route::put('/categories/{id}', 'update');
        Route::delete('/categories/{id}', 'destroy'); 
    });

    // Articles CRUD
    Route::controller(ArticleController::class)->group(function () {     
        Route::post('/articles', 'store');        
        Route::post('/articles/{id}', 'update');   
        Route::delete('/articles/{id}', 'destroy'); 
    });

    // Comments CRUD
    Route::controller(CommentController::class)->group(function () {
        // Route::get('/comments', 'index');              
        // Route::get('/comments/{id}', 'show');                 
        Route::put('/comments/{id}', 'update');        
        Route::delete('/comments/{id}', 'destroy');    
        // Route::get('/comments/article/{id}', 'getByArticle'); 
    });

    // Analytics
    Route::controller(AnalyticsController::class)->group(function () {
        // បង្ហាញស្ថិតិទាំងមូល (Summary, Top articles, Views by country/day)
        Route::get('/analytics', 'index');

        // កត់ត្រាការមើលអត្ថបទ (Record view)
        Route::post('/analytics', 'storeView');
    });
    
});
<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    if ($request->has('all_posts')) {
        $posts = Post::latest('updated_at')->get();
    } elseif (auth()->check() && !request()->has('user_id')) {
        $posts = Post::where('user_id', auth()->id())->latest('updated_at')->get();
    } else {
        $userId = $request->query('user_id');
        
        $userId && auth()->check() && $userId == auth()->id() ? 
        $posts = Post::where('user_id', $userId)->latest('updated_at')->get()
        :$posts = Post::latest('updated_at')->get();
    }
    
    return view('home', ['posts' => $posts]);
});
Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout']);
Route::post('/login', [UserController::class, 'login']);
Route::get('/connect', function () {
    return view('connect');
});

Route::get('/create-post', function () {
    return view('create-post');
});

Route::post('/create-post', [PostController::class, 'createPost']);
Route::get('/edit-post/{post}', [PostController::class, 'showEditScreen']);
Route::put('/edit-post/{post}', [PostController::class, 'updatePost']);
Route::delete('/delete-post/{post}', [PostController::class, 'deletePost']);
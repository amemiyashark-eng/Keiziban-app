<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// ---ログインが必要なルート ---
Route::middleware(['check.login'])->group(function (){
Route::get('/index/{room_id}',[PostController::class, 'index']);

Route::get('/list',[PostController::class, 'list']);

Route::get('/listup',[PostController::class, 'listup']);

Route::post('/bbs/{room_id}',[PostController::class, 'bbs']);

Route::post('/set-room', [PostController::class, 'addList']);
});

//ニックネーム入力画面
Route::get('/set-name',function(){
    return view('set-name');
});

//ニックネームを保存する処理
Route::post('/set-name', [PostController::class, 'saveName']);

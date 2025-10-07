<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// ルートアクセス時はログイン画面へリダイレクト
Route::get('/', function () {
    return redirect()->route('login');
});

// dashboardには飛ばなくて良いのでコメントアウト
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


//ログイン必須ルート
Route::middleware(['auth'])->group(function () {

    // プロフィール関連
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 投稿関連（ログイン必須）
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

});

// 認証関連(ログイン・登録など)
require __DIR__.'/auth.php';


// 以下の内容はauthで保護されていない内容。Laravelは下記定義を優先的に使ってしまいログインチェックが無効化されてしまうので全部コメントアウト。

// 投稿一覧ページ
// Route::get('/posts', [PostController::class, 'index'])->name('posts.index');


// 投稿フォームを表示するルート
// Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');


// 投稿を保存するルート
// Route::post('/posts', [PostController::class, 'store'])->name('posts.store');


// 編集フォーム表示
// Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');


// 更新処理
// Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');


// 削除処理
// Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

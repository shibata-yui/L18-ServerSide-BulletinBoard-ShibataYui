<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

// dashboardには飛ばなくて良いのでコメントアウト
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // 投稿関連（ログインした人だけ利用可能）
    // Route::resource('posts', PostController::class);
    // 上記の一文を記入しておくと一覧・作成・保存・編集・更新・削除まで 全部まとめて生成されるので、下記の個別の /posts 系ルートは不要になる。

});

require __DIR__.'/auth.php';


// 投稿一覧ページ
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');


// 投稿フォームを表示するルート
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');


// 投稿を保存するルート
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');


// 編集フォーム表示
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');


// 更新処理
Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');


// 削除処理
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

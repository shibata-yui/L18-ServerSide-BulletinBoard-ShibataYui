<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

// 投稿一覧(indexメソッド)
public function index(Request $request)
{
    // 検索キーワードを取得
    $keyword = $request->input('keyword');

    // クエリビルダ生成。検索条件を積み上げられるようにする
    $query = Post::query();

    // キーワードが入力されていたら絞り込み
    if (!empty($keyword)) {
        $query->where('contents', 'LIKE', "%{$keyword}%")
              ->orWhere('user_name', 'LIKE', "%{$keyword}%");
    }

    // 最新順に取得
    $posts = $query->latest()->get();

    // ビューに渡す
    return view('posts.index', compact('posts', 'keyword'));
}




     // 投稿フォームを表示
    public function create()
    {
        return view('posts.create');
    }



//投稿を保存
public function store(Request $request)
{
    //バリデーション(入力内容のチェック、無効な内容のものはエラーメッセージの表示をする)
    $validated = $request->validate([
        'contents' => [
            'required',
            'string',
            'max:100',
            'not_regex:/^\s*$/u',
        ],
    ], [
        'contents.required' => 'この投稿内容は無効です。',
        'contents.max'      => 'この投稿内容は無効です。',
        'contents.not_regex'=> 'この投稿内容は無効です。',
    ]);

    Post::create([
        'user_id'   => auth()->id(),
        'user_name' => auth()->user()->name,//ログイン中のユーザー名
        'contents'  => $validated['contents'],//フォームから入力された内容
    ]);

    // リダイレクト（投稿完了メッセージ付き）
    return redirect()->route('posts.index')->with('success', '投稿が完了しました！');
}







// 編集フォームを表示
public function edit(Post $post)
{
    if ($post->user_name !== auth()->user()->name) {
        return redirect()->route('posts.index')->with('error', '自分の投稿しか編集できません。');
    }
    return view('posts.edit', compact('post'));
}




// 更新処理
public function update(Request $request, Post $post)
{
    if ($post->user_name !== auth()->user()->name) {
        return redirect()->route('posts.index')->with('error', '自分の投稿しか更新できません。');
    }

    $validated = $request->validate([
        'contents' => [
            'required',
            'string',
            'max:100',
            'not_regex:/^\s*$/u',
        ],
    ], [
        'contents.required' => 'この投稿内容は無効です。',
        'contents.max'      => 'この投稿内容は無効です。',
        'contents.not_regex'=> 'この投稿内容は無効です。',
    ]);

    $post->update($validated);

    return redirect()->route('posts.index')->with('success', '投稿を更新しました！');
}




// 削除処理
public function destroy(Post $post)
{
    if ($post->user_name !== auth()->user()->name) {
        return redirect()->route('posts.index')->with('error', '自分の投稿しか削除できません。');
    }

    $post->delete();

    return redirect()->route('posts.index')->with('success', '投稿を削除しました！');
}



}

<!-- resources/views/posts/index.blade.php -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>投稿一覧</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="header">
        <div class="header-container">
        <h1>投稿一覧</h1>
        <form action="{{ route('logout') }}" method="POST">
            <!-- Laravelのセキュリティ対策: CSRFトークン(フォーム送信時に偽造リクエストCSRF攻撃を防ぐために必要) -->
            @csrf
            <button type="submit" class="btn-logout">ログアウト</button>
        </form>
        </div>
    </header>

    <div class=container>
    <!-- 新規投稿ボタン -->
    <p>
        <a href="{{ route('posts.create') }}" class="btn-create">新規投稿</a>
    </p>

    <!-- 検索フォーム -->
    <form action="{{ route('posts.index') }}" method="GET" class="search-form">
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="検索キーワード">
        <button type="submit" class="btn-search">検索</button>
    </form>

    @if($posts->isEmpty())
        @if(request('keyword'))
            <p>「検索結果は0件です。」</p>
        @else
            <p>まだ投稿がありません。</p>
        @endif
    @else
        <div class="post-list">
            @foreach($posts as $post)
                <div class="post-card">
                    <div class="post-header">
                        <span class="post-id">No. {{ $post->id }}</span>
                        <strong class="post-user">{{ $post->user_name }}</strong>
                    </div>
                    <p class="post-content">{!! nl2br(e($post->contents)) !!}</p>
                    <div class="post-footer">
                        <small class="post-date">
                            {{ $post->updated_at->format('Y-m-d H:i') }}
                            @if($post->created_at != $post->updated_at)
                            （更新）
                            @endif
                        </small>

                        @auth
                        @if(auth()->user()->name === $post->user_name)
                        <div class="post-actions">
                            <!-- 編集リンク -->
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn-edit">編集</a>

                            <!-- 削除フォーム -->
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('本当に削除しますか？')">削除</button>
                            </form>
                        </div>
                        @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    </div>
</body>
</html>

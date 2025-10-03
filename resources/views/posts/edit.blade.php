<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>投稿編集</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="header">
        <div class="header-container">
        <h1>投稿編集</h1>
        <form action="{{ route('logout') }}" method="POST">
            <!-- Laravelのセキュリティ対策: CSRFトークン(フォーム送信時に偽造リクエストCSRF攻撃を防ぐために必要) -->
            @csrf
            <button type="submit" class="btn-logout">ログアウト</button>
        </form>
        </div>
    </header>

    <div class="container">
    <main>
        <div class="card">

            <form action="{{ route('posts.update', $post->id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <!-- 内容入力 -->
                <div class="form-group">
                    <label for="contents">内容：</label>
                    <textarea name="contents" id="contents" rows="5" required>{{ $post->contents }}</textarea>

                    <!--この位置にエラーメッセージを表示 -->
                    @error('contents')
                    <div class="error-message" style="color:red;">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- 更新ボタン -->
                <div class="form-actions">
                    <button type="submit" class="btn-edit">更新する</button>
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary">投稿一覧へ戻る</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>

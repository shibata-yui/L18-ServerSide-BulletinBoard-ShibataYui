<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>新規投稿</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<body>
    <header class="header">
        <div class="header-container">
        <h1>新規投稿</h1>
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

                <!-- 投稿フォーム -->
                <form action="{{ route('posts.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="contents">内容：</label>
                        <!-- old('contents') を入れると、エラー時も入力内容が残る -->
                        <textarea name="contents" id="contents" rows="5" required>{{ old('contents') }}</textarea>

                        <!--この位置にエラーメッセージを表示 -->
                        @error('contents')
                        <div class="error-message" style="color:red;">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-post">投稿する</button>
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">投稿一覧へ戻る</a>
                    </div>
                </form>

        </div>
    </main>
</div>
</body>
</html>

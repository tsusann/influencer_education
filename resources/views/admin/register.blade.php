<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理者新規登録</title>
    @vite('resources/css/admin/register.css')
</head>
<body>

    <h1>管理者新規登録</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.register.store') }}">
        @csrf

        <div>
            <label for="name">管理者名</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="password">パスワード</label>
            <input type="password" id="password"
                   name="password" required>
        </div>

        <div>
            <label for="passwordConfirmation">パスワード確認</label>
            <input type="password" id="passwordConfirmation"
                   name="password_confirmation" required>
        </div>

        <button type="submit">登録</button>

    </form>

</body>
</html>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理者トップ</title>
    @vite('resources/css/admin/top.css')
</head>
<body>

    @include('admin.header')

    <main>
        <h2>管理メニュー</h2>

        <a href="{{ route('admin.register') }}">
            新規ユーザー登録
        </a>
    </main>

</body>
</html>
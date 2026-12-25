<header>
    <h1>管理者トップ</h1>

    <nav>
        <a href="{{ route('admin.top') }}">トップ</a>

        <a href="{{ route('admin.register') }}">
            新規ユーザー登録
        </a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">ログアウト</button>
        </form>
    </nav>
</header>
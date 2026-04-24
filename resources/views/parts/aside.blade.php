<aside class="adminAside">
    <!-- ハンバーガーメニュー -->
    <div class="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <!-- ナビ -->
    <nav>
        <ul>
            <li>
                <a href="{{ route('admin.index') }}">🏠 HOME</a>
            </li>
            <li>
                <a href="{{ route('admin.accounts.index') }}">👤 アカウント一覧</a>
            </li>
            <li>
                <a href="{{ route('admin.contacts.index') }}">📞 お問い合わせ一覧</a>
            </li>
        </ul>
    </nav>
</aside>
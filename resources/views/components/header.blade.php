<header class="header" role="banner">
    <h2>Dashboard</h2>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-button">Logout</button>
    </form>
</header>

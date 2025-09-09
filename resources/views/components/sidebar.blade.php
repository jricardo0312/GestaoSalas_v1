<aside class="sidebar" role="navigation">
    <div class="sidebar-header">
        <h3>My App</h3>
    </div>
    <ul class="nav-list">
        <li>
            <a href="{{ route('dashboard') }}"
                class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        </li>
        <li>
            <a href="{{ route('users.index') }}"
                class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">Users</a>
        </li>
        <li>
            <a href="{{ route('appointments.index') }}"
                class="nav-item {{ request()->routeIs('appointments.*') ? 'active' : '' }}">Agendamentos</a>
        </li>
        @if ($currentUser->role === 'Admin')
            <li>
                <a href="{{ route('finance.index') }}"
                    class="nav-item {{ request()->routeIs('finance.*') ? 'active' : '' }}">Financeiro</a>
            </li>
        @endif
        <li><a href="#" class="nav-item disabled">Analytics</a></li>
        <li><a href="#" class="nav-item disabled">Reports</a></li>
        @if ($currentUser->role === 'Admin')
            <li>
                <a href="{{ route('settings') }}"
                    class="nav-item {{ request()->routeIs('settings') ? 'active' : '' }}">Settings</a>
            </li>
        @endif
    </ul>
</aside>

<header class="app-header">
    <a class="app-header__logo" href="{{ url('/') }}">
        <i class="fa fa-gamepad"></i> IDLe Admin
    </a>

    <a class="app-sidebar__toggle" href="#" data-sidebar-toggle aria-label="Tampilkan / sembunyikan sidebar"></a>

    <ul class="app-nav">
        <li class="dropdown">
            <a class="app-nav__item" href="#" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Buka menu profil">
                <i class="fa fa-user-circle-o fa-lg"></i>
                <span class="app-nav__name">{{ Auth::user()->name }}</span>
                <i class="fa fa-caret-down"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li class="px-3 py-2 text-muted small">
                    {{ Auth::user()->email }}
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out fa-lg"></i> Logout
                    </a>
                </li>
            </ul>
        </li>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </ul>
</header>

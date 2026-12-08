<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme cashpot-sidebar" aria-label="Main navigation">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link" aria-label="CashPot dashboard">
            <span class="app-brand-logo demo p-2">
                <img width="125px" src="{{ asset('Frontend/images/logo.png') }}" alt="CashPot">
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="cashpot-menu-label">Overview</li>
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link" {{ request()->routeIs('dashboard') ? 'aria-current=page' : '' }}>
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>
        <li class="cashpot-menu-label">Manage</li>
        @if (auth()->guard('admin')->check())
            <li class="menu-item {{ request()->routeIs('distributor', 'view-distributor', 'update-status') ? 'active' : '' }}">
                <a href="{{ route('distributor') }}" class="menu-link" {{ request()->routeIs('distributor', 'view-distributor', 'update-status') ? 'aria-current=page' : '' }}>
                    <i class="menu-icon tf-icons bx bx-buildings"></i>
                    <div>Distributors</div>
                </a>
            </li>
        @endif
        @if (auth()->guard('admin')->check() || auth()->guard('distributor')->check())
            <li class="menu-item {{ request()->routeIs('agent', 'viewAgent', 'update-agent-status') ? 'active' : '' }}">
                <a href="{{ route('agent') }}" class="menu-link" {{ request()->routeIs('agent', 'viewAgent', 'update-agent-status') ? 'aria-current=page' : '' }}>
                    <i class="menu-icon tf-icons bx bx-group"></i>
                    <div>Agents</div>
                </a>
            </li>
        @endif
        @if (auth()->guard('admin')->check() || auth()->guard('agent')->check())
            <li class="menu-item {{ request()->routeIs('player', 'viewPlayer', 'updatePlayerStatus') ? 'active' : '' }}">
                <a href="{{ route('player') }}" class="menu-link" {{ request()->routeIs('player', 'viewPlayer', 'updatePlayerStatus') ? 'aria-current=page' : '' }}>
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div>Players</div>
                </a>
            </li>
        @endif
        @if (auth()->guard('admin')->check() || auth()->guard('distributor')->check() || auth()->guard('agent')->check())
            <li class="cashpot-menu-label">Transactions</li>
            <li class="menu-item {{ request()->routeIs('viewRedeem') ? 'active' : '' }}">
                <a href="{{ route('viewRedeem') }}" class="menu-link" {{ request()->routeIs('viewRedeem') ? 'aria-current=page' : '' }}>
                    <i class="menu-icon tf-icons bx bx-history"></i>
                    <div>Redeem history</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('viewRecharge') ? 'active' : '' }}">
                <a href="{{ route('viewRecharge') }}" class="menu-link" {{ request()->routeIs('viewRecharge') ? 'aria-current=page' : '' }}>
                    <i class="menu-icon tf-icons bx bx-coin-stack"></i>
                    <div>Recharge history</div>
                </a>
            </li>
        @endif
        <li class="cashpot-menu-label">Account</li>
        <li class="menu-item {{ request()->routeIs('settings') ? 'active' : '' }}">
            <a href="{{ route('settings') }}" class="menu-link" {{ request()->routeIs('settings') ? 'aria-current=page' : '' }}>
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div>Settings</div>
            </a>
        </li>
        @if (auth()->guard('admin')->check())
            <li class="cashpot-menu-label">Content</li>
            <li class="menu-item {{ request()->routeIs('viewBanners') ? 'active' : '' }}">
                <a href="{{ route('viewBanners') }}" class="menu-link" {{ request()->routeIs('viewBanners') ? 'aria-current=page' : '' }}>
                    <i class="menu-icon tf-icons bx bx-image"></i>
                    <div>Game banners</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('viewNotification') ? 'active' : '' }}">
                <a href="{{ route('viewNotification') }}" class="menu-link" {{ request()->routeIs('viewNotification') ? 'aria-current=page' : '' }}>
                    <i class="menu-icon tf-icons bx bx-bell"></i>
                    <div>Notifications</div>
                </a>
            </li>
        @endif
        <li class="menu-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="menu-link" type="submit">
                    <i class="menu-icon tf-icons bx bx-log-out"></i>
                    <div>Log out</div>
                </button>
            </form>
        </li>
    </ul>
</aside>

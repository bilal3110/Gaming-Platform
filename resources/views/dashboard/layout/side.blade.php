<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo p-2">
                <img width="125px" src="{{ url('../Frontend/images/logo.png') }}" alt="">
            </span>
            {{-- <span class="app-brand-text menu-text fw-bold " style="font-size:20px">Chenab Realty</span> --}}
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboards -->
        <li class="menu-item active">
            <a href="{{ route('dashboard') }}" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>
        @if (auth()->guard('admin')->check())
            <li class="menu-item">
                <a href="{{ route('distributor') }}" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-dock-top"></i>
                    <div data-i18n="Account Settings">Distributors</div>
                </a>
            </li>
        @endif
        @if(auth()->guard('admin')->check() || auth()->guard('distributor')->check())
        <li class="menu-item">
            <a href="{{ route('agent') }}" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div data-i18n="Account Settings">Agents</div>
            </a>
        </li>
        @endif
        @if (auth()->guard('admin')->check() || auth()->guard('agent')->check())
            <li class="menu-item">
                <a href="{{route('player')}}" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                    <div data-i18n="Authentications">Players</div>
                </a>
            </li>
        @endif
        @if (auth()->guard('admin')->check() || auth()->guard('distributor')->check() || auth()->guard('agent')->check() )
        <li class="menu-item">
            <a href="{{route('viewRedeem')}}" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                <div data-i18n="Authentications">Redeem History</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{route('viewRecharge')}}" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                <div data-i18n="Authentications">Recharge History</div>
            </a>
        </li>
        @endif
        <li class="menu-item">
            <a href="{{route('settings')}}" class="menu-link menu-toggle">
              <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
              <div data-i18n="Authentications">Settings</div>
            </a>
          </li>
        @if (auth()->guard('admin')->check())
            <li class="menu-item">
                <a href="{{route('viewBanners')}}" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                    <div data-i18n="Authentications">Game Banners</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{route('viewNotification')}}" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                    <div data-i18n="Authentications">Notification Banners</div>
                </a>
            </li>
        @endif
        <li class="menu-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="menu-link menu-toggle" style="background: none; border: none;">
                    <i class="menu-icon tf-icons bx bx-dock-top"></i>
                    <div data-i18n="Account Settings">Logout</div>
                </button>
            </form>
        </li>
    </ul>
</aside>

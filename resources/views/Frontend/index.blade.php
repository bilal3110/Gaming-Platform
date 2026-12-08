@extends('Frontend.layout.main')

@section('main-section')
@php
    $player = auth()->guard('player')->user();
    $fallbackBanner = asset('Frontend/images/carousal.png');
    $hasPasswordError = (isset($errors) && $errors->any()) || session()->has('error');
    $housePromos = [
        [
            'image' => $fallbackBanner,
            'alt' => 'Cash Pot mechanical cabinet and Keno floor',
            'title' => 'Cash Pot Floor',
            'tag' => 'Daily Action',
        ],
        [
            'image' => asset('Frontend/images/promo-panda.jpg'),
            'alt' => 'Legendary Panda 5-reel imperial slot promotion',
            'title' => 'Legendary Panda',
            'tag' => '5-Reel Slots',
        ],
        [
            'image' => asset('Frontend/images/promo-viking.jpg'),
            'alt' => 'Viking Jackpot Norse reels promotion',
            'title' => 'Viking Jackpot',
            'tag' => 'Jackpot Floor',
        ],
    ];
    $slideCount = $banners->isNotEmpty() ? $banners->count() : count($housePromos);

    $games = [
        [
            'id' => 1,
            'code' => '01',
            'title' => 'Keno',
            'category' => 'Keno',
            'tagline' => 'Fast-draw 80-ball number board with instant multiplier hits.',
            'folder' => 'Keno',
            'thumbnail' => '/games/Keno/assets/logo_p.png',
            'backdrop' => '/games/Keno/share.jpg',
        ],
        [
            'id' => 2,
            'code' => '02',
            'title' => 'Legendary Panda',
            'category' => 'Legendary Panda',
            'tagline' => '5-reel imperial slot floor with stacked wilds and bonus lines.',
            'folder' => 'legendrypanda',
            'thumbnail' => '/games/legendrypanda/assets/logo_p.png',
            'backdrop' => '/games/legendrypanda/sprites/bg_menu.jpg',
        ],
        [
            'id' => 3,
            'code' => '03',
            'title' => 'Viking Jackpot',
            'category' => 'Viking Jackpot',
            'tagline' => 'Norse multi-line reels built for high-tempo jackpot chases.',
            'folder' => 'Viking_Jackpot',
            'thumbnail' => '/games/Viking_Jackpot/assets/logo_p.png',
            'backdrop' => '/games/Viking_Jackpot/sprites/bg_menu.jpg',
        ],
    ];
@endphp

<div id="overlay" role="dialog" aria-live="polite" aria-label="Orientation notice">
    <div id="overlay-logo">
        <img src="{{ asset('Frontend/images/logo.png') }}" alt="Cash Pot">
    </div>
    <div class="overlay-title">Rotate Device to Landscape</div>
    <div class="overlay-copy">Cash Pot terminal controls are built for horizontal landscape play.</div>
</div>

@if (session('success'))
    <div class="lobby-flash auth-alert auth-alert--success" role="status">
        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="game-container">
    <header class="telemetry-header">
        <div class="player-telemetry">
            <div class="avatar-frame">
                <img src="{{ asset('Frontend/images/pngegg (1).png') }}" alt="Player avatar">
                <span class="avatar-online" aria-hidden="true"></span>
            </div>
            <div class="telemetry-readout">
                <div class="coin-readout">
                    <span class="coin-value">{{ number_format($player->player_coins ?? 0) }}</span>
                    <span class="coin-unit">Coins</span>
                </div>
                <div class="player-id-tag">ID: {{ $player->player_id ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="header-brand">
            <img src="{{ asset('Frontend/images/logo.png') }}" alt="Cash Pot">
        </div>

        <div class="header-controls">
            <audio id="audio" loop muted preload="none">
                <source src="{{ asset('Frontend/audio/Video Games Intro (Full Version).wav') }}" type="audio/wav">
            </audio>

            <button
                type="button"
                class="ctrl-btn"
                id="soundToggle"
                aria-pressed="false"
                aria-label="Toggle lobby audio"
            >
                <i class="fa-solid fa-volume-mute" aria-hidden="true"></i>
                <span class="ctrl-btn__label" id="soundToggleLabel">Muted</span>
            </button>

            <button
                type="button"
                class="ctrl-btn"
                id="fullscreenToggle"
                aria-pressed="false"
                aria-label="Toggle fullscreen mode"
            >
                <i class="fa-solid fa-expand" aria-hidden="true"></i>
                <span class="ctrl-btn__label" id="fullscreenLabel">Fullscreen</span>
            </button>

            <button
                type="button"
                class="ctrl-btn"
                id="setting"
                data-bs-toggle="modal"
                data-bs-target="#modalId"
                aria-label="Open account and security settings"
            >
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                <span class="ctrl-btn__label">Account</span>
            </button>
        </div>
    </header>

    <main class="lobby-stage">
        <section class="marquee-panel" aria-label="Floor promotions">
            <div class="panel-header">
                <span>Promotions // Live Board</span>
                <span class="panel-header__accent">
                    {{ $banners->isNotEmpty() ? $banners->count() . ' Active' : '3 House Promos' }}
                </span>
            </div>

            <div class="marquee-body">
                <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @if ($banners->isNotEmpty())
                            @foreach ($banners as $banner)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img
                                        src="{{ $banner->banner_img ? asset('storage/image/' . $banner->banner_img) : $fallbackBanner }}"
                                        class="marquee-slide-img"
                                        alt="Cash Pot promotion {{ $loop->iteration }}"
                                        onerror="this.onerror=null;this.src='{{ $fallbackBanner }}';"
                                    >
                                    <div class="marquee-caption">
                                        <span class="marquee-caption__title">Floor Featured Event</span>
                                        <span class="marquee-caption__tag">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $banners->count(), 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            @foreach ($housePromos as $promo)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img
                                        src="{{ $promo['image'] }}"
                                        class="marquee-slide-img"
                                        alt="{{ $promo['alt'] }}"
                                    >
                                    <div class="marquee-caption">
                                        <span class="marquee-caption__title">{{ $promo['title'] }}</span>
                                        <span class="marquee-caption__tag">{{ $promo['tag'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    @if ($slideCount > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev" aria-label="Previous promotion">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next" aria-label="Next promotion">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    @endif
                </div>
            </div>
        </section>

        <section class="launcher-panel" aria-label="Game launcher">
            <div class="panel-header">
                <span>Game Floor // Select Terminal</span>
                <span class="panel-header__accent" id="gameCountReadout">{{ count($games) }} Titles</span>
            </div>

            <div class="launcher-rack" id="game-cards" aria-live="polite">
                <noscript>
                    <div class="launcher-empty">Enable JavaScript to launch Cash Pot games.</div>
                </noscript>
            </div>
        </section>
    </main>

    <nav class="bottom-dock" aria-label="Game category filters and bonus wheel">
        <div class="switch-group" role="group" aria-label="Filter games by title">
            <button type="button" class="switch-btn is-active" data-filter="all" aria-pressed="true">
                <i class="fa-solid fa-grip" aria-hidden="true"></i>
                <span>All Games</span>
            </button>
            <button type="button" class="switch-btn" data-filter="Keno" aria-pressed="false">
                <i class="fa-solid fa-circle-dot" aria-hidden="true"></i>
                <span>Keno</span>
            </button>
            <button type="button" class="switch-btn" data-filter="Legendary Panda" aria-pressed="false">
                <i class="fa-solid fa-paw" aria-hidden="true"></i>
                <span>Legendary Panda</span>
            </button>
            <button type="button" class="switch-btn" data-filter="Viking Jackpot" aria-pressed="false">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                <span>Viking Jackpot</span>
            </button>
        </div>

        <div class="wheel-module">
            <div class="wheel-result-pill" id="wheelResult" aria-live="polite">Bonus Wheel Ready</div>
            <button type="button" class="spin-wheel-btn" id="spinWheelBtn" aria-label="Spin the bonus wheel">
                <span class="spin-wheel" aria-hidden="true">
                    <span class="wheel-sections"></span>
                    <span class="wheel-center"></span>
                </span>
                <span>Spin Wheel</span>
            </button>
        </div>
    </nav>
</div>

<!-- Player Account Modal -->
<div class="modal fade terminal-modal" id="modalId" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="true" aria-labelledby="accountModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="accountModalTitle">Player Terminal // Account</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modal-telemetry-grid">
                    <div class="telemetry-stat">
                        <div class="telemetry-stat__label">User ID</div>
                        <div class="telemetry-stat__value">{{ $player->player_id ?? 'N/A' }}</div>
                    </div>
                    <div class="telemetry-stat">
                        <div class="telemetry-stat__label">Available Coins</div>
                        <div class="telemetry-stat__value telemetry-stat__value--brass">{{ number_format($player->player_coins ?? 0) }}</div>
                    </div>
                </div>

                <div class="modal-actions-row">
                    <button
                        type="button"
                        class="btn-hardware"
                        data-bs-toggle="modal"
                        data-bs-target="#modalId2"
                    >
                        <i class="fa-solid fa-key" aria-hidden="true"></i>
                        <span>Reset Password</span>
                    </button>

                    <a href="{{ route('gamelogout') }}" class="btn-hardware btn-hardware--danger">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div
    class="modal fade terminal-modal"
    id="modalId2"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="true"
    data-auto-open="{{ $hasPasswordError ? 'true' : 'false' }}"
    aria-labelledby="passwordModalTitle"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="passwordModalTitle">Security // Change Password</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if (session('error'))
                    <div class="auth-alert auth-alert--error" role="alert">
                        <i class="fa-solid fa-triangle-exclamation mt-1" aria-hidden="true"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="auth-alert auth-alert--error" role="alert">
                        <i class="fa-solid fa-triangle-exclamation mt-1" aria-hidden="true"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('updatePlayerPasswordUI', $player->p_id ?? 0) }}" method="POST" id="updatepwdForm">
                    @csrf

                    <div class="terminal-field">
                        <label for="old_password" class="terminal-label">Old Password</label>
                        <div class="input-frame">
                            <input
                                type="password"
                                class="terminal-input terminal-input--with-action"
                                name="old_password"
                                id="old_password"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="password-toggle-btn"
                                data-toggle-password="old_password"
                                aria-label="Show old password"
                                aria-pressed="false"
                            >
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="terminal-field">
                        <label for="player_password_new" class="terminal-label">New Password</label>
                        <div class="input-frame">
                            <input
                                type="password"
                                class="terminal-input terminal-input--with-action"
                                name="player_password"
                                id="player_password_new"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                type="button"
                                class="password-toggle-btn"
                                data-toggle-password="player_password_new"
                                aria-label="Show new password"
                                aria-pressed="false"
                            >
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="terminal-field">
                        <label for="password_confirmation" class="terminal-label">Confirm Password</label>
                        <div class="input-frame">
                            <input
                                type="password"
                                class="terminal-input terminal-input--with-action"
                                name="password_confirmation"
                                id="password_confirmation"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                type="button"
                                class="password-toggle-btn"
                                data-toggle-password="password_confirmation"
                                aria-label="Show confirm password"
                                aria-pressed="false"
                            >
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-brass w-100 mt-2">
                        <span>Update Password</span>
                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.CASHPOT_GAMES = @json($games);
</script>
@endpush

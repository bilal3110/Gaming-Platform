@extends('Frontend.layout.main')

@section('main-section')
<div id="overlay" role="dialog" aria-live="polite" aria-label="Orientation notice">
    <div id="overlay-logo">
        <img src="{{ asset('Frontend/images/logo.png') }}" alt="Cash Pot">
    </div>
    <div class="overlay-title">Rotate Device to Landscape</div>
    <div class="overlay-copy">Cash Pot terminal controls are built for horizontal landscape play.</div>
</div>

<main class="terminal-login">
    <section class="cabinet-showcase" aria-label="Cash Pot arcade preview">
        <div class="cabinet-meta">
            <span class="status-badge">
                <span class="status-dot" aria-hidden="true"></span>
                <span>Terminal Online</span>
            </span>
            <span class="status-badge">3 Playable Titles</span>
        </div>

        <div class="cabinet-art">
            <img src="{{ asset('Frontend/images/bunny.png') }}" alt="Cash Pot mascot">
        </div>

        <div class="cabinet-roster">
            <span class="roster-label">Installed Games:</span>
            <span class="roster-chip">Keno</span>
            <span class="roster-chip">Legendary Panda</span>
            <span class="roster-chip">Viking Jackpot</span>
        </div>
    </section>

    <section class="terminal-auth-panel" aria-label="Player sign in">
        <div class="auth-inner">
            <div class="auth-brand">
                <img src="{{ asset('Frontend/images/logo.png') }}" alt="Cash Pot">
                <span class="status-badge">Player Access</span>
            </div>

            <div class="auth-eyebrow">Player Terminal // Sign In</div>
            <h1 class="auth-title">Access Game Floor</h1>

            @if (session('error'))
                <div class="auth-alert auth-alert--error" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mt-1" aria-hidden="true"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="auth-alert auth-alert--success" role="status">
                    <i class="fa-solid fa-circle-check mt-1" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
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

            <form action="{{ route('gameLogin') }}" method="POST" id="login-form">
                @csrf

                <div class="terminal-field">
                    <label for="username" class="terminal-label">User ID</label>
                    <input
                        type="text"
                        name="player_id"
                        id="username"
                        class="terminal-input"
                        value="{{ old('player_id') }}"
                        placeholder="CashPot-Player-1"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="terminal-field">
                    <label for="password" class="terminal-label">Password</label>
                    <div class="input-frame">
                        <input
                            type="password"
                            name="player_password"
                            id="password"
                            class="terminal-input terminal-input--with-action"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="password-toggle-btn"
                            data-toggle-password="password"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="terminal-check-row">
                    <label class="terminal-check" for="rememberCheck">
                        <input type="checkbox" id="rememberCheck" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember this terminal</span>
                    </label>
                </div>

                <button type="submit" class="btn-brass w-100">
                    <span>Enter Lobby</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </section>
</main>
@endsection

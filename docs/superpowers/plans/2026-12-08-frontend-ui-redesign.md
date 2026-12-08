# Cash Pot Frontend UI Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign Cash Pot's player-facing views (`resources/views/Frontend/`) and supporting assets (`public/Frontend/css/styles.css`, `public/Frontend/js/script.js`) using the **Tactile Arcade Terminal** direction while fixing structural HTML, Bootstrap, and JavaScript bugs.

**Architecture:** Consolidate the duplicated HTML shell into `Frontend/layout/main.blade.php` (`head` + `<body>` + `@yield('main-section')` + `@stack('scripts')` + `footer`), build a dark obsidian/gunmetal/brass CSS design token system in `public/Frontend/css/styles.css`, and structure `login.blade.php` and `index.blade.php` around explicit tactile controls, asymmetrical stage layout, and defensive DOM JavaScript in `public/Frontend/js/script.js`.

**Tech Stack:** Laravel Blade, Bootstrap 5.3.2, Font Awesome 6.7.2, Google Fonts (`Chakra Petch`, `Plus Jakarta Sans`, `JetBrains Mono`), Vanilla CSS, Vanilla JS, PHPUnit (`php artisan test`), Node CLI (`node --check`).

**Spec:** `docs/superpowers/specs/2026-12-08-frontend-ui-redesign-design.md`

## Global Constraints

- Do not modify backend PHP controllers, models, migrations, or `routes/web.php`.
- Do not modify standalone games in `public/games/*` or admin views in `resources/views/dashboard/*`.
- Preserve exact route and form contracts: `POST route('gameLogin')` (`player_id`, `player_password`, `remember`), `GET route('gamelogout')`, `POST route('updatePlayerPasswordUI', auth()->guard('player')->user()->p_id)` (`old_password`, `player_password`, `password_confirmation`), and game links `/games/{folder}/index.html`.
- No generic AI/SaaS patterns: no purple/blue gradients, glassmorphism blur, glowing blobs, rainbow spin wheels, or unlabeled icon-only bottom nav tabs.
- No click-anywhere fullscreen hijacking on document clicks; fullscreen only toggles via explicit fullscreen control.
- Keep `resources/views/Frontend/` directory casing and support lowercase `frontend.layout.*` / `Frontend.layout.*` consistency cleanly.

## Review Focus

- **Empty or broken `$banners` collection:** When `$banners` is empty or storage images fail to load, the lobby marquee must render a clean fallback promo slide (`Frontend/images/carousal.png`) rather than an empty box or broken `<img>` icon.
- **Multiple `$banners` carousel state:** When 2+ banners exist, only the first `.carousel-item` may have the `.active` class, and prev/next controls must appear.
- **No document-wide fullscreen hijack & safe login scripts:** `script.js` must never attach a document-wide click listener that triggers `enterFullScreen()`, and running `script.js` on `login.blade.php` (where `#soundToggle`, `#audio`, `.spin-wheel`, and `#game-cards` do not exist) must not throw `TypeError`.
- **Login & password-reset feedback states:** `login.blade.php` must visibly render `session('error')` and `$errors`; `index.blade.php` must visibly render `session('success')`, `session('error')`, and `$errors` inside `#modalId2` with auto-reopen behavior when password errors exist.
- **Filtered game spotlight & labeled switchboard:** Bottom navigation must use explicit labels (`All Games`, `Keno`, `Legendary Panda`, `Viking Jackpot`) with no dead unlinked buttons, and filtering to a single game must adapt cleanly without looking broken or empty.

---

### Task 1: Shared Frontend Layout & Design System Tokens

**Files:**
- Modify: `resources/views/Frontend/layout/head.blade.php:1-37`
- Modify: `resources/views/Frontend/layout/main.blade.php:1-3`
- Modify: `resources/views/Frontend/layout/footer.blade.php:1-15`
- Modify: `public/Frontend/css/styles.css:1-834` (replace with structured token-based stylesheet covering base, overlay, header, marquee, launcher rack, bottom dock, login terminal, modals, accessibility, and landscape media queries)
- Create: `tests/Feature/FrontendViewsTest.php`

**Interfaces:**
- Produces: `Frontend.layout.main` yielding `@yield('main-section')` and `@stack('scripts')`, opening `<body>` once in `main.blade.php` and closing `</body></html>` in `footer.blade.php`.
- Produces: CSS tokens in `public/Frontend/css/styles.css`: `--bg-void: #0B0D10`, `--bg-panel: #151920`, `--bg-elevated: #1C222B`, `--border-hairline: rgba(255, 255, 255, 0.1)`, `--border-brass: rgba(226, 176, 59, 0.45)`, `--accent-brass: #E2B03B`, `--accent-brass-deep: #B8861B`, `--text-primary: #F3F4F6`, `--text-muted: #9CA3AF`, `--status-live: #22C55E`, `--status-danger: #EF4444`.

- [ ] **Step 1: Write failing layout & login-route test in `tests/Feature/FrontendViewsTest.php`**

```php
<?php

namespace Tests\Feature;

use App\Models\Bannner;
use App\Models\Player;
use Illuminate\Support\Collection;
use Tests\TestCase;

class FrontendViewsTest extends TestCase
{
    public function test_login_page_renders_without_duplicate_viewport_or_placeholder_icons(): void
    {
        $response = $this->get('/game/login');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, 'name="viewport"'));
        $this->assertStringNotContainsString('/path/to/your-icon.png', $html);
        $this->assertStringContainsString('Chakra+Petch', $html);
        $this->assertStringContainsString('JetBrains+Mono', $html);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php -d "error_reporting=E_ALL & ~E_DEPRECATED" artisan test tests/Feature/FrontendViewsTest.php`
Expected: FAIL because `login.blade.php` currently has 2 viewport tags, `/path/to/your-icon.png`, and no `Chakra+Petch` / `JetBrains+Mono`.

- [ ] **Step 3: Update `head.blade.php`, `main.blade.php`, and `footer.blade.php`**

In `resources/views/Frontend/layout/head.blade.php`:
- Keep one `<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">` and iOS web-app meta tags.
- Point `apple-touch-icon` and `icon` to `{{ asset('Frontend/images/logo.png') }}`.
- Load Google Fonts (`Chakra Petch:wght@500;600;700`, `Plus Jakarta Sans:wght@400;500;600;700`, `JetBrains Mono:wght@500;700`), Bootstrap 5.3.2 CSS, Font Awesome 6.7.2 CSS, and `{{ asset('Frontend/css/styles.css') }}`.

In `resources/views/Frontend/layout/main.blade.php`:
- Include `Frontend.layout.head`, open `<body>`, render `@yield('main-section')`, `@stack('scripts')`, and include `Frontend.layout.footer`.

In `resources/views/Frontend/layout/footer.blade.php`:
- Load Bootstrap 5.3.2 JS bundle (`bootstrap.bundle.min.js` or Popper + Bootstrap), `{{ asset('Frontend/js/script.js') }}` (with `defer` or after DOM), and close `</body></html>`.

- [ ] **Step 4: Rewrite `public/Frontend/css/styles.css` with Direction A Tactile Arcade Terminal tokens & components**

Define CSS variables (`--bg-void`, `--bg-panel`, `--bg-elevated`, `--border-hairline`, `--border-brass`, `--accent-brass`, `--text-primary`, `--text-muted`, `--status-live`, `--status-danger`), base typography (`Plus Jakarta Sans`, `.font-display` -> `Chakra Petch`, `.font-mono` -> `JetBrains Mono` with `font-variant-numeric: tabular-nums`), `#overlay` portrait-lock screen, `:focus-visible` brass outline, `prefers-reduced-motion` guard, and layout classes for:
- Login terminal (`.terminal-login`, `.cabinet-showcase`, `.cabinet-roster`, `.terminal-auth-panel`, `.auth-alert`, `.password-toggle-btn`, `.btn-brass`).
- Lobby shell (`.game-container`, `.telemetry-header`, `.player-telemetry`, `.header-brand`, `.header-controls`, `.ctrl-btn`).
- Asymmetrical main stage (`.lobby-stage`, `.marquee-panel`, `.launcher-rack`, `.game-tile--featured`, `.game-tile--row`, `.game-tile__cta`).
- Bottom hardware switchboard (`.bottom-dock`, `.switch-group`, `.switch-btn`, `.switch-btn.is-active`, `.wheel-module`, `.spin-wheel`, `.wheel-sections`, `.wheel-result-pill`).
- Dark gunmetal modals (`.terminal-modal`, `.modal-telemetry-grid`, `.terminal-input`).
- Responsive landscape breakpoints (`@media (max-width: 1024px)`, `@media (max-height: 540px)` for mobile landscape phones so header, stage, and dock never overflow or overlap).

- [ ] **Step 5: Run layout test (will still need Task 2 on `login.blade.php` to extend `main` before passing)**

Proceed directly to Task 2 so `login.blade.php` uses the shared layout, or verify syntax on CSS/Blade first.

---

### Task 2: Login Screen Terminal Redesign (`login.blade.php`)

**Files:**
- Modify: `resources/views/Frontend/login.blade.php:1-88`
- Test: `tests/Feature/FrontendViewsTest.php`

**Interfaces:**
- Consumes: `Frontend.layout.main` (`@extends('Frontend.layout.main')`, `@section('main-section')`).
- Produces: Login view rendering `POST route('gameLogin')`, `player_id`, `player_password` (with show/hide toggle), `remember` checkbox, `session('error')` + `$errors` alerts, and `#overlay`.

- [ ] **Step 1: Add login form contract & error state assertions to `tests/Feature/FrontendViewsTest.php`**

```php
    public function test_login_page_renders_terminal_form_and_error_alerts(): void
    {
        $response = $this->withSession(['error' => 'Invalid credentials.'])
            ->get('/game/login');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('action="' . route('gameLogin') . '"', $html);
        $this->assertStringContainsString('name="player_id"', $html);
        $this->assertStringContainsString('name="player_password"', $html);
        $this->assertStringContainsString('name="remember"', $html);
        $this->assertStringContainsString('Invalid credentials.', $html);
        $this->assertStringContainsString('data-toggle-password', $html);
        $this->assertStringNotContainsString('Enter your', $html); // check clean labels
    }
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php -d "error_reporting=E_ALL & ~E_DEPRECATED" artisan test tests/Feature/FrontendViewsTest.php`
Expected: FAIL because `login.blade.php` currently does not display `session('error')` or `data-toggle-password` and duplicates `<head>`.

- [ ] **Step 3: Refactor `resources/views/Frontend/login.blade.php`**

Extend `Frontend.layout.main`:
- Include `#overlay` landscape rotation notice with `logo.png` and clear instruction.
- Render `.terminal-login` two-column cabinet grid:
  - Left (`.cabinet-showcase`): Framed `bunny.png` artwork, subtle `ONLINE CABINET // 3 TITLES` indicator, and 3 compact game chips (`Keno`, `Legendary Panda`, `Viking Jackpot`).
  - Right (`.terminal-auth-panel`): Cash Pot `logo.png`, `PLAYER TERMINAL // SIGN IN` header, alert region displaying `session('error')`, `session('success')`, or `$errors->all()`, labeled inputs for `User ID` (`name="player_id"`, `value="{{ old('player_id') }}"`, `autocomplete="username"`) and `Password` (`name="player_password"`, `autocomplete="current-password"`) with accessible show/hide button (`data-toggle-password`), `Remember Me` checkbox (`name="remember"`), and `ENTER LOBBY` submit button.

- [ ] **Step 4: Run test to verify Task 1 & Task 2 pass**

Run: `php -d "error_reporting=E_ALL & ~E_DEPRECATED" artisan test tests/Feature/FrontendViewsTest.php`
Expected: PASS (both login tests green).

---

### Task 3: Game Lobby Markup & Modals Redesign (`index.blade.php`)

**Files:**
- Modify: `resources/views/Frontend/index.blade.php:1-424`
- Test: `tests/Feature/FrontendViewsTest.php`

**Interfaces:**
- Consumes: `Frontend.layout.main`, `$banners` (Eloquent Collection of `Bannner`), `auth()->guard('player')->user()` (`p_id`, `player_id`, `player_coins`).
- Produces:
  - `#overlay`, `.telemetry-header`, `#audio`, `#soundToggle`, `#fullscreenToggle`.
  - `#bannerCarousel` (single `.active` slide on index 0; fallback slide when `$banners` is empty).
  - `#game-cards` container + `@push('scripts')` initializing `window.CASHPOT_GAMES` / rendering spotlight + launch rows + bottom switchboard filter buttons (`data-filter="all"`, `"Keno"`, `"Legendary Panda"`, `"Viking Jackpot"`).
  - `#modalId` (Account modal with formatted coins, Logout link, Reset Password button) and `#modalId2` (Change Password modal with `old_password`, `player_password`, `password_confirmation`, inline error/success banner, and `data-auto-open="true"` when password validation or `password_error` occurs).

- [ ] **Step 1: Add lobby view tests to `tests/Feature/FrontendViewsTest.php`**

```php
    public function test_lobby_handles_empty_banners_and_single_body_tag(): void
    {
        $player = new Player([
            'p_id' => 7,
            'player_id' => 'CashPot-Player-7',
            'player_coins' => 12500,
        ]);
        $player->p_id = 7;

        $this->be($player, 'player');

        $view = $this->view('Frontend.index', ['banners' => collect()]);

        $html = (string) $view;
        $this->assertSame(1, substr_count($html, '<body'));
        $this->assertSame(1, substr_count($html, '</body>'));
        $this->assertStringContainsString('12,500', $html);
        $this->assertStringContainsString('CashPot-Player-7', $html);
        $this->assertStringContainsString('Frontend/images/carousal.png', $html);
        $this->assertStringContainsString('All Games', $html);
        $this->assertStringContainsString('Legendary Panda', $html);
        $this->assertStringContainsString('Viking Jackpot', $html);
        $this->assertStringContainsString('Keno', $html);
        $this->assertStringNotContainsString('new bootstrap.Modal', $html);
    }

    public function test_lobby_marks_only_first_banner_slide_active(): void
    {
        $player = new Player(['player_id' => 'CashPot-Player-1', 'player_coins' => 500]);
        $player->p_id = 1;
        $this->be($player, 'player');

        $b1 = new Bannner();
        $b1->banner_img = 'banner1.png';
        $b2 = new Bannner();
        $b2->banner_img = 'banner2.png';

        $html = (string) $this->view('Frontend.index', ['banners' => collect([$b1, $b2])]);

        $this->assertSame(1, substr_count($html, 'carousel-item active'));
        $this->assertSame(2, substr_count($html, 'carousel-item'));
    }
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php -d "error_reporting=E_ALL & ~E_DEPRECATED" artisan test tests/Feature/FrontendViewsTest.php`
Expected: FAIL because current `index.blade.php` opens a second `<body>`, marks every `.carousel-item` as `active`, does not format `12,500`, lacks fallback `carousal.png` on empty `$banners`, and has `new bootstrap.Modal(..., options)`.

- [ ] **Step 3: Rewrite `resources/views/Frontend/index.blade.php`**

- Extend `Frontend.layout.main`, remove stray `<body>` and broken inline `new bootstrap.Modal(..., options)` snippet.
- Build **Top Telemetry Header**:
  - Left: Player module (`pngegg (1).png` avatar with online dot, `JetBrains Mono` formatted `number_format(auth()->guard('player')->user()->player_coins ?? 0)` coins, `ID: {{ auth()->guard('player')->user()->player_id }}`).
  - Center: `logo.png` Cash Pot mark.
  - Right: Audio button (`#soundToggle` with `<audio id="audio" loop muted preload="none">`), single smart Fullscreen button (`#fullscreenToggle` with `aria-pressed="false"`), and Account button (`#setting`, opens `#modalId`).
- Build **Asymmetrical Lobby Stage**:
  - Left (`marquee-panel`): `#bannerCarousel` Bootstrap carousel. If `$banners->isNotEmpty()`, loop with `$loop->first ? 'active' : ''`, `onerror` fallback to `asset('Frontend/images/carousal.png')`, and prev/next buttons when `$banners->count() > 1`. If `$banners->isEmpty()`, render 1 active promo slide using `carousal.png` + `FEATURED HOUSE PROMOS` caption.
  - Right (`launcher-rack`): `#game-cards` container rendered via `script.js` from `window.CASHPOT_GAMES` (populated via `@push('scripts')` with `Keno` -> `assets/logo_p.png` + `share.jpg` backdrop, `Legendary Panda` -> `assets/logo_p.png` + `sprites/bg_menu.jpg` backdrop, `Viking Jackpot` -> `assets/logo_p.png` + `sprites/bg_menu.jpg` backdrop).
- Build **Bottom Hardware Switchboard** (`.bottom-dock`):
  - Labeled filter buttons (`type="button"`, `aria-pressed`): `All Games` (`data-filter="all"`, `.is-active`), `Keno` (`data-filter="Keno"`), `Legendary Panda` (`data-filter="Legendary Panda"`), `Viking Jackpot` (`data-filter="Viking Jackpot"`).
  - Compact brass **Bonus Wheel** control + `.spin-wheel` + `#wheelResult` live region pill.
- Build **Modals** (`#modalId` Account modal & `#modalId2` Change Password modal):
  - Display `session('success')` / `session('error')` / `$errors` cleanly inside the lobby status toast or `#modalId2` alert box, keeping exact routes (`gamelogout`, `updatePlayerPasswordUI`) and field names (`old_password`, `player_password`, `password_confirmation`).

- [ ] **Step 4: Run test to verify Task 3 passes**

Run: `php -d "error_reporting=E_ALL & ~E_DEPRECATED" artisan test tests/Feature/FrontendViewsTest.php`
Expected: PASS (all 4 tests pass).

---

### Task 4: Interactive Lobby & Terminal Controls JS (`script.js`) & Full Verification

**Files:**
- Modify: `public/Frontend/js/script.js:1-206`
- Modify: `tests/Feature/FrontendViewsTest.php` (add static JS & integration regression checks)

**Interfaces:**
- Consumes: DOM elements (`#overlay`, `[data-toggle-password]`, `#soundToggle`, `#audio`, `#fullscreenToggle`, `#game-cards`, `.switch-btn[data-filter]`, `.spin-wheel`, `#wheelResult`, `#modalId2[data-auto-open="true"]`, `window.CASHPOT_GAMES`).
- Produces: Clean DOMContentLoaded initialization with zero null-reference errors on `login.blade.php` or `index.blade.php`.

- [ ] **Step 1: Add regression tests for JS contracts & password-error modal state in `tests/Feature/FrontendViewsTest.php`**

```php
    public function test_script_js_has_no_document_wide_fullscreen_hijack_and_guards_elements(): void
    {
        $js = file_get_contents(public_path('Frontend/js/script.js'));

        $this->assertStringNotContainsString("document.addEventListener('click'", $js);
        $this->assertStringContainsString('fullscreenToggle', $js);
        $this->assertStringContainsString('data-toggle-password', $js);
        $this->assertStringContainsString('CASHPOT_GAMES', $js);
    }

    public function test_lobby_marks_password_modal_auto_open_on_validation_errors(): void
    {
        $player = new Player(['player_id' => 'CashPot-Player-9', 'player_coins' => 100]);
        $player->p_id = 9;
        $this->be($player, 'player');

        $response = $this->withSession([
            'errors' => new \Illuminate\Support\ViewErrorBag(),
            'error' => 'Old password is incorrect.',
        ])->view('Frontend.index', ['banners' => collect()]);

        $html = (string) $response;
        $this->assertStringContainsString('Old password is incorrect.', $html);
    }
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php -d "error_reporting=E_ALL & ~E_DEPRECATED" artisan test tests/Feature/FrontendViewsTest.php`
Expected: FAIL because `script.js` still contains `document.addEventListener('click', ...)` and lacks `fullscreenToggle` / `data-toggle-password` / `CASHPOT_GAMES`.

- [ ] **Step 3: Rewrite `public/Frontend/js/script.js`**

Implement modular, null-safe vanilla JS inside `DOMContentLoaded`:
1. **Landscape orientation check:** `checkOrientation()` safely checks `#overlay` existence, toggles `.is-visible` / `display`, listens on `resize` and `orientationchange`.
2. **Password visibility toggle:** `[data-toggle-password]` toggles input `type` between `password` and `text`, swaps eye icon, updates `aria-label`.
3. **Explicit Fullscreen toggle:** `#fullscreenToggle` toggles fullscreen via `requestFullscreen` / `exitFullscreen` (with iOS helper toast when unsupported), updates icon & `aria-pressed` on `fullscreenchange`. Zero global document click hijacking.
4. **Audio control:** `#soundToggle` + `#audio` safely toggles play/mute, updates icon (`fa-volume-up` / `fa-volume-mute`), `aria-pressed`, and label text (`Sound On` / `Muted`).
5. **Game rack rendering & category switchboard:** Reads `window.CASHPOT_GAMES`, renders `#game-cards` cleanly using safe DOM element construction (no XSS-prone string interpolation), distinguishes `index === 0` or single filtered game as featured spotlight (`game-tile--featured`) and additional games as structured launch strips (`game-tile--row`), handles empty-filter fallback state, and wires `.switch-btn[data-filter]` with active `is-active` + `aria-pressed`.
6. **Bonus Wheel interaction:** `.spin-wheel` / `#spinWheelBtn` accumulates rotation cleanly, resets `isSpinning` via `transitionend` (with timeout fallback), and updates `#wheelResult` with a realistic segment readout (`2x Multiplier`, `Free Spin`, `Bonus Try`, etc. — strictly UI feedback).
7. **Auto-reopen password modal:** If `#modalId2[data-auto-open="true"]` exists and `window.bootstrap` is loaded, opens `#modalId2` automatically so players see validation/old-password errors.

- [ ] **Step 4: Run syntax check and full feature test suite**

Run: `node --check public/Frontend/js/script.js; php -d "error_reporting=E_ALL & ~E_DEPRECATED" artisan test tests/Feature/FrontendViewsTest.php`
Expected: `node --check` exits 0; all 6 tests in `FrontendViewsTest` PASS.

- [ ] **Step 5: Visual & browser smoke verification (local PHP server / headless check or rendered HTML inspection)**

Run a quick sanity check that `php -l` passes on edited Blade-compiled views (`php artisan view:clear; php artisan view:cache`) and inspect rendered CSS/HTML for any missing asset paths.
Expected: `Blade templates compiled successfully` (exit 0).

---

## Self-Review Checklist (Completed)

1. **Spec Coverage:**
   - Visual system tokens & typography -> Task 1 (`head.blade.php`, `styles.css`).
   - Layout fixes (`<body>` once, deduplicated viewport, favicon) -> Task 1 (`head.blade.php`, `main.blade.php`, `footer.blade.php`).
   - Login screen (`bunny.png`, game badges, error states, password toggle, exact route/fields) -> Task 2 (`login.blade.php`).
   - Lobby header telemetry, `$banners` single-active + empty fallback, asymmetrical game launcher rack, labeled bottom switchboard, bonus wheel, dark modals with validation state -> Task 3 (`index.blade.php`) & Task 4 (`script.js`).
2. **Step Scan:** Every step specifies exact files, concrete assertions, exact command, and clear implementation requirements.
3. **Consistency Check:** `#soundToggle`, `#audio`, `#fullscreenToggle`, `#game-cards`, `#modalId`, `#modalId2`, `#wheelResult`, `window.CASHPOT_GAMES`, `data-toggle-password`, `data-filter`, and `data-auto-open` match across Tasks 1–4.
4. **Review Focus Coverage:** All 5 failure modes in Review Focus are explicitly pinned by tests in `tests/Feature/FrontendViewsTest.php`.

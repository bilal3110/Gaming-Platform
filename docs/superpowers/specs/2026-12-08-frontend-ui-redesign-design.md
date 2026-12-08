# Cash Pot Frontend UI Redesign — Direction A: Tactile Arcade Terminal

**Date:** 2026-12-08  
**Scope:** `resources/views/Frontend/` (`layout/head.blade.php`, `layout/main.blade.php`, `layout/footer.blade.php`, `login.blade.php`, `index.blade.php`), `public/Frontend/css/styles.css`, and `public/Frontend/js/script.js`.  
**Reference:** `AI_UI_Design_Guardrails.md`

---

## 1. Intent & Why

Cash Pot’s player interface (`login` and game lobby `index`) currently relies on generic default styling, unlabeled bottom-nav icons, broken markup/JS (`<body>` opened inside `@section`, all carousel slides marked `.active`, undefined `options` in Bootstrap modal init, click-anywhere fullscreen hijack, null-element errors on the login page), and missing state feedback (form errors, empty banners, password-change validation).

The goal is to establish a cohesive, unmistakably product-specific **Tactile Arcade Terminal** interface that:
- Feels like physical slot-cabinet hardware / arcade attract consoles rather than a generic SaaS template.
- Makes player balance, identity, game selection, and audio/fullscreen controls immediately legible in desktop and mobile-landscape viewports.
- Fixes structural, accessibility, and state-handling defects without altering backend routes or controller contracts.

## 2. Goals, Non-Goals & Anti-Goals

### Goals
- **Visual System:** Matte obsidian (`#0B0D10`) and brushed gunmetal (`#151920`) surfaces with hairline brass bezels (`#E2B03B`), crisp `1px` borders, `Chakra Petch` display headings, `Plus Jakarta Sans` UI labels, and `JetBrains Mono` (`tabular-nums`) for coins, IDs, and index numbers.
- **Login Screen (`login.blade.php`):** Split cabinet presentation (`bunny.png` + game roster badges on left; terminal login form on right) with visible Laravel validation/session error alerts (`session('error')`, `$errors`), password show/hide toggle, accessible labels, and a tactile brass `ENTER LOBBY` CTA.
- **Game Lobby (`index.blade.php`):**
  - **Top Telemetry Bar:** Compact player profile module (avatar, live-formatted coin readout, player ID, status indicator), centered Cash Pot emblem, and explicit labeled/icon controls (Audio mute/unmute, Fullscreen toggle, Account/Settings modal trigger).
  - **Asymmetrical Main Stage:** Left pinned **Promo Marquee** (`32%` width on desktop/landscape) rendering `$banners` properly (only index `0` `.active`, prev/next controls, fallback slide using `Frontend/images/carousal.png` when `$banners` is empty or image fails to load); Right **Game Launcher Rack** (`68%`) showcasing the 3 games (`Keno`, `Legendary Panda`, `Viking Jackpot`) with a featured active/first spotlight tile + stacked/structured game launch strips showing title, category tag, index number (`01`–`03`), artwork, and `PLAY` cue—avoiding uniform generic card grids.
  - **Bottom Hardware Switchboard:** Labeled category filter buttons (`All Games`, `Keno`, `Legendary Panda`, `Viking Jackpot`) plus a clean brass **Bonus Wheel** trigger (opening/spinning cleanly without rainbow clutter or stuck spin state). Remove dead unlinked nav icons that have no matching games.
  - **Account & Security Modals:** Clean dark hardware-styled Player Account modal (`USER ID`, formatted `COINS`, `Logout`, `Reset Password`) and Reset Password modal (inline validation error display, old/new/confirm password fields).
- **All UI States:** Handle portrait rotation overlay (`#overlay`), empty `$banners`, broken image `onerror`, active category filter state, empty filter state, audio muted/playing state, fullscreen enter/exit state, and login/password error & success flash messages.

### Non-Goals
- Modifying backend PHP controllers, database models, migrations, or routes (`routes/web.php`, `FrontendController.php`).
- Modifying the standalone HTML5 games inside `public/games/*`.
- Modifying the admin dashboard views (`resources/views/dashboard/*`).

### Anti-Goals
- No purple/blue AI gradients, frosted glassmorphism, glowing neon blobs, or generic "modern SaaS" cards.
- No click-anywhere fullscreen hijacking on every click across the page (fullscreen must only trigger via explicit fullscreen button).
- No unlabeled icon-only navigation tabs.

## 3. Constraints
- **Stack:** Laravel Blade templates, Bootstrap 5.3.2 (keep for modal/carousel compatibility), Font Awesome 6.7.2, Google Fonts (`Chakra Petch`, `Plus Jakarta Sans`, `JetBrains Mono`), vanilla CSS (`public/Frontend/css/styles.css`), vanilla JS (`public/Frontend/js/script.js`).
- **Routes & Form Contracts (must remain exact):**
  - Login form: `POST route('gameLogin')`, fields `player_id`, `player_password`, `remember`.
  - Logout link: `GET route('gamelogout')`.
  - Update password form: `POST route('updatePlayerPasswordUI', auth()->guard('player')->user()->p_id)`, fields `old_password`, `player_password`, `password_confirmation`.
  - Game links: `/games/{folder}/index.html`.
- **View Casing:** Keep `resources/views/Frontend/` paths intact (`Frontend/layout/*`, `Frontend/index.blade.php`, `Frontend/login.blade.php`) and ensure `layout/main.blade.php` wraps `<body>` cleanly once (currently `head.blade.php` ends at `</head>`, `footer.blade.php` closes `</body>`, and `index.blade.php` erroneously opened `<body>` inside `@section('main-section')`).
- **Assets Available:** `public/Frontend/images/bg.png`, `logo.png`, `bunny.png`, `carousal.png`, `pngegg (1).png`; game assets `/games/Keno/assets/logo_p.png` (+ `share.jpg`), `/games/legendrypanda/assets/logo_p.png` (+ `sprites/bg_menu.jpg`), `/games/Viking_Jackpot/assets/logo_p.png` (+ `sprites/bg_menu.jpg`); audio `/Frontend/audio/Video Games Intro (Full Version).wav`.

## 4. Approaches Considered
1. **Direction A — Tactile Arcade Terminal *(Selected)*:** Matte obsidian & gunmetal hardware bezels, hairline brass borders, asymmetrical banner marquee + game launcher rack, labeled bottom switchboard. Best balance of casino/arcade energy, landscape usability, and clear hierarchy.
2. **Direction B — Private Club Lounge:** Warm espresso/champagne editorial layout with serif typography and numbered index rows. Refined, but too quiet for a fast arcade lobby.
3. **Direction C — Live Floor Deck:** Left vertical control rail + dense odds-board layout. Maximizes vertical game area, but departs too sharply from the existing top-stage-bottom flow.

## 5. Architecture & Detailed Component Decisions (Left to Builder Execution)
- **`layout/head.blade.php` & `layout/main.blade.php` & `layout/footer.blade.php`:**
  - Deduplicate `<meta name="viewport">`, fix favicon (`asset('Frontend/images/logo.png')`), remove broken `/path/to/your-icon.png` placeholders, add Google Fonts link (`Chakra Petch`, `Plus Jakarta Sans`, `JetBrains Mono`), and put `<body>` open in `main.blade.php` (matching `</body>` in `footer.blade.php`). Allow `@stack('scripts')` or clean script placement so `index.blade.php` JS runs cleanly inside the body.
- **`login.blade.php`:**
  - Use `@extends('Frontend.layout.main')` (or extend cleanly while keeping standalone fallback consistent—actually extending `main` eliminates duplicated `<head>`/`<script>` boilerplate across `login` and `index`!).
  - Left column: cabinet artwork (`bunny.png`), subtle hardware framing, and 3 compact game-title chips (`Keno`, `Legendary Panda`, `Viking Jackpot`).
  - Right column: Cash Pot emblem, terminal header ("PLAYER TERMINAL // SIGN IN"), session/validation alert banner (`session('error')`, `$errors->any()`), `player_id` + `player_password` (with show/hide toggle), `remember` checkbox, and full-width brass `ENTER LOBBY` button.
- **`index.blade.php`:**
  - Top Telemetry Bar: Player avatar + online dot, `player_coins` formatted with `number_format`, `ID: player_id`, Audio mute/unmute toggle button (syncing icon & state cleanly with `<audio id="audio">`), Fullscreen toggle button (single smart toggle instead of two confusing separate enter/exit buttons, or clear active state), and Account button opening `#modalId`.
  - Main Stage (`games-stage`):
    - Left (`marquee-panel`): Bootstrap carousel showing `$banners` with only the first item `.active`, subtle prev/next controls if >1 banner, and clean fallback promo panel (`carousal.png`) if `$banners->isEmpty()` or images fail to load.
    - Right (`launcher-rack`): Dynamic JS rendering of `$games` with category filtering. First/spotlight game gets a prominent wide horizontal terminal panel; remaining games render as crisp horizontal launch rows/tiles with artwork (`logo_p.png` + subtle game `bg_menu.jpg` backdrop where available), category badge, and `LAUNCH` action. Also handles filtered single-game state cleanly (expands into full spotlight view without looking empty).
  - Bottom Switchboard (`bottom-dock`):
    - Labeled filter pills/keys: `ALL`, `KENO`, `PANDA`, `VIKING` with active brass indicator.
    - Integrated **Bonus Wheel** control button + interactive mini-wheel widget that resets `isSpinning` after transition ends and displays the spin result in a clean status pill (purely visual/UI reward feedback without faking backend coin mutations).
  - Modals (`#modalId`, `#modalId2`):
    - Dark gunmetal surfaces with hairline brass borders, clear close button, formatted player info, Logout & Reset Password triggers, and inline validation/success feedback (`session('success')`, `session('error')`, `$errors`) on password reset. Also auto-reopen `#modalId2` if password validation errors exist.
- **`public/Frontend/css/styles.css` & `public/Frontend/js/script.js`:**
  - Complete rewrite of `styles.css` with CSS custom properties (`--bg-void`, `--bg-panel`, `--bg-elevated`, `--border-hairline`, `--accent-brass`, `--text-primary`, `--text-muted`), responsive landscape breakpoints (`max-width: 990px`, `max-height: 520px` for mobile landscape phones!), accessible `:focus-visible` outlines, and `prefers-reduced-motion` support.
  - Defensive `script.js` with null checks on every DOM query so `login.blade.php` has zero console errors, explicit fullscreen toggle (no document-wide hijack), synced audio mute/unmute button, working spin wheel state reset, and portrait-mode `#overlay` check.

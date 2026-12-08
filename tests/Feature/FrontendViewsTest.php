<?php

namespace Tests\Feature;

use App\Models\Bannner;
use App\Models\Player;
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
    }

    public function test_lobby_handles_empty_banners_and_single_body_tag(): void
    {
        $player = new Player([
            'p_id' => 7,
            'player_id' => 'CashPot-Player-7',
            'player_coins' => 12500,
        ]);
        $player->p_id = 7;

        $this->be($player, 'player');

        $html = (string) $this->view('Frontend.index', ['banners' => collect()]);

        $this->assertSame(1, substr_count($html, '<body'));
        $this->assertSame(1, substr_count($html, '</body>'));
        $this->assertStringContainsString('12,500', $html);
        $this->assertStringContainsString('CashPot-Player-7', $html);
        $this->assertStringContainsString('Frontend/images/carousal.png', $html);
        $this->assertStringContainsString('Frontend/images/promo-panda.jpg', $html);
        $this->assertStringContainsString('Frontend/images/promo-viking.jpg', $html);
        $this->assertSame(1, substr_count($html, 'carousel-item active'));
        $this->assertSame(3, substr_count($html, 'carousel-item'));
        $this->assertStringContainsString('carousel-control-prev', $html);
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

    public function test_script_js_has_no_document_wide_fullscreen_hijack_and_guards_elements(): void
    {
        $js = file_get_contents(public_path('Frontend/js/script.js'));

        $this->assertStringNotContainsString("document.addEventListener('click'", $js);
        $this->assertStringNotContainsString('document.addEventListener("click"', $js);
        $this->assertStringContainsString('fullscreenToggle', $js);
        $this->assertStringContainsString('data-toggle-password', $js);
        $this->assertStringContainsString('CASHPOT_GAMES', $js);
    }

    public function test_lobby_marks_password_modal_auto_open_on_error_session(): void
    {
        $player = new Player(['player_id' => 'CashPot-Player-9', 'player_coins' => 100]);
        $player->p_id = 9;
        $this->be($player, 'player');

        $this->withSession(['error' => 'Old password is incorrect.']);
        $html = (string) $this->view('Frontend.index', ['banners' => collect()]);

        $this->assertStringContainsString('Old password is incorrect.', $html);
        $this->assertStringContainsString('data-auto-open="true"', $html);
    }

    public function test_lobby_renders_without_authenticated_player_without_throwing(): void
    {
        $html = (string) $this->view('Frontend.index', ['banners' => collect()]);

        $this->assertStringContainsString('ID: N/A', $html);
        $this->assertStringContainsString('/game/password/update/0', $html);
    }

    public function test_lobby_renders_success_flash_and_validation_errors_bag(): void
    {
        $player = new Player(['player_id' => 'CashPot-Player-3', 'player_coins' => 250]);
        $player->p_id = 3;
        $this->be($player, 'player');

        $bag = new \Illuminate\Support\ViewErrorBag();
        $bag->put('default', new \Illuminate\Support\MessageBag(['player_password' => ['The password confirmation does not match.']]));

        $this->withSession(['success' => 'Player password updated successfully.']);
        $html = (string) $this->view('Frontend.index', [
            'banners' => collect(),
            'errors' => $bag,
        ]);

        $this->assertStringContainsString('lobby-flash', $html);
        $this->assertStringContainsString('Player password updated successfully.', $html);
        $this->assertStringContainsString('The password confirmation does not match.', $html);
        $this->assertStringContainsString('data-auto-open="true"', $html);
    }

    public function test_login_renders_validation_errors_bag(): void
    {
        $bag = new \Illuminate\Support\ViewErrorBag();
        $bag->put('default', new \Illuminate\Support\MessageBag(['player_id' => ['The player id field is required.']]));

        $html = (string) $this->view('Frontend.login', ['errors' => $bag]);

        $this->assertStringContainsString('The player id field is required.', $html);
    }

    public function test_lobby_renders_carousel_controls_and_onerror_for_multiple_banners(): void
    {
        $player = new Player(['player_id' => 'CashPot-Player-4', 'player_coins' => 400]);
        $player->p_id = 4;
        $this->be($player, 'player');

        $b1 = new Bannner();
        $b1->banner_img = 'b1.png';
        $b2 = new Bannner();
        $b2->banner_img = 'b2.png';

        $html = (string) $this->view('Frontend.index', ['banners' => collect([$b1, $b2])]);

        $this->assertStringContainsString('carousel-control-prev', $html);
        $this->assertStringContainsString('carousel-control-next', $html);
        $this->assertStringContainsString("this.src='", $html);
    }

    public function test_styles_css_handles_overflow_scroll_and_compact_launcher_stacking(): void
    {
        $css = file_get_contents(public_path('Frontend/css/styles.css'));

        $this->assertMatchesRegularExpression('/\.auth-inner\s*\{[^}]*margin:\s*auto;/s', $css);
        $this->assertDoesNotMatchRegularExpression('/\.terminal-auth-panel\s*\{[^}]*justify-content:\s*center;/s', $css);
        $this->assertMatchesRegularExpression('/@media\s*\(max-width:\s*1120px\)/', $css);
    }
}

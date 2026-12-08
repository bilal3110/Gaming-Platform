document.addEventListener('DOMContentLoaded', () => {
  initOrientationGuard();
  initPasswordToggles();
  initFullscreenToggle();
  initAudioToggle();
  initGameLauncher();
  initBonusWheel();
  initAutoOpenModals();
  initFlashAutoDismiss();
});

function initOrientationGuard() {
  const overlay = document.getElementById('overlay');
  if (!overlay) return;

  const update = () => {
    const isPortrait = window.matchMedia('(orientation: portrait)').matches;
    overlay.classList.toggle('is-visible', isPortrait);
  };

  update();
  window.addEventListener('resize', update);
  window.addEventListener('orientationchange', update);
}

function initPasswordToggles() {
  const buttons = document.querySelectorAll('[data-toggle-password]');
  buttons.forEach((button) => {
    const targetId = button.getAttribute('data-toggle-password');
    const input = targetId ? document.getElementById(targetId) : null;
    if (!input) return;

    button.addEventListener('click', () => {
      const reveal = input.type === 'password';
      input.type = reveal ? 'text' : 'password';
      button.setAttribute('aria-pressed', String(reveal));
      button.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');

      const icon = button.querySelector('i');
      if (icon) {
        icon.className = reveal ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
      }
    });
  });
}

function initFullscreenToggle() {
  const toggleBtn = document.getElementById('fullscreenToggle');
  if (!toggleBtn) return;

  const labelEl = document.getElementById('fullscreenLabel');
  const iconEl = toggleBtn.querySelector('i');
  const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

  const getFullscreenElement = () =>
    document.fullscreenElement ||
    document.webkitFullscreenElement ||
    document.mozFullScreenElement ||
    document.msFullscreenElement ||
    null;

  const syncState = () => {
    const active = Boolean(getFullscreenElement());
    toggleBtn.setAttribute('aria-pressed', String(active));
    if (labelEl) {
      labelEl.textContent = active ? 'Exit Full' : 'Fullscreen';
    }
    if (iconEl) {
      iconEl.className = active ? 'fa-solid fa-compress' : 'fa-solid fa-expand';
    }
  };

  const showIOSNotice = () => {
    let notice = document.getElementById('iosFullscreenNotice');
    if (!notice) {
      notice = document.createElement('div');
      notice.id = 'iosFullscreenNotice';
      notice.className = 'lobby-flash auth-alert auth-alert--success';
      notice.textContent = 'For iOS fullscreen, use Share → Add to Home Screen.';
      document.body.appendChild(notice);
    }
    notice.style.display = 'flex';
    window.setTimeout(() => {
      notice.style.display = 'none';
    }, 4500);
  };

  toggleBtn.addEventListener('click', () => {
    const active = Boolean(getFullscreenElement());
    const root = document.documentElement;

    if (!active) {
      if (isIOS && !root.requestFullscreen && !root.webkitRequestFullscreen) {
        showIOSNotice();
        return;
      }

      const req =
        root.requestFullscreen ||
        root.webkitRequestFullscreen ||
        root.mozRequestFullScreen ||
        root.msRequestFullscreen;

      if (req) {
        Promise.resolve(req.call(root)).catch(() => {
          if (isIOS) showIOSNotice();
        });
      } else if (isIOS) {
        showIOSNotice();
      }
      return;
    }

    const exit =
      document.exitFullscreen ||
      document.webkitExitFullscreen ||
      document.mozCancelFullScreen ||
      document.msExitFullscreen;

    if (exit) {
      Promise.resolve(exit.call(document)).catch(() => {});
    }
  });

  ['fullscreenchange', 'webkitfullscreenchange', 'mozfullscreenchange', 'MSFullscreenChange'].forEach((evt) => {
    document.addEventListener(evt, syncState);
  });

  syncState();
}

function initAudioToggle() {
  const soundToggle = document.getElementById('soundToggle');
  const audio = document.getElementById('audio');
  if (!soundToggle || !audio) return;

  const labelEl = document.getElementById('soundToggleLabel');
  const iconEl = soundToggle.querySelector('i');

  const syncAudioUI = (playing) => {
    soundToggle.setAttribute('aria-pressed', String(playing));
    if (labelEl) {
      labelEl.textContent = playing ? 'Sound On' : 'Muted';
    }
    if (iconEl) {
      iconEl.className = playing ? 'fa-solid fa-volume-up' : 'fa-solid fa-volume-mute';
    }
  };

  syncAudioUI(false);

  soundToggle.addEventListener('click', () => {
    if (audio.paused || audio.muted) {
      audio.muted = false;
      audio
        .play()
        .then(() => syncAudioUI(true))
        .catch(() => syncAudioUI(false));
    } else {
      audio.pause();
      audio.muted = true;
      syncAudioUI(false);
    }
  });
}

function initGameLauncher() {
  const container = document.getElementById('game-cards');
  if (!container) return;

  const games = Array.isArray(window.CASHPOT_GAMES) ? window.CASHPOT_GAMES : [];
  const countReadout = document.getElementById('gameCountReadout');
  const filterButtons = document.querySelectorAll('.switch-btn[data-filter]');

  const buildTile = (game, isFeatured) => {
    const link = document.createElement('a');
    link.href = `/games/${encodeURIComponent(game.folder)}/index.html`;
    link.className = `game-tile ${isFeatured ? 'game-tile--featured' : 'game-tile--row'}`;

    const backdrop = document.createElement('div');
    backdrop.className = 'game-tile__backdrop';
    if (game.backdrop) {
      backdrop.style.backgroundImage = `url('${game.backdrop}')`;
    }

    const scrim = document.createElement('div');
    scrim.className = 'game-tile__scrim';

    link.appendChild(backdrop);
    link.appendChild(scrim);

    const img = document.createElement('img');
    img.src = game.thumbnail || '/Frontend/images/logo.png';
    img.alt = game.title;
    img.onerror = function handleImgError() {
      this.onerror = null;
      this.src = '/Frontend/images/logo.png';
    };

    if (isFeatured) {
      const top = document.createElement('div');
      top.className = 'game-tile__top';

      const code = document.createElement('span');
      code.className = 'game-tile__index';
      code.textContent = `UNIT // ${game.code || '01'}`;

      const cat = document.createElement('span');
      cat.className = 'game-tile__cat';
      cat.textContent = game.category || 'Game';

      top.appendChild(code);
      top.appendChild(cat);

      const center = document.createElement('div');
      center.className = 'game-tile__center';
      img.className = 'game-tile__logo';
      center.appendChild(img);

      const footer = document.createElement('div');
      footer.className = 'game-tile__footer';

      const info = document.createElement('div');
      const title = document.createElement('h2');
      title.className = 'game-tile__title';
      title.textContent = game.title;

      const desc = document.createElement('p');
      desc.className = 'game-tile__desc';
      desc.textContent = game.tagline || '';

      info.appendChild(title);
      info.appendChild(desc);

      const cta = document.createElement('span');
      cta.className = 'game-tile__cta';
      cta.innerHTML = '<span>Launch</span><i class="fa-solid fa-play" aria-hidden="true"></i>';

      footer.appendChild(info);
      footer.appendChild(cta);

      link.appendChild(top);
      link.appendChild(center);
      link.appendChild(footer);
      return link;
    }

    img.className = 'game-tile__thumb';

    const info = document.createElement('div');
    info.className = 'game-tile__info';

    const metaRow = document.createElement('div');
    metaRow.className = 'd-flex align-items-center gap-2';

    const code = document.createElement('span');
    code.className = 'game-tile__index';
    code.textContent = game.code || '';

    const cat = document.createElement('span');
    cat.className = 'game-tile__cat';
    cat.textContent = game.category || 'Game';

    metaRow.appendChild(code);
    metaRow.appendChild(cat);

    const title = document.createElement('h2');
    title.className = 'game-tile__title';
    title.textContent = game.title;

    const desc = document.createElement('p');
    desc.className = 'game-tile__desc';
    desc.textContent = game.tagline || '';

    info.appendChild(metaRow);
    info.appendChild(title);
    info.appendChild(desc);

    const cta = document.createElement('span');
    cta.className = 'game-tile__cta';
    cta.innerHTML = '<span>Play</span><i class="fa-solid fa-play" aria-hidden="true"></i>';

    link.appendChild(img);
    link.appendChild(info);
    link.appendChild(cta);
    return link;
  };

  const renderGames = (list) => {
    container.innerHTML = '';
    container.classList.toggle('is-single', list.length <= 1);

    if (countReadout) {
      countReadout.textContent = `${list.length} ${list.length === 1 ? 'Title' : 'Titles'}`;
    }

    if (list.length === 0) {
      const empty = document.createElement('div');
      empty.className = 'launcher-empty';
      empty.textContent = 'No games match the selected filter.';
      container.appendChild(empty);
      return;
    }

    list.forEach((game, idx) => {
      container.appendChild(buildTile(game, idx === 0));
    });
  };

  filterButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      filterButtons.forEach((item) => {
        item.classList.remove('is-active');
        item.setAttribute('aria-pressed', 'false');
      });

      btn.classList.add('is-active');
      btn.setAttribute('aria-pressed', 'true');

      const filter = btn.getAttribute('data-filter');
      const filtered =
        !filter || filter === 'all'
          ? games
          : games.filter((game) => game.category === filter);

      renderGames(filtered);
    });
  });

  renderGames(games);
}

function initBonusWheel() {
  const trigger = document.getElementById('spinWheelBtn');
  const wheel = document.querySelector('.wheel-sections');
  const resultEl = document.getElementById('wheelResult');
  if (!trigger || !wheel) return;

  const outcomes = [
    '2x Multiplier Spot',
    'Free Round Pick',
    'Lucky Line Active',
    'Hot Reel Boost',
    'Jackpot Tracker',
    'Bonus Try Ready',
  ];

  let isSpinning = false;
  let totalRotation = 0;

  const finishSpin = () => {
    if (!isSpinning) return;
    isSpinning = false;
    trigger.disabled = false;
    if (resultEl) {
      const pick = outcomes[Math.floor(Math.random() * outcomes.length)];
      resultEl.textContent = pick;
    }
  };

  wheel.addEventListener('transitionend', finishSpin);

  trigger.addEventListener('click', () => {
    if (isSpinning) return;
    isSpinning = true;
    trigger.disabled = true;

    if (resultEl) {
      resultEl.textContent = 'Spinning...';
    }

    const extraDegrees = 1080 + Math.floor(Math.random() * 360);
    totalRotation += extraDegrees;

    wheel.style.transition = 'transform 2.6s cubic-bezier(0.17, 0.67, 0.24, 1)';
    wheel.style.transform = `rotate(${totalRotation}deg)`;

    window.setTimeout(finishSpin, 2800);
  });
}

function initAutoOpenModals() {
  const pwdModalEl = document.getElementById('modalId2');
  if (!pwdModalEl || pwdModalEl.getAttribute('data-auto-open') !== 'true') return;
  if (typeof window.bootstrap === 'undefined' || !window.bootstrap.Modal) return;

  const modal = window.bootstrap.Modal.getOrCreateInstance(pwdModalEl);
  modal.show();
}

function initFlashAutoDismiss() {
  const flash = document.querySelector('.lobby-flash');
  if (!flash) return;

  window.setTimeout(() => {
    flash.style.display = 'none';
  }, 5000);
}

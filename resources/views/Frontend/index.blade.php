@extends('frontend.layout.main')
@section('main-section')

    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="modal fade" id="modalId2" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
                        role="dialog" aria-labelledby="modalTitleId" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
                            <div class="modal-content p-3" style="background-color: rgb(31, 29, 29);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <!-- <h5 class="modal-title" id="modalTitleId">
                                    Modal title
                                  </h5> -->

                                    <button style="filter: invert(1) grayscale(100%) brightness(200%);" type="button"
                                        class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    {{-- <span id="soundToggle">
                                        <i class="fas fa-volume-up"></i>
                                    </span> --}}
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-column justify-content-center align-items-center gap-2">
                                        <div class="modal-logo">
                                            <img style="width: 100px;" src="{{ asset('Frontend/images/logo.png') }}"
                                                alt="">
                                        </div>
                                        <div
                                            class="modal-text d-flex flex-column justify-content-center align-items-center">
                                            <p
                                                style="
                  color: #f5cc00; font-size: 22px; font-weight: 600;
                  ">
                                                <strong>Change Password
                                            </p>

                                        </div>
                                        <div class="modal-btns d-flex justify-content-center align-items-center gap-2">
                                            <form
                                                action="{{ route('updatePlayerPasswordUI', auth()->guard('player')->user()->p_id) }}"
                                                method="POST" id="updatepwdForm">
                                                @csrf
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Old Password</label>
                                                    <input type="password" class="form-control" name="old_password" required
                                                        id="" placeholder="" />
                                                </div>
                                                <div class="mb-3">
                                                    <label for="" class="form-label">New Password</label>
                                                    <input type="password" class="form-control" name="player_password"
                                                        required id="" placeholder="" />
                                                </div>
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Confirm Password</label>
                                                    <input type="password" class="form-control" name="password_confirmation"
                                                        required id="" placeholder="" />
                                                </div>
                                                <div class="form-group" id="login-btn">
                                                    <button type="submit" class="btn btn-primary">OK</button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal Body -->
                    <div class="modal fade" id="modalId" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
                        role="dialog" aria-labelledby="modalTitleId" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
                            <div class="modal-content p-3" style="background-color: rgb(31, 29, 29);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <!-- <h5 class="modal-title" id="modalTitleId">
                                        Modal title
                                      </h5> -->

                                    <button style="filter: invert(1) grayscale(100%) brightness(200%);" type="button"
                                        class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    <span id="soundToggle">
                                        <i class="fas fa-volume-mute"></i>
                                    </span>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-column justify-content-center align-items-center gap-2">
                                        <div class="modal-logo">
                                            <img style="width: 200px;" src="{{ asset('Frontend/images/logo.png') }}"
                                                alt="">
                                        </div>
                                        <div
                                            class="modal-text d-flex flex-column justify-content-center align-items-center">
                                            <p style="
                      color: #f5cc00;
                      ">
                                                <strong>USER ID: </strong>{{ auth()->guard('player')->user()->player_id }}
                                            </p>
                                            <p style="
                      color: #f5cc00;
                      ">
                                                <strong>COINS: </strong>{{ auth()->guard('player')->user()->player_coins }}
                                            </p>
                                        </div>
                                        <div class="modal-btns d-flex justify-content-center align-items-center gap-2">
                                            <span>
                                                <a href="{{ route('gamelogout') }}">Logout</a>
                                            </span>
                                            <span>
                                                <a data-bs-toggle="modal" data-bs-target="#modalId2">Reset Password</a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Optional: Place to the bottom of scripts -->
                    <script>
                        const myModal = new bootstrap.Modal(
                            document.getElementById("modalId"),
                            options,
                        );
                    </script>

                </div>
            </div>
        </div>
        <div id="overlay">
            <div id="overlay-logo">
                <img src="{{ asset('Frontend/images/logo.png') }}" alt="">
            </div>
            <small>
                Please rotate your device to landscape mode 📱
            </small>
        </div>
        <!-- <div class="fullscreen-wrapper">
                          <video src="images/bgvid.mp4" class="bg-vid" autoplay muted loop playsinline ></video> -->
        <div class="game-container">
            <!-- Header with profile and controls -->
            <div class="header">
                <div class="profile-container">
                    <div class="avatar-container">
                        <div class="avatar-frame">
                            <div class="avatar">
                                <img src="{{ asset('Frontend/images/pngegg (1).png') }}" alt="Player avatar" />
                            </div>
                        </div>
                        <div class="heart-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                fill="#ff3366" stroke="#ff3366" stroke-width="2">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="info-container">
                        <div class="coins">
                            <div class="coin-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                    viewBox="0 0 24 24" fill="#1e293b" stroke="#1e293b" stroke-width="2">
                                    <circle cx="12" cy="12" r="8"></circle>
                                </svg>
                            </div>
                            <div class="coin-amount">{{ auth()->guard('player')->user()->player_coins ?? 0 }}</div>
                        </div>
                        <div class="id">ID: {{ auth()->guard('player')->user()->player_id }}</div>
                        <div class="progress-bar">
                            <div class="progress"></div>
                        </div>
                    </div>
                </div>

                <div class="logo">
                    <img src="{{ asset('Frontend/images/logo.png') }}" alt="CASH POT" />
                </div>

                <div class="controls">
                    <div class="control-button" data-bs-toggle="modal" data-bs-target="#modalId" id="setting">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </div>
                    <div class="control-button" onclick="enterFullScreen()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="4 10 10 10 10 4"></polyline>
                            <polyline points="20 14 14 14 14 20"></polyline>
                            <line x1="14" y1="14" x2="21" y2="21"></line>
                            <line x1="3" y1="3" x2="10" y2="10"></line>
                        </svg>
                    </div>
                    <div class="control-button" onclick="exitFullScreen()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="4 14 10 14 10 20"></polyline>
                            <polyline points="20 10 14 10 14 4"></polyline>
                            <line x1="14" y1="10" x2="21" y2="3"></line>
                            <line x1="3" y1="21" x2="10" y2="14"></line>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Audio control -->
            <div class="audio-control">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" style="margin-right: 8px">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                </svg>
                <audio id="audio" loop autoplay muted>
                    <source src="{{ asset('Frontend/audio/Video Games Intro (Full Version).wav') }}" type="audio/mpeg">
                </audio>
                Music Game
            </div>

            <!-- Game cards -->
            <div class="games-container">
                <div class="game-card-caraosal">
                    <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($banners as $banner)
                                <div class="carousel-item active">
                                    <img src="{{ asset('storage/image/' . $banner->banner_img) }}" class="d-block"
                                        alt="..." />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @php
                    $games = [
                        [
                            'id' => 1,
                            'title' => 'Keno',
                            'category' => 'Keno',
                            'folder' => 'Keno',
                            'thumbnail' => 'logo_p.png',
                        ],
                        [
                            'id' => 2,
                            'title' => 'Legendary Panda',
                            'category' => 'Legendary Panda',
                            'folder' => 'legendrypanda',
                            'thumbnail' => 'logo_p.png',
                        ],
                        [
                            'id' => 3,
                            'title' => 'Viking Jackpot',
                            'category' => 'Viking Jackpot',
                            'folder' => 'Viking_Jackpot',
                            'thumbnail' => 'logo_p.png',
                        ],
                    ];
                @endphp
                <div class="game-cards" id="game-cards">
                    <!-- Games will be dynamically injected here -->
                </div>

                <!-- Bottom navigation -->
                <div class="bottom-nav">
                    <div class="nav-item" data-filter="all">
                        <div class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                                <line x1="1" y1="14" x2="7" y2="14"></line>
                                <line x1="9" y1="8" x2="15" y2="8"></line>
                                <line x1="17" y1="16" x2="23" y2="16"></line>
                            </svg>
                        </div>
                        <!-- All -->
                    </div>

                    <div class="nav-item" data-filter="Legendary Panda">
                        <div class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z">
                                </path>
                            </svg>
                        </div>
                        <!-- Love -->
                    </div>

                    <div class="nav-item" data-filter="Viking Jackpot">
                        <div class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <!-- Slot -->
                    </div>

                    <div class="spin-wheel">
                        <div class="wheel-sections">
                            <div class="wheel-section section1"></div>
                            <div class="wheel-section section2"></div>
                            <div class="wheel-section section3"></div>
                            <div class="wheel-section section4"></div>
                            <div class="wheel-section section5"></div>
                            <div class="wheel-section section6"></div>
                            <div class="wheel-section section7"></div>
                            <div class="wheel-section section8"></div>
                        </div>
                        <div class="wheel-center"></div>
                    </div>

                    <div class="nav-item" data-filter="Keno">
                        <div class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                            </svg>
                        </div>
                        <!-- Fish -->
                    </div>

                    <div class="nav-item">
                        <div class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                <path
                                    d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z">
                                </path>
                            </svg>
                        </div>
                        <!-- Other -->
                    </div>

                    <div class="nav-item">
                        <div class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="6" y="3" width="12" height="18" rx="2" ry="2"></rect>
                                <line x1="12" y1="7" x2="12" y2="7"></line>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            {{-- </div> --}}
        @endsection
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const games = @json($games);

                function displayGames(filteredGames) {
                    const container = document.getElementById('game-cards');
                    if (!container) {
                        console.error('Game cards container not found');
                        return;
                    }

                    container.innerHTML = '';

                    filteredGames.forEach((game, index) => {
                        const gameElement = document.createElement('a');
                        gameElement.href = `/games/${game.folder}/index.html`;
                        gameElement.className = `game-card ${index === 0 ? 'first-game' : ''}`;

                        const imagePath = `/games/${game.folder}/assets/${game.thumbnail}`;

                        gameElement.innerHTML = `
                <img src="${imagePath}" alt="${game.title}" onerror="this.onerror=null; this.src='/default-game-image.png';" />

            `;
                        container.appendChild(gameElement);
                    });

                    console.log(`Displayed ${filteredGames.length} games`);
                }

                const navItems = document.querySelectorAll('.nav-item');
                navItems.forEach(item => {
                    item.addEventListener('click', function() {
                        navItems.forEach(navItem => navItem.classList.remove('active'));
                        this.classList.add('active');

                        const filter = this.getAttribute('data-filter');
                        let filteredGames;

                        if (!filter || filter === 'all') {
                            filteredGames = games;
                        } else {
                            filteredGames = games.filter(game => game.category === filter);
                        }

                        displayGames(filteredGames);
                    });
                });

                displayGames(games);
            });
        </script>

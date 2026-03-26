<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <!-- iOS fullscreen meta tags -->
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta
      name="apple-mobile-web-app-status-bar-style"
      content="black-translucent"
    />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Add a custom icon for the home screen -->
    <link rel="apple-touch-icon" href="/path/to/your-icon.png" />

    <!-- Add a splash screen -->
    <link rel="apple-touch-startup-image" href="/path/to/splash.png" />
    <!-- Bootstrap CSS v5.2.1 -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <link rel="stylesheet" href="{{asset('Frontend/css/styles.css')}}" />
    <link rel="icon" href="{{asset('Frontend/images/logo.png')}}" type="image/x-icon" />
    <title>CASH POT Game Interface</title>
  </head>
  <body>
    <div id="overlay">
      <div id="overlay-logo">
        <img src="{{asset('Frontend/images/logo.png')}}" alt="">
      </div>
      <small>
        Please rotate your device to landscape mode 📱
      </small>
    </div>
      <div class="login-container">
        <div class="login-img">
            <img src="{{asset('Frontend/images/bunny.png')}}" alt="">
        </div>
        <div class="login-content">
            <div class="login-form">
                <div class="login-logo">
                    <img src="{{asset('Frontend/images/logo.png')}}" alt="">
                </div>
                <form action="{{route('gameLogin')}}" method="POST" id="login-form">
                  @csrf
                    <div class="form-group">
                        <input type="text" name="player_id" id="username" class="form-control" placeholder="User ID" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="player_password" id="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="form-check" id="checkbox">
                        <input class="form-check-input" type="checkbox" value="" name="remember" />
                        <label class="form-check-label" for=""> Remember Me </label>
                    </div>
                    <div class="form-group" id="login-btn">
                        <button type="submit" class="btn btn-primary">OK</button>
                    </div>
                </form>
            </div>
        </div>
      </div>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="{{asset('Frontend/js/script.js')}}"></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
      integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
      crossorigin="anonymous"
    ></script>
  </body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Hafsa - Tutor Website</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
 <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">




    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    </head>


<body>

  <header id="header" class="header d-flex align-items-center sticky-top shadow-sm bg-white">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="{{ route('web.index') }}" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">Hafsa's Tutors</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('web.index') }}" class="{{ request()->routeIs('web.index') ? 'active' : '' }}">Home</a></li>
          <li><a href="{{ route('web.about') }}" class="{{ request()->routeIs('web.about') ? 'active' : '' }}">About</a></li>
          <li><a href="{{ route('web.courses') }}" class="{{ request()->routeIs('web.courses') ? 'active' : '' }}">Courses</a></li>
          <li><a href="{{ route('web.trainers') }}" class="{{ request()->routeIs('web.trainers') ? 'active' : '' }}">Trainers</a></li>
          <li><a href="{{ route('web.events') }}" class="{{ request()->routeIs('web.events') ? 'active' : '' }}">Events</a></li>
          <li><a href="{{ route('web.pricing') }}" class="{{ request()->routeIs('web.pricing') ? 'active' : '' }}">Pricing</a></li>
          <li><a href="{{ route('web.contact') }}" class="{{ request()->routeIs('web.contact') ? 'active' : '' }}">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
      <div class="ms-3 d-flex align-items-center">
        @if (Route::has('login'))
            @auth
                <span class="me-3 d-none d-lg-inline text-muted">Hi, {{ Auth::user()->name }}</span>

                @if(Auth::user()->role == 2)
                    <a class="btn-getstarted me-2" href="{{ route('dashboard') }}">Admin Panel</a>
                @elseif(Auth::user()->role == 1)
                    <a class="btn-getstarted me-2" href="{{ url('/author/dashboard') }}" style="background: #3498db; border-color: #3498db;">Author Panel</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" id="logout-form" class="d-none">
                    @csrf
                </form>

                <a class="btn-getstarted" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   style="background: #ff4d4d; border-color: #ff4d4d;">
                    Logout
                </a>

            @else
                <a class="btn-getstarted me-2" href="{{ route('login') }}">Login</a>

                @if (Route::has('register'))
                    <a class="btn-getstarted" href="{{ route('register') }}" style="background: #5fcf80; border-color: #5fcf80;">
                        Register
                    </a>
                @endif
            @endauth
        @endif
    </div>
  </header>

  <main class="main">
      @yield('content')
  </main>

  <footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="{{ route('web.index') }}" class="logo d-flex align-items-center">
            <span class="sitename">Hafsa's Tutors</span>
          </a>
          <div class="footer-contact pt-3">
            <p>A108 Adam Street</p>
            <p>New York, NY 535022</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
            <p><strong>Email:</strong> <span>info@example.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="{{ route('web.index') }}">Home</a></li>
            <li><a href="{{ route('web.about') }}">About us</a></li>
            <li><a href="{{ route('web.courses') }}">Courses</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Our Newsletter</h4>
          <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>

          {{-- Laravel mein form handle karne ke liye CSRF token zaroori hai --}}
          <form action="#" method="post" class="php-email-form">
            @csrf
            <div class="newsletter-form">
              <input type="email" name="email">
              <input type="submit" value="Subscribe">
            </div>
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Your subscription request has been sent. Thank you!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Hafsa's Tutors</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a href="https://themewagon.com">ThemeWagon</a>
      </div>
    </div>

  </footer>
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>

<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bundle TV | Satellite TV & Internet Packages | Call +1 (866) 420-6110')</title>
    <meta name="description" content="@yield('meta_description', 'Compare satellite TV packages, satellite internet plans, and TV and internet bundles available at your address with Bundle TV. Call +1 (866) 420-6110 to order new service.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Bundle TV, bundletv.org, satellite TV packages, satellite TV deals, satellite internet plans, TV and internet bundles, sports TV packages, rural internet service, new satellite TV service, order satellite TV')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://bundletv.org{{ request()->getPathInfo() === '/' ? '/' : request()->getPathInfo() }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Bundle TV">
    <meta property="og:title" content="@yield('title', 'Bundle TV | Satellite TV & Internet Packages | Call +1 (866) 420-6110')">
    <meta property="og:description" content="@yield('meta_description', 'Compare satellite TV packages, satellite internet plans, and TV and internet bundles available at your address with Bundle TV. Call +1 (866) 420-6110 to order new service.')">
    <meta property="og:url" content="https://bundletv.org{{ request()->getPathInfo() === '/' ? '/' : request()->getPathInfo() }}">
    <link rel="shortcut icon" href="/frontend/assets/my-img/favicon.png" type="image/x-icon">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="/frontend/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/frontend/assets/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Theme CSS -->
    <link href="/frontend/assets/css/style.css" rel="stylesheet">
    @stack('styles')
</head>

<body>

    <!-- ========== TOP BAR ========== -->
    <div class="topbar">
      <div class="container">
        <div class="d-flex align-items-center justify-content-between">
          <ul class="topbar-info list-unstyled mb-0 d-none d-md-flex">
            <li><a href="tel:+18664206110"><i class="bi bi-telephone-fill"></i>+1 (866) 420-6110</a></li>
            <li><a href="mailto:sales@bundletv.org"><i class="bi bi-envelope-fill"></i>sales@bundletv.org</a></li>
            <!-- <li><span><i class="bi bi-globe2"></i>bundletv.org</span></li> -->
          </ul>
          <ul class="topbar-info list-unstyled mb-0 d-md-none">
            <li><a href="tel:+18664206110"><i class="bi bi-telephone-fill"></i>Call +1 (866) 420-6110</a></li>
          </ul>
          <div class="d-none d-sm-block small text-white-50">
            Authorized Satellite TV &amp; Internet Retailer · No Assistance Fee
          </div>
        </div>
      </div>
    </div>

    <!-- ========== STICKY HEADER / NAVBAR ========== -->
    <header class="site-header" id="siteHeader">
      <nav class="navbar navbar-expand-lg">
        <div class="container">

          <!-- Logo -->
          <a class="navbar-brand" href="{{ url('/') }}">
            <svg class="brand-mark" viewBox="0 0 60 60" aria-hidden="true">
              <defs>
                <clipPath id="c">
                  <circle cx="30" cy="30" r="30" />
                </clipPath>
              </defs>
              <circle cx="30" cy="30" r="30" fill="var(--primary)" />
              <g clip-path="url(#c)" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round">
                <path d="M-4 20 Q15 8 30 20 T64 20" />
                <path d="M-4 32 Q15 20 30 32 T64 32" />
                <path d="M-4 44 Q15 32 30 44 T64 44" />
              </g>
            </svg>
            <span class="brand-text">Bundle TV</span>
          </a>

          <!-- Mobile toggler -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
          </button>

          <div class="collapse navbar-collapse" id="mainNav">
            <!-- Menu: Home, About Us, Services, Contact Us -->
            <ul class="navbar-nav mx-lg-auto">
              <li class="nav-item">
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About Us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ url('/#services') }}">Services</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact Us</a>
              </li>
            </ul>

            <!-- Right side: Call CTA -->
            <div class="header-actions d-flex align-items-center">
              <a href="tel:+18664206110" class="btn btn-cta">
                <i class="bi bi-telephone-fill me-2"></i>Call +1 (866) 420-6110
              </a>
            </div>
          </div>
        </div>
      </nav>
    </header>

    @yield('content')

    <!-- ========== FOOTER ========== -->
    <footer class="site-footer">
      <div class="container">
        <div class="row g-5">

          <div class="col-lg-5 col-md-6">
            <a href="{{ url('/') }}" class="footer-brand">
              <svg viewBox="0 0 60 60" aria-hidden="true">
                <circle cx="30" cy="30" r="30" fill="var(--primary)" />
                <g fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round">
                  <path d="M-4 20 Q15 8 30 20 T64 20" />
                  <path d="M-4 32 Q15 20 30 32 T64 32" />
                  <path d="M-4 44 Q15 32 30 44 T64 44" />
                </g>
              </svg>
              <span>Bundle TV</span>
            </a>
            <p class="footer-about">
              Bundle TV is an authorized retailer of satellite TV and internet service. Compare packages available at your address and order new service in one call.
            </p>
            <div class="d-flex flex-wrap gap-3 align-items-center mt-3">
              <a href="tel:+18664206110" class="btn btn-cta btn-sm">
                <i class="bi bi-telephone-fill me-1"></i> +1 (866) 420-6110
              </a>
              <a href="mailto:sales@bundletv.org" class="text-decoration-none text-white-50 small">
                <i class="bi bi-envelope-fill me-1"></i> sales@bundletv.org
              </a>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 col-6">
            <h6 class="footer-title">Services</h6>
            <ul class="footer-links list-unstyled">
              <li><a href="{{ url('/#services') }}">Satellite TV Packages</a></li>
              <li><a href="{{ url('/#services') }}">Sports &amp; Premium</a></li>
              <li><a href="{{ url('/#services') }}">Satellite Internet</a></li>
              <li><a href="{{ url('/#services') }}">TV + Internet Bundles</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-6 col-6">
            <h6 class="footer-title">Company</h6>
            <ul class="footer-links list-unstyled">
              <li><a href="{{ url('/') }}">Home</a></li>
              <li><a href="{{ url('/about') }}">About Us</a></li>
              <li><a href="{{ url('/#services') }}">Services</a></li>
              <li><a href="{{ url('/contact') }}">Contact Us</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 col-12">
            <h6 class="footer-title">Legal</h6>
            <ul class="footer-links list-unstyled">
              <li><a href="{{ url('/privacy-policy') }}">Privacy Policy</a></li>
              <li><a href="{{ url('/terms-and-condtions') }}">Terms &amp; Conditions</a></li>
              <li><span class="small text-white-50">Calls are recorded</span></li>
              <li><span class="small text-white-50">No assistance fee</span></li>
            </ul>
          </div>

        </div>

        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 small text-white-50">
          Bundle TV is an authorized retailer for various TV and internet providers. We may receive compensation when a customer orders through us, with no separate assistance fee. We are not a provider billing or technical-support department, and this is not the official website of any provider. Prices, packages and availability are set by each provider and vary by address. Calls are recorded. All trademarks remain the property of their respective owners.
        </div>

        <div class="footer-bottom">
          <span>&copy; {{ date('Y') }} Bundle TV <span class="company-highlight">(Business Accounting Corp).</span> All rights reserved.</span>
          <span>Order New TV &amp; Internet Service · <a href="tel:+18664206110" class="text-reset text-decoration-none">+1 (866) 420-6110</a></span>
        </div>
      </div>
    </footer>

    <!-- Floating Call Button -->
    <a href="tel:+18664206110" class="floating-call-btn" aria-label="Call +1 (866) 420-6110" title="Call +1 (866) 420-6110">
      <i class="bi bi-telephone-fill"></i>
    </a>

    <!-- 5-Second Call Popup -->
    <div class="modal fade" id="callPopupModal" tabindex="-1" aria-labelledby="callPopupTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content call-popup-card">
          <button type="button" class="btn-close call-popup-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <a href="tel:+18664206110" class="call-popup-link">
            <div class="call-popup-body text-center">
              <div class="call-popup-logo">
                <svg class="brand-mark" viewBox="0 0 60 60" aria-hidden="true">
                  <circle cx="30" cy="30" r="30" fill="var(--primary)" />
                  <g fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round">
                    <path d="M-4 20 Q15 8 30 20 T64 20" />
                    <path d="M-4 32 Q15 20 30 32 T64 32" />
                    <path d="M-4 44 Q15 32 30 44 T64 44" />
                  </g>
                </svg>
                <span class="brand-text">Bundle TV</span>
              </div>
              <h3 class="call-popup-title" id="callPopupTitle">Need TV or Internet Service?</h3>
              <p class="call-popup-text">
                Speak with a real person to compare satellite TV packages, internet plans, and bundles available at your address.
              </p>
              <span class="btn btn-cta call-popup-btn">
                <i class="bi bi-telephone-fill me-2"></i>Call +1 (866) 420-6110
              </span>
              <div class="call-popup-note">No charge to call · No assistance fee</div>
            </div>
          </a>
        </div>
      </div>
    </div>

    <!-- Scripts -->
    <script src="/frontend/assets/js/jquery-3.7.1.min.js"></script>
    <script src="/frontend/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/frontend/assets/js/main.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('callPopupModal');
        if (!modalEl || typeof bootstrap === 'undefined') return;
        var callModal = new bootstrap.Modal(modalEl);
        setTimeout(function () {
          callModal.show();
        }, 5000);
      });
    </script>
    @stack('scripts')
</body>
</html>

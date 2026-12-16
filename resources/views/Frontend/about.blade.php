@extends('layouts.frontend')
@section('title', 'About Us | Bundle TV - Satellite TV & Internet Retailer')
@section('meta_description', 'Learn about Bundle TV (bundletv.org), an authorized retailer helping households compare satellite TV packages, satellite internet plans, and bundles by phone.')
@section('meta_keywords', 'About Bundle TV, bundletv.org, authorized satellite TV retailer, satellite internet retailer, compare TV and internet packages')
@section('content')
  <main>

      <!-- ========== PAGE HERO ========== -->
      <section class="hero py-5">
        <span class="hero-glow hero-glow-1" aria-hidden="true"></span>
        <div class="container position-relative py-4">
          <div class="row align-items-center gy-4">
            <div class="col-lg-8">
              <span class="section-badge">About us</span>
              <h1 class="hero-title mt-2">About <span class="title-accent">Bundle TV</span></h1>
              <p class="hero-text mb-4">
                A retailer of satellite TV and internet service for homes across the United States. We help households compare packages available at their address and place orders for new service in one call.
              </p>
              <div class="hero-buttons">
                <a href="tel:+18664206110" class="btn btn-cta">
                  <i class="bi bi-telephone-fill me-2"></i>Call +1 (866) 420-6110
                </a>
                  <!-- <a href="{{ url('/#services') }}" class="btn btn-outline-cta">
                    View Packages <i class="bi bi-arrow-right"></i>
                  </a> -->
              </div>
            </div>
            <div class="col-lg-4">
              <div class="dash p-4">
                <h6 class="fw-bold mb-3">Quick Facts</h6>
                <ul class="list-unstyled small mb-0 d-grid gap-2">
                  <li><strong>Service:</strong> Satellite TV &amp; Internet</li>
                  <li><strong>Phone:</strong> <a href="tel:+18664206110">+1 (866) 420-6110</a></li>
                  <li><strong>Email:</strong> <a href="mailto:sales@bundletv.org">sales@bundletv.org</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ========== WHO WE ARE ========== -->
      <section class="about py-5">
        <div class="container py-3">
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="feature-card h-100">
                <span class="service-icon"><i class="bi bi-people-fill"></i></span>
                <h3>Who we are</h3>
                <p>
                  Bundle TV helps households compare satellite TV packages, satellite internet plans, and TV and internet bundles available at their address, and we place orders for new service with the provider they choose.
                </p>
                <p class="mb-0">
                  Comparing home services is harder than it should be. Packages, promotional pricing, and availability change from one address to the next, and headline prices rarely tell the full story. Our job is to lay out the options in plain terms so you can decide with the full picture.
                </p>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="feature-card h-100">
                <span class="service-icon"><i class="bi bi-cash-coin"></i></span>
                <h3>How we are paid</h3>
                <p>
                  There is no charge to call us and no separate assistance fee. We may receive compensation from a provider or its affiliate network when a customer orders through us.
                </p>
                <p class="mb-0">
                  That compensation does not change the price you pay the provider. Which providers and packages we can offer depends on your address—we tell you on the call which provider each option comes from.
                </p>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="feature-card h-100">
                <span class="service-icon"><i class="bi bi-check-circle-fill"></i></span>
                <h3>What we do</h3>
                <ul class="list-unstyled d-grid gap-2 mt-3 mb-0">
                  <li><i class="bi bi-check2 text-primary me-2"></i>Check which TV and internet services are available at your address</li>
                  <li><i class="bi bi-check2 text-primary me-2"></i>Compare packages, channel lineups, speeds, promotional and regular pricing, and contract terms</li>
                  <li><i class="bi bi-check2 text-primary me-2"></i>Explain equipment, installation, and anything else worth knowing before you order</li>
                  <li><i class="bi bi-check2 text-primary me-2"></i>Place your order for new service with the provider you choose</li>
                </ul>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="feature-card h-100">
                <span class="service-icon"><i class="bi bi-info-circle-fill"></i></span>
                <h3>What we don't do &amp; Call Recording</h3>
                <p>
                  We are not a provider billing or technical-support department, and this is not the official website of any provider. The provider you order from delivers the service, schedules and carries out installation, and manages your account and bills.
                </p>
                <p class="mb-0">
                  <strong>Calls are recorded:</strong> Calls to Bundle TV are recorded for quality and training purposes and to keep an accurate record of any order placed.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ========== FINAL CTA ========== -->
      <section class="final-cta">
        <span class="fc-glow fc-glow-1" aria-hidden="true"></span>
        <span class="fc-glow fc-glow-2" aria-hidden="true"></span>
        <div class="container text-center position-relative">
          <span class="section-badge fc-badge">Order Today</span>
          <h2 class="fc-title">Order New TV or Internet Service Today</h2>
          <p class="fc-text">Compare the packages available at your address and place your order in one call. No charge to call · No assistance fee.</p>
          <div class="fc-actions">
            <a href="tel:+18664206110" class="btn btn-cta fc-btn">
              <i class="bi bi-telephone-fill me-2"></i>Call +1 (866) 420-6110
            </a>
            <a href="{{ url('/contact') }}" class="fc-link">Contact Us <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </section>

    </main>
@endsection

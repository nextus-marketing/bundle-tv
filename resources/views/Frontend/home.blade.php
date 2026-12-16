@extends('layouts.frontend')
@section('title', 'Bundle TV | Satellite TV & Internet Packages for Your Home | Call +1 (866) 420-6110')
@section('meta_description', 'Compare satellite TV packages, satellite internet plans, and TV and internet bundles available at your address with Bundle TV (bundletv.org). Order new service in one call at +1 (866) 420-6110.')
@section('meta_keywords', 'Bundle TV, bundletv.org, satellite TV packages, satellite TV deals, satellite internet plans, TV and internet bundles, sports TV packages, premium channels, rural internet service, rural TV service, order satellite TV')
@section('content')
  <main>

      <!-- ========== HERO ========== -->
      <section class="hero" id="home">
        <span class="hero-glow hero-glow-1" aria-hidden="true"></span>
        <span class="hero-glow hero-glow-2" aria-hidden="true"></span>

        <div class="container position-relative">
          <div class="row align-items-center gy-5">

            <!-- Text -->
            <div class="col-lg-6">
              <a href="tel:+18664206110" class="hero-badge">
                <span class="badge-new">Bundle TV</span>
                New TV &amp; Internet Service · Call +1 (866) 420-6110
                <i class="bi bi-telephone-fill"></i>
              </a>

              <h1 class="hero-title">Satellite TV &amp; <span class="title-accent">Internet Packages</span> for Your Home</h1>
              <p class="hero-text">
                Compare satellite TV packages, satellite internet plans, and TV + internet bundles available at your address.
                Talk it through with a real person, then order new service in one call.
              </p>

              <div class="hero-buttons">
                <a href="tel:+18664206110" class="btn btn-cta">
                  <i class="bi bi-telephone-fill me-2"></i>Call +1 (866) 420-6110
                </a>

                <a href="#services" class="btn btn-outline-cta">
                  See Your Options <i class="bi bi-arrow-down"></i>
                </a>
              </div>

              <div class="hero-proof">
                <ul class="avatars list-unstyled mb-0">
                  <li style="--c:#2d3cf5"><i class="bi bi-tv-fill"></i></li>
                  <li style="--c:#f59e0b"><i class="bi bi-wifi"></i></li>
                  <li style="--c:#10b981"><i class="bi bi-box-seam-fill"></i></li>
                  <li style="--c:#ec4899"><i class="bi bi-telephone-fill"></i></li>
                </ul>
                <div>
                  <div class="stars">
                    <strong>Authorized Satellite TV &amp; Internet Retailer</strong>
                  </div>
                  <span class="proof-text">No charge to call · No separate assistance fee · Calls are recorded</span>
                </div>
              </div>
            </div>

            <!-- Package Overview Card -->
            <div class="col-lg-6">
              <div class="hero-visual">

                <div class="dash">
                  <div class="dash-bar">
                    <span></span><span></span><span></span>
                  </div>
                  <div class="dash-body">
                    <div class="dash-side">
                      <i class="bi bi-tv-fill active"></i>
                      <i class="bi bi-wifi"></i>
                      <i class="bi bi-trophy-fill"></i>
                      <i class="bi bi-box-seam-fill"></i>
                      <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div class="dash-main">
                      <div class="dash-head">
                        <h6>Packages Near You</h6>
                        <span class="dash-pill">TV · Internet · Bundles</span>
                      </div>

                      <div class="dash-stats">
                        <div><small>TV Packages</small><strong>Channels &amp; DVR</strong></div>
                        <div><small>Satellite Net</small><strong>Rural Ready</strong></div>
                        <div><small>Bundles</small><strong>One Install</strong></div>
                      </div>

                      <div class="p-3 rounded-3 bg-light border mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                          <span class="fw-semibold text-dark small">Order New Service by Phone</span>
                          <span class="badge bg-success-subtle text-success">No Assistance Fee</span>
                        </div>
                        <p class="small text-muted mb-3">
                          Check exact packages, promotional pricing, and earliest installation dates at your address.
                        </p>
                        <a href="tel:+18664206110" class="btn btn-cta btn-sm w-100">
                          <i class="bi bi-telephone-fill me-1"></i> Call +1 (866) 420-6110
                        </a>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Floating cards -->
                <div class="float-card float-growth">
                  <span class="float-icon green"><i class="bi bi-check2-circle"></i></span>
                  <div><small>Assistance Fee</small><strong>$0.00</strong></div>
                </div>
                <div class="float-card float-task">
                  <span class="float-icon blue"><i class="bi bi-telephone-inbound-fill"></i></span>
                  <div><small>Quick Setup</small><strong>One-Call Order</strong></div>
                </div>

              </div>
            </div>

          </div>
        </div>
      </section>

     

      <!-- ========== SERVICES / PACKAGES ========== -->
      <section class="services" id="services">
        <div class="container">

          <div class="section-head text-center">
            <span class="section-badge">What are you shopping for?</span>
            <h2 class="section-title">Find the <span class="title-accent">Right Package</span> for Your Home</h2>
            <p class="section-text">Choose what you're looking for. See what matters most when comparing satellite TV and internet options, then call Bundle TV to check availability at your address.</p>
          </div>

          <div class="row g-4">

            <div class="col-lg-4 col-md-6">
              <div class="service-card h-100 d-flex flex-column justify-content-between text-start">
                <div>
                  <span class="service-icon"><i class="bi bi-tv-fill"></i></span>
                  <h3>Satellite TV Packages</h3>
                  <p>From local-and-news lineups to large packages with hundreds of channels. Compare channel counts, promo vs. regular pricing, and DVR options.</p>
                </div>
                <a href="tel:+18664206110" class="btn btn-cta btn-sm mt-3 w-100">
                  <i class="bi bi-telephone-fill me-1"></i> Call +1 (866) 420-6110
                </a>
              </div>
            </div>

            <div class="col-lg-4 col-md-6">
              <div class="service-card h-100 d-flex flex-column justify-content-between text-start">
                <div>
                  <span class="service-icon"><i class="bi bi-trophy-fill"></i></span>
                  <h3>Sports &amp; Premium Channels</h3>
                  <p>Check whether regional sports networks, seasonal league packages, and premium movie channels are available at your address before you order.</p>
                </div>
                <a href="tel:+18664206110" class="btn btn-cta btn-sm mt-3 w-100">
                  <i class="bi bi-telephone-fill me-1"></i> Call +1 (866) 420-6110
                </a>
              </div>
            </div>

            <div class="col-lg-4 col-md-6">
              <div class="service-card h-100 d-flex flex-column justify-content-between text-start">
                <div>
                  <span class="service-icon"><i class="bi bi-router-fill"></i></span>
                  <h3>Satellite Internet Plans</h3>
                  <p>Reaches homes where cable and fiber don't. Compare download speeds, priority data allowances, equipment costs, and contract terms.</p>
                </div>
                <a href="tel:+18664206110" class="btn btn-cta btn-sm mt-3 w-100">
                  <i class="bi bi-telephone-fill me-1"></i> Call +1 (866) 420-6110
                </a>
              </div>
            </div>

            <div class="col-lg-4 col-md-6">
              <div class="service-card h-100 d-flex flex-column justify-content-between text-start">
                <div>
                  <span class="service-icon"><i class="bi bi-box-seam-fill"></i></span>
                  <h3>TV + Internet Bundles</h3>
                  <p>Keep things simple with one order and one installation appointment. Compare combined monthly pricing against ordering services separately.</p>
                </div>
                <a href="tel:+18664206110" class="btn btn-cta btn-sm mt-3 w-100">
                  <i class="bi bi-telephone-fill me-1"></i> Call +1 (866) 420-6110
                </a>
              </div>
            </div>

            <div class="col-lg-4 col-md-6">
              <div class="service-card h-100 d-flex flex-column justify-content-between text-start">
                <div>
                  <span class="service-icon"><i class="bi bi-house-door-fill"></i></span>
                  <h3>New Home or First-Time Service</h3>
                  <p>Moving to a new address? Availability and pricing are tied to your location. We check what's available and schedule install for move-in.</p>
                </div>
                <a href="tel:+18664206110" class="btn btn-cta btn-sm mt-3 w-100">
                  <i class="bi bi-telephone-fill me-1"></i> Call +1 (866) 420-6110
                </a>
              </div>
            </div>

            <div class="col-lg-4 col-md-6">
              <div class="service-card h-100 d-flex flex-column justify-content-between text-start">
                <div>
                  <span class="service-icon"><i class="bi bi-arrow-repeat"></i></span>
                  <h3>Switching or Rural Address</h3>
                  <p>Compare satellite TV &amp; internet against what you pay today, or confirm line-of-sight and dish placement for rural and hard-to-reach homes.</p>
                </div>
                <a href="tel:+18664206110" class="btn btn-cta btn-sm mt-3 w-100">
                  <i class="bi bi-telephone-fill me-1"></i> Call +1 (866) 420-6110
                </a>
              </div>
            </div>

          </div>
        </div>
      </section>

      <!-- ========== BEFORE YOU CALL / ABOUT SUMMARY ========== -->
      <section class="about" id="about">
        <div class="container">
          <div class="row align-items-center gy-5 gx-xl-5">

            <!-- Visual -->
            <div class="col-lg-6">
              <div class="about-visual">
                <div class="about-panel">
                  <div class="panel-head">
                    <h6>Before You Call Checklist</h6>
                    <span class="dash-pill">4 Quick Items</span>
                  </div>
                  <ul class="task-list list-unstyled mb-0">
                    <li>
                      <span class="t-avatar" style="--c:#2d3cf5">01</span>
                      <div class="t-info"><strong>Your service address</strong><span class="t-bar"><i style="--w:100%"></i></span></div>
                      <em>Required</em>
                    </li>
                    <li>
                      <span class="t-avatar" style="--c:#f59e0b">02</span>
                      <div class="t-info"><strong>Channels, sports &amp; speeds</strong><span class="t-bar"><i style="--w:85%"></i></span></div>
                      <em>Helpful</em>
                    </li>
                    <li>
                      <span class="t-avatar" style="--c:#10b981">03</span>
                      <div class="t-info"><strong>Number of TVs &amp; install dates</strong><span class="t-bar"><i style="--w:75%"></i></span></div>
                      <em>Helpful</em>
                    </li>
                    <li>
                      <span class="t-avatar" style="--c:#ec4899">04</span>
                      <div class="t-info"><strong>Current bill (if switching)</strong><span class="t-bar"><i style="--w:60%"></i></span></div>
                      <em>Optional</em>
                    </li>
                  </ul>
                </div>

                <div class="float-card about-score">
                  <svg class="ring" viewBox="0 0 80 80" aria-hidden="true">
                    <circle cx="40" cy="40" r="34" fill="none" stroke="#e6e8fb" stroke-width="8" />
                    <circle cx="40" cy="40" r="34" fill="none" stroke="var(--primary)" stroke-width="8" stroke-linecap="round" stroke-dasharray="213.6" stroke-dashoffset="4.3" transform="rotate(-90 40 40)" />
                  </svg>
                  <!-- <div><strong>$0 Fee</strong><small>No assistance charge</small></div> -->
                </div>

                <div class="about-since" aria-hidden="true">
                  <strong>1</strong>
                  <span>simple call<br>to compare</span>
                </div>
              </div>
            </div>

            <!-- Content -->
            <div class="col-lg-6">
              <span class="section-badge">Before you call</span>
              <h2 class="section-title">Four Things That Make <span class="title-accent">Ordering Quicker</span></h2>
              <p class="section-text about-lead">
                None of these are required, but having them ready helps us check which TV and internet packages are available at your exact address and compare promotional vs. regular pricing in plain terms.
              </p>

              <ul class="about-list list-unstyled">
                <li>
                  <span class="about-icon"><i class="bi bi-tag-fill"></i></span>
                  <div>
                    <h4>Know the price after the promotion</h4>
                    <p>We walk through both introductory offers and regular monthly pricing so there are no surprises.</p>
                  </div>
                </li>
                <li>
                  <span class="about-icon"><i class="bi bi-sliders"></i></span>
                  <div>
                    <h4>Choose the right package size</h4>
                    <p>Match your lineup and internet speed to what your household actually uses without overpaying.</p>
                  </div>
                </li>
                <li>
                  <span class="about-icon"><i class="bi bi-headset"></i></span>
                  <div>
                    <h4>Talk with a real person</h4>
                    <p>Speak directly with an agent who compares options at your address, with no charge to call.</p>
                  </div>
                </li>
              </ul>

              <div class="about-actions">
                <a href="tel:+18664206110" class="btn btn-cta">
                  <i class="bi bi-telephone-fill me-2"></i>Call +1 (866) 420-6110
                </a>
                <a href="{{ url('/about') }}" class="about-call">
                  <span class="play-icon"><i class="bi bi-info-circle-fill"></i></span>
                  <span><small>Learn more</small><strong>About Bundle TV</strong></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ========== HOW IT WORKS ========== -->
      <section class="process" id="how-it-works">
        <div class="container position-relative">

          <div class="section-head text-center">
            <span class="section-badge">How it works</span>
            <h2 class="section-title">Order New Service in <span class="title-accent">One Call</span></h2>
            <p class="section-text">Answered by a real person with no charge to call and no separate assistance fee.</p>
          </div>

          <div class="row g-4 gy-5 steps">

            <div class="col-lg-4 col-md-6">
              <div class="step">
                <span class="step-no">1</span>
                <div class="step-card">
                  <div class="step-visual" aria-hidden="true">
                    <span class="mock-line"></span>
                    <span class="mock-line short"></span>
                    <span class="mock-btn">Call +1 (866) 420-6110</span>
                  </div>
                  <h3>Tell us what you need</h3>
                  <p>Share your service address, what channels you watch, and how you use the internet. No technical knowledge needed.</p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6">
              <div class="step">
                <span class="step-no">2</span>
                <div class="step-card">
                  <div class="step-visual step-apps" aria-hidden="true">
                    <span><i class="bi bi-tv-fill"></i></span>
                    <span class="link"></span>
                    <span class="main"><i class="bi bi-box-seam-fill"></i></span>
                    <span class="link"></span>
                    <span><i class="bi bi-wifi"></i></span>
                  </div>
                  <h3>Compare your options</h3>
                  <p>We go through the packages available at your address, with promotional and regular prices and contract terms, so you can choose.</p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-12">
              <div class="step">
                <span class="step-no">3</span>
                <div class="step-card">
                  <div class="step-visual step-growth" aria-hidden="true">
                    <span class="growth-chip"><i class="bi bi-calendar-check-fill"></i>Install Scheduled</span>
                  </div>
                  <h3>Place your order</h3>
                  <p>We place the order with the provider you choose, and the provider schedules and carries out the installation.</p>
                </div>
              </div>
            </div>

          </div>

          <div class="process-cta text-center">
            <a href="tel:+18664206110" class="btn btn-cta btn-cta-light mt-3">
              <i class="bi bi-telephone-fill me-2"></i>Call +1 (866) 420-6110
            </a>
            <span>No charge to call · No assistance fee · Calls are recorded</span>
          </div>
        </div>
      </section>

      <!-- ========== FAQ ========== -->
      <section class="faq" id="faq">
        <div class="container">

          <div class="section-head text-center">
            <span class="section-badge">Questions</span>
            <h2 class="section-title">Frequently Asked <span class="title-accent">Questions</span></h2>
            <p class="section-text">Clear answers about how Bundle TV works, pricing, installation, and provider relationships.</p>
          </div>

          <div class="row g-4">

            <!-- Column 1 -->
            <div class="col-lg-6">

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                  <span class="faq-no">01</span>
                  <span class="faq-q-text">Who is Bundle TV?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq1">
                  <div class="faq-a">Bundle TV (bundletv.org) is an authorized retailer of home TV and internet service. We help households compare packages available at their address and place orders for new service in one call.</div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                  <span class="faq-no">02</span>
                  <span class="faq-q-text">How are you paid? Is there a fee?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq2">
                  <div class="faq-a">There is no charge to call and no separate assistance fee. We may receive compensation from a provider or its affiliate network when a customer orders through us, which does not change the price you pay the provider.</div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                  <span class="faq-no">03</span>
                  <span class="faq-q-text">Are you part of my TV or internet provider?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq3">
                  <div class="faq-a">No. We are not a provider billing or technical-support department, and this is not the official website of any provider. The provider you choose delivers the service, installs it, and handles your account and bills.</div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                  <span class="faq-no">04</span>
                  <span class="faq-q-text">Are calls recorded?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq4">
                  <div class="faq-a">Yes. Calls are recorded for quality and training purposes and to keep an accurate record of any order you place.</div>
                </div>
              </div>

            </div>

            <!-- Column 2 -->
            <div class="col-lg-6">

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                  <span class="faq-no">05</span>
                  <span class="faq-q-text">What do I need ready when I call?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq5">
                  <div class="faq-a">Your service address, the channels or internet speeds you're interested in, how many TVs you want connected, and roughly when you'd like installation. If you're switching, your current monthly price helps us compare.</div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                  <span class="faq-no">06</span>
                  <span class="faq-q-text">Can I get satellite TV and internet in a rural area?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq6">
                  <div class="faq-a">Usually, yes. Satellite services can reach most addresses with a clear view of the southern sky, which is why they're a common choice where cable and fiber haven't reached. We confirm what is available at your exact address.</div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                  <span class="faq-no">07</span>
                  <span class="faq-q-text">Is there a contract? Who installs the service?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq7">
                  <div class="faq-a">Contract terms depend on the provider and package—some offers include a price-lock or contract period, others are month to month. Installation is scheduled and carried out by the provider you order from, or its installation partner.</div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-q collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                  <span class="faq-no">08</span>
                  <span class="faq-q-text">How do I order or ask questions?</span>
                  <span class="faq-icon"><i class="bi bi-plus"></i></span>
                </button>
                <div class="collapse" id="faq8">
                  <div class="faq-a">Call us directly at <a href="tel:+18664206110">+1 (866) 420-6110</a> to check availability at your address and place your order.</div>
                </div>
              </div>

            </div>
          </div>

          <p class="faq-footnote text-center">Ready to compare packages? <a href="tel:+18664206110">Call +1 (866) 420-6110</a> or visit our <a href="{{ url('/contact') }}">Contact page</a>.</p>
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

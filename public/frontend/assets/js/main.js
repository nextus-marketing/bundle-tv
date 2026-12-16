(function ($) {
  'use strict';

  var $header = $('#siteHeader');
  var $searchPanel = $('#searchPanel');
  var $searchToggle = $('#searchToggle');

  /* Sticky header: add a shadow + compact height once the top bar has scrolled away */
  function handleSticky() {
    $header.toggleClass('is-stuck', $header.offset().top <= $(window).scrollTop());
  }
  $(window).on('scroll resize', handleSticky);
  handleSticky();

  /* Animated counters (About stats) — run once, when scrolled into view */
  var $counters = $('.counter');
  if ($counters.length) {
    var countersDone = false;
    function animateCounters() {
      if (countersDone) { return; }
      var top = $counters.first().closest('.about-stats').offset().top;
      if (top > $(window).scrollTop() + $(window).height() - 80) { return; }
      countersDone = true;
      $counters.each(function () {
        var $el = $(this);
        var target = parseFloat($el.data('target'));
        var decimals = $el.data('decimals') || 0;
        $({ n: 0 }).animate({ n: target }, {
          duration: 1400,
          easing: 'swing',
          step: function (now) { $el.text(now.toFixed(decimals)); },
          complete: function () { $el.text(target.toFixed(decimals)); }
        });
      });
    }
    $(window).on('scroll resize', animateCounters);
    animateCounters();
  }

  /* Glow follows the cursor on each service card (visual effect only — modal content is static HTML) */
  $('.service-card').on('mousemove', function (e) {
    var rect = this.getBoundingClientRect();
    this.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
    this.style.setProperty('--my', (e.clientY - rect.top) + 'px');
  });

  /* Pricing: monthly / yearly toggle */
  var $priceSwitch = $('#priceSwitch');
  var $priceSection = $('.pricing');
  var $priceValues = $('.price-value');

  $priceSwitch.on('click', function () {
    var yearly = $(this).attr('aria-checked') !== 'true';
    $(this).attr('aria-checked', yearly);
    $priceSection.toggleClass('is-yearly', yearly);
    $('.pt-label').removeClass('is-active');
    $('.pt-label[data-period="' + (yearly ? 'yearly' : 'monthly') + '"]').addClass('is-active');
    $priceValues.each(function () {
      var $el = $(this);
      $el.text($el.data(yearly ? 'yearly' : 'monthly'));
    });
  });

  /* Search panel toggle */
  $searchToggle.on('click', function (e) {
    e.stopPropagation();
    var isOpen = $searchPanel.toggleClass('open').hasClass('open');
    $(this).find('i').toggleClass('bi-search', !isOpen).toggleClass('bi-x-lg', isOpen);
    if (isOpen) { $searchPanel.find('input').trigger('focus'); }
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('#searchPanel').length) { closeSearch(); }
  });
  $(document).on('keyup', function (e) { if (e.key === 'Escape') { closeSearch(); } });

  function closeSearch() {
    $searchPanel.removeClass('open');
    $searchToggle.find('i').removeClass('bi-x-lg').addClass('bi-search');
  }

  /* ---- Scroll-reveal animations ---- */
  var revealSelector = [
    '.hero-badge', '.hero-title', '.hero-text', '.hero-buttons', '.hero-proof', '.hero-visual',
    '.section-head', '.feature-card', '.step', '.service-card', '.team-card',
    '.price-toggle', '.price-card', '.blog-card', '.faq-item', '.t-card', '.orbit-icon',
    '.integrations-stats > div', '.contact-list li', '.contact-map', '.contact-form',
    '.app-points li', '.app-badges', '.app-rating', '.about-visual', '.about-list li',
    '.about-lead', '.about-actions', '.about-stats', '.newsletter-box',
    '.fc-title', '.fc-text', '.fc-actions', '.project-tabs', '.project-panels', '.phone-wrap',
    '.trusted-title', '.trusted-logos li'
  ].join(', ');

  var $reveal = $(revealSelector).addClass('will-reveal');
  $('.hero-visual, .phone-wrap').addClass('reveal-right');
  $('.about-visual').addClass('reveal-left');

  /* Stagger elements that share a parent */
  var groups = new Map();
  $reveal.each(function () {
    var parent = this.parentNode;
    if (!groups.has(parent)) { groups.set(parent, []); }
    groups.get(parent).push(this);
  });
  groups.forEach(function (els) {
    els.forEach(function (el, i) {
      el.style.transitionDelay = Math.min(i * 70, 350) + 'ms';
    });
  });

  if ('IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
    $reveal.each(function () { revealObserver.observe(this); });
  } else {
    $reveal.addClass('is-visible');
  }

  /* Footer copyright year */
  $('#footerYear').text(new Date().getFullYear());

  /* Watch Demo popup via Magnific Popup: play on open, pause + rewind on close */
  var demoVideo = document.getElementById('demoVideoPlayer');
  $('.js-video-popup').on('click', function (e) {
    e.preventDefault();
    $.magnificPopup.open({
      items: { src: $(this).data('src'), type: 'inline' },
      mainClass: 'mfp-fade video-popup',
      removalDelay: 300,
      closeOnBgClick: true,
      callbacks: {
        open: function () { if (demoVideo) { demoVideo.play(); } },
        close: function () { if (demoVideo) { demoVideo.pause(); demoVideo.currentTime = 0; } }
      }
    });
  });

  /* Contact form: front-end only — replace with a real endpoint before going live */
  $('#contactForm').on('submit', function (e) {
    e.preventDefault();
    var $note = $('#contactFormNote');
    $note.text('Thanks! We will get back to you shortly.');
    this.reset();
    setTimeout(function () { $note.text(''); }, 5000);
  });

  /* Newsletter form: front-end only — replace with a real endpoint before going live */
  $('#newsletterForm').on('submit', function (e) {
    e.preventDefault();
    var $input = $(this).find('input');
    $input.val('').attr('placeholder', 'Subscribed! Thank you.');
    setTimeout(function () { $input.attr('placeholder', 'you@company.com'); }, 4000);
  });

  /* ---- Chatbot widget: toggle + simple canned-reply demo ---- */
  var $chatbot = $('#chatbotWidget');
  var $chatMessages = $('#chatbotMessages');

  function toggleChat(open) {
    $chatbot.toggleClass('is-open', open);
    if (open) { $('#chatbotInput').trigger('focus'); }
  }
  $('#chatbotToggle').on('click', function () { toggleChat(!$chatbot.hasClass('is-open')); });
  $('#chatbotClose').on('click', function () { toggleChat(false); });

  function scrollChatToBottom() {
    $chatMessages.stop().animate({ scrollTop: $chatMessages[0].scrollHeight }, 300);
  }

  function addMessage(text, who) {
    var $avatar = who === 'user'
      ? ''
      : '<span class="chatbot-msg-avatar"><i class="bi bi-robot"></i></span>';
    var $msg = $(
      '<div class="chatbot-msg ' + who + '">' + $avatar +
      '<div class="chatbot-bubble"></div></div>'
    );
    $msg.find('.chatbot-bubble').text(text);
    $chatMessages.append($msg);
    scrollChatToBottom();
  }

  function botReplyFor(message) {
    var m = message.toLowerCase();
    if (m.indexOf('price') > -1 || m.indexOf('pricing') > -1 || m.indexOf('cost') > -1) {
      return 'Our plans start at $19/month, with a 14-day free trial and no credit card required. You can see the full breakdown in the Pricing section above.';
    }
    if (m.indexOf('demo') > -1 || m.indexOf('trial') > -1) {
      return 'You can start a free 14-day trial any time from the "Start Free Trial" button, or watch a quick demo video from the Home page.';
    }
    if (m.indexOf('contact') > -1 || m.indexOf('support') > -1 || m.indexOf('help') > -1) {
      return 'You can reach our team through the Contact form, or email info@example.com — we usually reply within a few minutes.';
    }
    if (m.indexOf('integrat') > -1) {
      return 'Nexivo connects with 120+ tools including Slack, Google, GitHub, and Stripe. Check the Integrations section for the full list.';
    }
    return 'Thanks for reaching out! One of our team members will follow up shortly. In the meantime, feel free to explore Features, Pricing, or FAQ above.';
  }

  $('#chatbotForm').on('submit', function (e) {
    e.preventDefault();
    var $input = $('#chatbotInput');
    var text = $input.val().trim();
    if (!text) { return; }
    addMessage(text, 'user');
    $input.val('');

    var $typing = $('<div class="chatbot-msg bot typing"><span class="chatbot-msg-avatar"><i class="bi bi-robot"></i></span><div class="chatbot-bubble"><span></span><span></span><span></span></div></div>');
    $chatMessages.append($typing);
    scrollChatToBottom();

    setTimeout(function () {
      $typing.remove();
      addMessage(botReplyFor(text), 'bot');
    }, 1100);
  });

  /* ---- Home Three: live AI prompt-box demo (only runs where the markup exists) ---- */
  var $aiPromptBox = $('#aiPromptBox');
  if ($aiPromptBox.length) {
    var $aiInput = $('#aiPromptInput');
    var $aiResponse = $('#aiLiveResponse');
    var $aiPlaceholder = $('#aiLivePlaceholder');

    var aiResponses = {
      leads: {
        title: 'Here\u2019s a 3-step workflow:',
        steps: ['Detect new lead in CRM', 'Wait 24 hours, skip if replied', 'Send a personalized follow-up']
      },
      report: {
        title: 'This week at a glance:',
        steps: ['Revenue up 12% vs last week', 'FlowMart and Vertex were your top accounts', 'Follow-up rate improved to 92%']
      },
      onboarding: {
        title: 'Client onboarding checklist:',
        steps: ['Send welcome email + kickoff invite', 'Share workspace access and quick-start guide', 'Schedule a 15-minute setup call']
      },
      _default: {
        title: 'Here\u2019s a draft to get you started:',
        steps: ['Broken down into clear, reviewable steps', 'Ready to edit before it goes live', 'Runs automatically once you approve it']
      }
    };

    function showAiThinking() {
      $aiResponse.html(
        '<div class="ai-live-thinking">' +
          '<span class="ai-msg-avatar ai"><i class="bi bi-stars"></i></span>' +
          '<div class="ai-live-thinking-bubble"><span></span><span></span><span></span></div>' +
        '</div>'
      );
    }

    function showAiResult(key) {
      var data = aiResponses[key] || aiResponses._default;
      var stepsHtml = data.steps.map(function (s) {
        return '<li><i class="bi bi-check-circle-fill"></i>' + s + '</li>';
      }).join('');
      $aiResponse.html(
        '<div class="ai-live-result">' +
          '<span class="ai-msg-avatar ai"><i class="bi bi-stars"></i></span>' +
          '<div class="ai-live-card">' +
            '<strong>' + data.title + '</strong>' +
            '<ul>' + stepsHtml + '</ul>' +
            '<button type="button" class="ai-use-btn">Use this <i class="bi bi-arrow-right"></i></button>' +
          '</div>' +
        '</div>'
      );
    }

    function runAiDemo(key) {
      showAiThinking();
      setTimeout(function () { showAiResult(key); }, 1000);
    }

    $('.ai-chip').on('click', function () {
      $('.ai-chip').removeClass('is-active');
      $(this).addClass('is-active');
      var key = $(this).data('prompt');
      $aiInput.val($(this).text());
      runAiDemo(key);
    });

    function submitAiPrompt() {
      var text = $aiInput.val().trim();
      if (!text) { return; }
      $('.ai-chip').removeClass('is-active');
      runAiDemo('_default');
    }
    $('#aiPromptSend').on('click', submitAiPrompt);
    $aiInput.on('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); submitAiPrompt(); } });
  }

})(jQuery);

document.addEventListener('DOMContentLoaded', function () {
  // 0. Hero background video, with a still image when video should not play.
  var heroVideo = document.querySelector('[data-hero-video]');
  if (heroVideo) {
    var heroSource = heroVideo.querySelector('source');
    var motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    var connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    var saveData = !!(connection && connection.saveData);
    var slowNetwork = !!(connection && /2g/.test(connection.effectiveType || ''));
    var canPlay = !!(heroVideo.canPlayType && heroVideo.canPlayType('video/mp4'));
    var heroSrc = heroSource ? heroSource.getAttribute('data-src') : '';

    function removeHeroVideo() {
      if (heroVideo && heroVideo.parentNode) {
        heroVideo.parentNode.removeChild(heroVideo);
      }
      heroVideo = null;
    }

    function playHeroVideo() {
      if (!heroVideo) {
        return;
      }
      var attempt = heroVideo.play();
      if (attempt && typeof attempt.then === 'function') {
        attempt.then(function () {
          heroVideo.classList.add('is-playing');
        }).catch(removeHeroVideo);
      }
    }

    if (!heroSrc || !canPlay || motionQuery.matches || saveData || slowNetwork) {
      removeHeroVideo();
    } else {
      heroSource.src = heroSrc;
      heroVideo.preload = 'metadata';
      heroVideo.addEventListener('error', removeHeroVideo);
      heroVideo.addEventListener('loadeddata', playHeroVideo);
      heroVideo.load();

      if ('IntersectionObserver' in window) {
        var heroObserver = new IntersectionObserver(
          function (entries) {
            entries.forEach(function (entry) {
              if (!heroVideo) {
                return;
              }
              if (entry.isIntersecting) {
                playHeroVideo();
              } else {
                heroVideo.pause();
              }
            });
          },
          { threshold: 0.2 }
        );
        heroObserver.observe(heroVideo);
      }
    }
  }

  // 1. Scroll Reveal Observer
  var revealElements = document.querySelectorAll('.reveal-on-scroll');

  function revealElement(el) {
    el.classList.add('is-visible');
  }

  revealElements.forEach(function (el) {
    var index = 0;
    var sibling = el.previousElementSibling;
    while (sibling) {
      if (sibling.classList && sibling.classList.contains('reveal-on-scroll')) {
        index += 1;
      }
      sibling = sibling.previousElementSibling;
    }
    if (index > 0) {
      el.style.transitionDelay = Math.min(index, 4) * 0.12 + 's';
    }
  });

  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(
      function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            revealElement(entry.target);
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.05, rootMargin: '0px 0px -6% 0px' }
    );
    revealElements.forEach(function (el) {
      observer.observe(el);
    });
  }

  function revealInView() {
    revealElements.forEach(function (el) {
      if (el.classList.contains('is-visible')) {
        return;
      }
      var rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight * 0.92 && rect.bottom > 40) {
        revealElement(el);
      }
    });
  }

  window.addEventListener('scroll', revealInView, { passive: true });
  window.addEventListener('resize', revealInView);
  requestAnimationFrame(function () {
    requestAnimationFrame(revealInView);
  });

  // 2. Active menu tab for the section in view
  var sectionIds = ['home', 'the-chronicles', 'the-realm', 'dramatis-personae', 'the-storyteller', 'dispatch'];
  var navLinks = document.querySelectorAll('a.ev-nav-link');

  function setActiveNav() {
    var marker = window.scrollY + 110;
    var current = sectionIds[0];
    sectionIds.forEach(function (id) {
      var section = document.getElementById(id);
      if (!section) {
        return;
      }
      var top = section.getBoundingClientRect().top + window.scrollY;
      if (top <= marker) {
        current = id;
      }
    });
    navLinks.forEach(function (link) {
      var hash = (link.hash || '').replace('#', '');
      var active = hash === current;
      link.classList.toggle('is-active', active);
      if (active) {
        link.setAttribute('aria-current', 'true');
      } else {
        link.removeAttribute('aria-current');
      }
    });
  }

  window.addEventListener('scroll', setActiveNav, { passive: true });
  window.addEventListener('resize', setActiveNav);
  window.addEventListener('hashchange', setActiveNav);
  setActiveNav();

  // 3. Light / Dark Theme Toggle
  var themeToggle = document.getElementById('ev-theme-toggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      var htmlEl = document.documentElement;
      if (htmlEl.classList.contains('dark')) {
        htmlEl.classList.remove('dark');
        try { localStorage.setItem('eleanor-vance-theme', 'light'); } catch (e) {}
      } else {
        htmlEl.classList.add('dark');
        try { localStorage.setItem('eleanor-vance-theme', 'dark'); } catch (e) {}
      }
    });
  }

  // 4. Mobile Menu Toggle
  var mobileBtn = document.getElementById('ev-mobile-menu-toggle');
  var mobileMenu = document.getElementById('ev-mobile-menu');
  if (mobileBtn && mobileMenu) {
    var menuIcon = mobileBtn.querySelector('.material-symbols-outlined');

    function setMenuOpen(isOpen) {
      mobileMenu.classList.toggle('hidden', !isOpen);
      mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (menuIcon) {
        menuIcon.textContent = isOpen ? 'close' : 'menu';
      }
    }

    mobileBtn.setAttribute('aria-expanded', 'false');
    mobileBtn.setAttribute('aria-controls', 'ev-mobile-menu');
    mobileBtn.addEventListener('click', function () {
      setMenuOpen(mobileMenu.classList.contains('hidden'));
    });
    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setMenuOpen(false);
      });
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !document.body.classList.contains('ev-modal-open')) {
        setMenuOpen(false);
      }
    });
  }

  // 5. Book excerpt dialog and narrated-sample buttons
  var modal = document.getElementById('ev-book-modal');
  var modalClose = document.getElementById('ev-modal-close');
  var modalTitle = document.getElementById('ev-modal-book-title');
  var modalChapter = document.getElementById('ev-modal-chapter');
  var modalExcerpt = document.getElementById('ev-modal-excerpt');
  var lastFocus = null;
  var audioCtx = null;
  var stopSample = null;

  function endSample() {
    if (stopSample) {
      stopSample();
      stopSample = null;
    }
    document.querySelectorAll('.ev-audio-btn').forEach(function (btn) {
      var icon = btn.querySelector('.material-symbols-outlined');
      if (icon) {
        icon.textContent = 'play_arrow';
      }
      btn.classList.remove('is-playing');
    });
  }

  function openModal(title, chapter, excerpt) {
    if (!modal) {
      return;
    }
    lastFocus = document.activeElement;
    if (modalTitle) modalTitle.textContent = title || '';
    if (modalChapter) modalChapter.textContent = chapter || '';
    if (modalExcerpt) modalExcerpt.textContent = excerpt || '';
    modal.classList.remove('hidden');
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('ev-modal-open');
    if (modalClose) {
      modalClose.focus();
    }
  }

  function closeModal() {
    if (!modal) {
      return;
    }
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('ev-modal-open');
    endSample();
    if (lastFocus && typeof lastFocus.focus === 'function') {
      lastFocus.focus();
    }
  }

  function playChord(hz, btn) {
    endSample();
    var AudioContext = window.AudioContext || window.webkitAudioContext;
    var frequency = parseFloat(hz);
    if (!AudioContext || !frequency) {
      return;
    }
    if (!audioCtx) {
      audioCtx = new AudioContext();
    }
    if (audioCtx.state === 'suspended') {
      audioCtx.resume();
    }
    var now = audioCtx.currentTime;
    var master = audioCtx.createGain();
    master.gain.setValueAtTime(0.0001, now);
    master.gain.exponentialRampToValueAtTime(0.07, now + 0.04);
    master.gain.exponentialRampToValueAtTime(0.0001, now + 1.5);
    master.connect(audioCtx.destination);
    [1, 1.25, 1.5].forEach(function (multiple) {
      var osc = audioCtx.createOscillator();
      osc.type = 'sine';
      osc.frequency.value = frequency * multiple;
      osc.connect(master);
      osc.start(now);
      osc.stop(now + 1.6);
    });
    var icon = btn.querySelector('.material-symbols-outlined');
    if (icon) {
      icon.textContent = 'pause';
    }
    btn.classList.add('is-playing');
    var timer = window.setTimeout(endSample, 1600);
    stopSample = function () {
      window.clearTimeout(timer);
      try {
        master.disconnect();
      } catch (e) {}
    };
  }

  document.querySelectorAll('.ev-open-book-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      endSample();
      openModal(btn.dataset.title, btn.dataset.chapter, btn.dataset.excerpt);
    });
  });

  document.querySelectorAll('.ev-audio-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (btn.classList.contains('is-playing')) {
        endSample();
        return;
      }
      var article = btn.closest('article');
      var heading = article ? article.querySelector('h3') : null;
      openModal(
        heading ? heading.textContent : '',
        'Narrated sample',
        btn.dataset.transcript || ''
      );
      playChord(btn.dataset.chord, btn);
    });
  });

  if (modalClose && modal) {
    modalClose.addEventListener('click', closeModal);
  }

  if (modal) {
    modal.addEventListener('click', function (event) {
      if (event.target === modal) {
        closeModal();
      }
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });
  }

  // 6. Forest Dispatch AJAX Subscription
  var dispatchForm = document.getElementById('ev-dispatch-form');
  var dispatchStatus = document.getElementById('ev-dispatch-status');
  if (dispatchForm && typeof evThemeData !== 'undefined') {
    dispatchForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var emailInput = dispatchForm.querySelector('input[name="email"]');
      var formData = new FormData();
      formData.append('action', 'ev_dispatch_subscribe');
      formData.append('nonce', evThemeData.dispatchNonce);
      formData.append('email', emailInput ? emailInput.value : '');

      fetch(evThemeData.ajaxUrl, {
        method: 'POST',
        body: formData,
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (data) {
          if (dispatchStatus) {
            dispatchStatus.textContent =
              (data && data.data && data.data.message) || 'Subscribed.';
          }
          if (data && data.success && emailInput) {
            emailInput.value = '';
          }
        })
        .catch(function () {
          if (dispatchStatus) {
            dispatchStatus.textContent = 'Unable to subscribe right now. Please try again.';
          }
        });
    });
  }
});

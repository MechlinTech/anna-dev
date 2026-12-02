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
  var sectionIds = ['home', 'the-chronicles', 'the-realm', 'dramatis-personae', 'dispatch'];
  var navLinks = document.querySelectorAll('a.ev-nav-link');

  function setActiveNav() {
    if (document.body.classList.contains('ev-page-about')) {
      navLinks.forEach(function (link) {
        var onAbout = link.getAttribute('data-nav') === 'about';
        link.classList.toggle('is-active', onAbout);
        if (onAbout) {
          link.setAttribute('aria-current', 'page');
        } else {
          link.removeAttribute('aria-current');
        }
      });
      return;
    }

    var marker = window.scrollY + Math.max(140, Math.round(window.innerHeight * 0.32));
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
      if (link.getAttribute('data-nav') === 'about') {
        link.classList.remove('is-active');
        link.removeAttribute('aria-current');
        return;
      }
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

  navLinks.forEach(function (link) {
    link.addEventListener('click', function () {
      var hash = (link.hash || '').replace('#', '');
      if (sectionIds.indexOf(hash) === -1) {
        return;
      }
      navLinks.forEach(function (item) {
        if (item.getAttribute('data-nav') === 'about') {
          return;
        }
        var itemHash = (item.hash || '').replace('#', '');
        var active = itemHash === hash;
        item.classList.toggle('is-active', active);
        if (active) {
          item.setAttribute('aria-current', 'true');
        } else {
          item.removeAttribute('aria-current');
        }
      });
    });
  });

  window.addEventListener('scroll', setActiveNav, { passive: true });
  window.addEventListener('resize', setActiveNav);
  window.addEventListener('hashchange', setActiveNav);
  window.addEventListener('load', setActiveNav);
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

  // 5. Book product dialog and narrated-sample buttons
  var modal = document.getElementById('ev-book-modal');
  var modalPanel = modal ? modal.querySelector('.ev-book-dialog__panel') : null;
  var modalClose = document.getElementById('ev-modal-close');
  var lastFocus = null;
  var audioCtx = null;
  var stopSample = null;

  function playIcon(btn) {
    return btn.querySelector('.ev-listen__play .material-symbols-outlined') || btn.querySelector('.material-symbols-outlined');
  }

  function endSample() {
    if (stopSample) {
      stopSample();
      stopSample = null;
    }
    document.querySelectorAll('.ev-audio-btn, .ev-listen').forEach(function (btn) {
      var icon = playIcon(btn);
      if (icon) {
        icon.textContent = 'play_arrow';
      }
      btn.classList.remove('is-playing');
    });
  }

  function showBookTab(sheet, tabName) {
    if (!sheet) {
      return;
    }
    sheet.querySelectorAll('[data-tab]').forEach(function (tab) {
      var active = tab.getAttribute('data-tab') === tabName;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', active ? 'true' : 'false');
      tab.tabIndex = active ? 0 : -1;
    });
    sheet.querySelectorAll('[data-panel]').forEach(function (panel) {
      var active = panel.getAttribute('data-panel') === tabName;
      panel.classList.toggle('is-active', active);
      panel.hidden = !active;
    });
  }

  function openBook(bookId, tabName) {
    if (!modal) {
      return;
    }
    var sheet = modal.querySelector('[data-book-sheet="' + bookId + '"]');
    if (!sheet) {
      return;
    }
    lastFocus = document.activeElement;
    modal.querySelectorAll('[data-book-sheet]').forEach(function (item) {
      item.hidden = item !== sheet;
    });
    showBookTab(sheet, tabName || 'synopsis');
    if (modalPanel) {
      var title = sheet.querySelector('.ev-book-title');
      if (title && title.id) {
        modalPanel.setAttribute('aria-labelledby', title.id);
      }
      modalPanel.scrollTop = 0;
    }
    sheet.scrollTop = 0;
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
    var icon = playIcon(btn);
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

  document.querySelectorAll('.ev-book-card').forEach(function (card) {
    card.addEventListener('click', function (event) {
      if (event.target.closest('.ev-audio-btn, .ev-open-book-btn')) {
        return;
      }
      openBook(card.getAttribute('data-book-id'), 'synopsis');
    });
    card.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        openBook(card.getAttribute('data-book-id'), 'synopsis');
      }
    });
  });

  document.querySelectorAll('.ev-open-book-btn').forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      event.stopPropagation();
      endSample();
      openBook(btn.getAttribute('data-book-id'), btn.getAttribute('data-open-tab') || 'chapter');
    });
  });

  document.querySelectorAll('.ev-audio-btn').forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      event.stopPropagation();
      if (btn.classList.contains('is-playing')) {
        endSample();
        return;
      }
      playChord(btn.dataset.chord, btn);
    });
  });

  if (modal) {
    modal.addEventListener('click', function (event) {
      var tab = event.target.closest('[data-tab]');
      var jump = event.target.closest('[data-go-tab]');
      var edition = event.target.closest('.ev-edition');
      var listen = event.target.closest('.ev-listen');
      var sheet = event.target.closest('[data-book-sheet]');

      if (tab && sheet) {
        showBookTab(sheet, tab.getAttribute('data-tab'));
        return;
      }
      if (jump && sheet) {
        showBookTab(sheet, jump.getAttribute('data-go-tab'));
        return;
      }
      if (edition && sheet) {
        sheet.querySelectorAll('.ev-edition').forEach(function (item) {
          item.classList.toggle('is-selected', item === edition);
        });
        var reserve = sheet.querySelector('[data-reserve]');
        if (reserve) {
          reserve.textContent = 'Reserve ' + edition.getAttribute('data-edition-name') + ' · ' + edition.getAttribute('data-edition-price');
        }
        return;
      }
      if (listen) {
        if (listen.classList.contains('is-playing')) {
          endSample();
          return;
        }
        playChord(listen.getAttribute('data-chord'), listen);
      }
    });

    modal.querySelectorAll('[data-close-book]').forEach(function (closer) {
      closer.addEventListener('click', closeModal);
    });
  }

  if (modalClose && modal) {
    modalClose.addEventListener('click', closeModal);
  }

  if (modal) {
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });
  }

  // 6. Character dialog
  var castModal = document.getElementById('ev-cast-modal');
  var castPanel = castModal ? castModal.querySelector('.ev-cast-dialog__panel') : null;
  var castClose = document.getElementById('ev-cast-close');
  var castSheets = castModal ? castModal.querySelector('.ev-cast-dialog__sheets') : null;
  var castLastFocus = null;

  function showCast(characterId) {
    if (!castModal) {
      return;
    }
    var sheet = castModal.querySelector('[data-cast-sheet="' + characterId + '"]');
    if (!sheet) {
      return;
    }
    castModal.querySelectorAll('[data-cast-sheet]').forEach(function (item) {
      item.hidden = item !== sheet;
    });
    castModal.querySelectorAll('[data-cast-id]').forEach(function (pill) {
      var active = pill.getAttribute('data-cast-id') === characterId;
      pill.classList.toggle('is-selected', active);
      pill.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
    if (castPanel) {
      var title = sheet.querySelector('.ev-cast-name');
      if (title && title.id) {
        castPanel.setAttribute('aria-labelledby', title.id);
      }
    }
    if (castSheets) {
      castSheets.scrollTop = 0;
    }
  }

  function openCast(characterId) {
    if (!castModal) {
      return;
    }
    castLastFocus = document.activeElement;
    showCast(characterId);
    castModal.classList.add('is-open');
    castModal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('ev-modal-open');
    if (castClose) {
      castClose.focus();
    }
  }

  function closeCast() {
    if (!castModal) {
      return;
    }
    castModal.classList.remove('is-open');
    castModal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('ev-modal-open');
    if (castLastFocus && typeof castLastFocus.focus === 'function') {
      castLastFocus.focus();
    }
  }

  document.querySelectorAll('.ev-character-card').forEach(function (card) {
    card.addEventListener('click', function () {
      openCast(card.getAttribute('data-character-id'));
    });
    card.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        openCast(card.getAttribute('data-character-id'));
      }
    });
  });

  if (castModal) {
    castModal.addEventListener('click', function (event) {
      var pill = event.target.closest('[data-cast-id]');
      if (pill) {
        showCast(pill.getAttribute('data-cast-id'));
      }
    });
    castModal.querySelectorAll('[data-close-cast]').forEach(function (closer) {
      closer.addEventListener('click', closeCast);
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && castModal.classList.contains('is-open')) {
        closeCast();
      }
    });
  }

  if (castClose && castModal) {
    castClose.addEventListener('click', closeCast);
  }

  // 7. Forest Dispatch AJAX Subscription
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

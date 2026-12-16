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

  // 2. Keep the current page marked in every copy of the four-item menu.
  var navLinks = document.querySelectorAll('a.ev-nav-link[data-nav]');
  var currentNav = document.body.getAttribute('data-nav') || '';

  navLinks.forEach(function (link) {
    var active = currentNav !== '' && link.getAttribute('data-nav') === currentNav;
    link.classList.toggle('is-active', active);
    if (active) {
      link.setAttribute('aria-current', 'page');
    } else {
      link.removeAttribute('aria-current');
    }
  });

  // 3. The site uses the dark theme permanently; keep it on whatever else touches the page.
  document.documentElement.classList.add('dark');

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
        window.setTimeout(function () {
          setMenuOpen(false);
        }, 0);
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
      if (event.target.closest('.ev-audio-btn, .ev-open-book-btn, .ev-buy-btn, button, a')) {
        return;
      }
      openBook(card.getAttribute('data-book-id'), 'synopsis');
    });
    card.addEventListener('keydown', function (event) {
      if (event.target.closest('.ev-audio-btn, .ev-open-book-btn, .ev-buy-btn, button, a')) {
        return;
      }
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
          item.setAttribute('aria-pressed', item === edition ? 'true' : 'false');
        });
        var reserve = sheet.querySelector('[data-reserve]');
        if (reserve) {
          reserve.disabled = false;
          reserve.textContent = 'Buy Now · ' + edition.getAttribute('data-edition-name') + ' · ' + edition.getAttribute('data-edition-price');
        }
        return;
      }
      var reserveBtn = event.target.closest('[data-reserve]');
      if (reserveBtn && sheet) {
        var selected = sheet.querySelector('.ev-edition.is-selected');
        var addUrl = selected ? selected.getAttribute('data-add-to-cart-url') : '';
        if (addUrl) {
          reserveBtn.textContent = 'Adding to Cart…';
          reserveBtn.disabled = true;
          window.location.href = addUrl;
          return;
        }
        var editionName = selected ? selected.getAttribute('data-edition-name') : 'this edition';
        reserveBtn.textContent = 'Request received · ' + editionName;
        reserveBtn.disabled = true;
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

  document.querySelectorAll('[data-product-editions]').forEach(function (group) {
    var buyLink = group.parentElement ? group.parentElement.querySelector('[data-product-buy-link]') : null;
    group.addEventListener('click', function (event) {
      var btn = event.target.closest('.ev-edition');
      if (!btn) return;
      group.querySelectorAll('.ev-edition').forEach(function (item) {
        item.classList.toggle('is-selected', item === btn);
      });
      if (buyLink) {
        var url = btn.getAttribute('data-add-to-cart-url');
        var name = btn.getAttribute('data-edition-name');
        if (url) buyLink.setAttribute('href', url);
        if (name) buyLink.textContent = 'Add to Cart · ' + name;
      }
    });
  });

  // Keep header cart count badge synced with WooCommerce Blocks (Store API) & classic AJAX.
  var updateCartBadges = function (count) {
    if (typeof count !== 'number' || isNaN(count)) return;
    document.querySelectorAll('[data-ev-cart-count]').forEach(function (el) {
      el.textContent = String(count);
      el.classList.toggle('is-empty', count <= 0);
    });
  };

  if (typeof window.fetch === 'function' && document.querySelector('[data-ev-cart-count]')) {
    var origFetch = window.fetch;
    window.fetch = function () {
      var req = arguments[0];
      var url = typeof req === 'string' ? req : (req && req.url ? req.url : '');
      return origFetch.apply(this, arguments).then(function (res) {
        if (url && url.indexOf('/wc/store/') !== -1 && url.indexOf('/cart') !== -1) {
          res.clone().json().then(function (data) {
            if (data && typeof data.items_count === 'number') {
              updateCartBadges(data.items_count);
            }
          }).catch(function () {});
        }
        return res;
      });
    };
  }

  // Sync summary-positioned product tab pills with WooCommerce's native tab panels.
  document.querySelectorAll('.ev-wc-summary-tabs').forEach(function (wrap) {
    wrap.addEventListener('click', function (event) {
      var link = event.target.closest('a[data-ev-wc-tab]');
      if (!link) return;
      event.preventDefault();
      var key = link.getAttribute('data-ev-wc-tab');
      var nativeLink = document.querySelector('.woocommerce-tabs ul.tabs a[href="#tab-' + key + '"]');
      if (nativeLink) {
        nativeLink.click();
      }
      wrap.querySelectorAll('li').forEach(function (li) {
        li.classList.toggle('active', li === link.parentElement);
      });
    });
  });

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

  var contactForm = document.getElementById('ev-contact-form');
  var contactStatus = document.getElementById('ev-contact-status');
  if (contactForm && typeof evThemeData !== 'undefined') {
    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!contactForm.checkValidity()) {
        contactForm.reportValidity();
        return;
      }

      var submit = contactForm.querySelector('[type="submit"]');
      if (submit) {
        submit.disabled = true;
      }

      var formData = new FormData(contactForm);
      formData.set('action', 'ev_contact_submit');

      fetch(evThemeData.ajaxUrl, {
        method: 'POST',
        body: formData,
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (data) {
          var message = (data && data.data && data.data.message) || 'Please try again.';
          if (contactStatus) {
            contactStatus.textContent = message;
          }
          if (data && data.success) {
            contactForm.reset();
          }
        })
        .catch(function () {
          if (contactStatus) {
            contactStatus.textContent = 'The letter could not be sent just now. Please try again in a moment.';
          }
        })
        .then(function () {
          if (submit) {
            submit.disabled = false;
          }
        });
    });
  }

  // Familiar GIF slider: 4s autoplay, prev/next/dots, swipe.
  var familiarSliders = document.querySelectorAll('[data-familiars-slider]');
  familiarSliders.forEach(function (root) {
    var track = root.querySelector('[data-familiars-track]');
    var slides = Array.prototype.slice.call(root.querySelectorAll('[data-familiar-slide]'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('[data-familiars-dot]'));
    var prevBtn = root.querySelector('[data-familiars-prev]');
    var nextBtn = root.querySelector('[data-familiars-next]');
    var viewport = root.querySelector('.ev-familiars__viewport');
    if (!track || slides.length < 2) {
      return;
    }

    var index = 0;
    var startX = 0;
    var deltaX = 0;
    var dragging = false;
    var autoplayMs = 4000;
    var autoplayTimer = null;
    var inView = true;
    var reduceMotion =
      window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function stopAutoplay() {
      if (autoplayTimer) {
        window.clearTimeout(autoplayTimer);
        autoplayTimer = null;
      }
    }

    function scheduleAutoplay() {
      stopAutoplay();
      if (reduceMotion || !inView || dragging || document.hidden) {
        return;
      }
      autoplayTimer = window.setTimeout(function () {
        goTo(index + 1);
      }, autoplayMs);
    }

    function goTo(nextIndex) {
      var total = slides.length;
      index = ((nextIndex % total) + total) % total;
      track.style.transform = 'translate3d(' + -index * 100 + '%, 0, 0)';

      slides.forEach(function (slide, i) {
        var active = i === index;
        slide.classList.toggle('is-active', active);
        if (active) {
          slide.removeAttribute('inert');
        } else {
          slide.setAttribute('inert', '');
        }
      });

      dots.forEach(function (dot, i) {
        var active = i === index;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-selected', active ? 'true' : 'false');
      });

      scheduleAutoplay();
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goTo(index - 1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goTo(index + 1);
      });
    }
    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        var target = parseInt(dot.getAttribute('data-familiars-index') || '0', 10);
        if (!isNaN(target)) {
          goTo(target);
        }
      });
    });

    root.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        goTo(index - 1);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        goTo(index + 1);
      }
    });

    if (viewport) {
      viewport.addEventListener(
        'touchstart',
        function (event) {
          if (!event.touches || !event.touches.length) {
            return;
          }
          dragging = true;
          stopAutoplay();
          startX = event.touches[0].clientX;
          deltaX = 0;
          track.style.transition = 'none';
        },
        { passive: true }
      );

      viewport.addEventListener(
        'touchmove',
        function (event) {
          if (!dragging || !event.touches || !event.touches.length) {
            return;
          }
          deltaX = event.touches[0].clientX - startX;
          var width = viewport.clientWidth || 1;
          var offset = -index * 100 + (deltaX / width) * 100;
          track.style.transform = 'translate3d(' + offset + '%, 0, 0)';
        },
        { passive: true }
      );

      viewport.addEventListener(
        'touchend',
        function () {
          if (!dragging) {
            return;
          }
          dragging = false;
          track.style.transition = '';
          if (Math.abs(deltaX) > 50) {
            goTo(deltaX < 0 ? index + 1 : index - 1);
          } else {
            goTo(index);
          }
        },
        { passive: true }
      );
    }

    if ('IntersectionObserver' in window) {
      var familiarObserver = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            inView = entry.isIntersecting;
            root.classList.toggle('is-inview', inView);
            slides.forEach(function (slide) {
              slide.classList.toggle('is-inview', inView);
            });
            if (inView) {
              scheduleAutoplay();
            } else {
              stopAutoplay();
            }
          });
        },
        { threshold: 0.1 }
      );
      familiarObserver.observe(root);
    } else {
      inView = true;
      root.classList.add('is-inview');
      slides.forEach(function (slide) {
        slide.classList.add('is-inview');
      });
    }

    document.addEventListener('visibilitychange', function () {
      if (document.hidden) {
        stopAutoplay();
      } else {
        scheduleAutoplay();
      }
    });

    goTo(0);
  });
});

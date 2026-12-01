(function () {
	var header = document.querySelector('[data-site-header]');
	var toggle = document.getElementById('menu-toggle');
	var menu = document.querySelector('[data-mobile-nav]');
	var menuIcon = document.querySelector('[data-menu-icon]');
	var navLinks = document.querySelectorAll('[data-nav-section]');
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var config = window.evTheme || {};
	var isHome = !!config.isHome;
	var isContact = !!config.isContact;

	function closeMenu() {
		if (!menu || !toggle) {
			return;
		}
		menu.classList.remove('is-open');
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', 'Open menu');
		document.body.classList.remove('menu-open');
		if (menuIcon) {
			menuIcon.textContent = 'menu';
		}
	}

	function openMenu() {
		if (!menu || !toggle) {
			return;
		}
		menu.classList.add('is-open');
		toggle.setAttribute('aria-expanded', 'true');
		toggle.setAttribute('aria-label', 'Close menu');
		document.body.classList.add('menu-open');
		if (menuIcon) {
			menuIcon.textContent = 'close';
		}
	}

	if (toggle && menu) {
		toggle.addEventListener('click', function () {
			if (menu.classList.contains('is-open')) {
				closeMenu();
			} else {
				openMenu();
			}
		});

		menu.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', closeMenu);
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeMenu();
			}
		});
	}

	function updateHeader() {
		if (!header) {
			return;
		}

		if (!isHome) {
			header.classList.remove('is-hero');
			header.classList.add('is-solid');
			header.querySelectorAll('.site-brand, .menu-toggle').forEach(function (el) {
				el.classList.add('text-primary');
			});
			return;
		}

		var pastHero = window.scrollY > 48;
		header.classList.toggle('is-hero', !pastHero);
		header.classList.toggle('is-solid', pastHero);
		if (!pastHero) {
			header.querySelectorAll('.site-brand, .menu-toggle').forEach(function (el) {
				el.classList.remove('text-primary');
			});
		} else {
			header.querySelectorAll('.site-brand, .menu-toggle').forEach(function (el) {
				el.classList.add('text-primary');
			});
		}
	}

	function setActiveSection(id) {
		navLinks.forEach(function (link) {
			var section = link.getAttribute('data-nav-section');
			var isActive = section === id;
			link.classList.toggle('is-active', isActive);
			if (isActive) {
				link.setAttribute('aria-current', 'page');
			} else {
				link.removeAttribute('aria-current');
			}
		});
	}

	function updateActiveNav() {
		if (isContact) {
			setActiveSection('contact');
			return;
		}

		if (!isHome) {
			setActiveSection('');
			return;
		}

		var sections = [
			{ id: 'home', el: document.querySelector('main > .flex > section') },
			{ id: 'books-showcase', el: document.getElementById('books-showcase') },
			{ id: 'characters', el: document.getElementById('characters') },
			{ id: 'about-author', el: document.getElementById('about-author') },
		];
		var current = 'home';
		var offset = 88;

		sections.forEach(function (section) {
			if (!section.el) {
				return;
			}
			var top = section.el.getBoundingClientRect().top;
			if (top - offset <= 0) {
				current = section.id;
			}
		});

		setActiveSection(current);
	}

	function onScroll() {
		updateHeader();
		updateActiveNav();
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	updateHeader();
	updateActiveNav();

	function initReveals() {
		var reveals = document.querySelectorAll('.reveal');
		if (!reveals.length) {
			return;
		}

		if (reduceMotion || !('IntersectionObserver' in window)) {
			reveals.forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		var revealObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						revealObserver.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.14, rootMargin: '0px 0px -6% 0px' }
		);

		var groups = new Map();
		reveals.forEach(function (el) {
			var parent = el.closest('section, footer, aside, main') || document.body;
			if (!groups.has(parent)) {
				groups.set(parent, []);
			}
			groups.get(parent).push(el);
		});

		groups.forEach(function (nodes) {
			nodes.forEach(function (el, index) {
				var customDelay = el.getAttribute('data-reveal-delay');
				var delay = customDelay !== null ? Number(customDelay) : Math.min(index, 5) * 70;
				el.style.transitionDelay = delay + 'ms';
				revealObserver.observe(el);
			});
		});

		// Above-the-fold hero content should appear promptly.
		document.querySelectorAll('main > .flex > section .reveal, [data-page="contact"] .reveal').forEach(function (el, index) {
			if (index < 3) {
				window.requestAnimationFrame(function () {
					el.classList.add('is-visible');
				});
			}
		});
	}

	initReveals();

	document.querySelectorAll('[data-open-detail]').forEach(function (trigger) {
		trigger.addEventListener('click', function (event) {
			event.preventDefault();
			var targetId = trigger.getAttribute('data-open-detail');
			var dialog = document.getElementById(targetId);
			if (dialog && typeof dialog.showModal === 'function') {
				dialog.classList.add('is-open');
				dialog.showModal();
			}
		});
	});

	document.querySelectorAll('[data-close-detail]').forEach(function (button) {
		button.addEventListener('click', function () {
			var dialog = button.closest('dialog');
			if (dialog) {
				dialog.classList.remove('is-open');
				dialog.close();
			}
		});
	});

	document.querySelectorAll('dialog.detail-dialog').forEach(function (dialog) {
		dialog.addEventListener('click', function (event) {
			if (event.target === dialog) {
				dialog.classList.remove('is-open');
				dialog.close();
			}
		});

		dialog.addEventListener('close', function () {
			dialog.classList.remove('is-open');
		});
	});

	function setNote(note, message, isError) {
		if (!note) {
			return;
		}
		note.textContent = message || '';
		note.classList.toggle('is-error', !!isError);
		note.classList.toggle('is-success', !isError && !!message);
	}

	function submitForm(form, action, note, submitButton) {
		if (!form) {
			return;
		}

		form.addEventListener('submit', function (event) {
			event.preventDefault();

			if (!form.checkValidity()) {
				form.reportValidity();
				setNote(note, 'Please complete the required fields.', true);
				return;
			}

			if (!config.ajaxUrl || !config.nonce) {
				setNote(note, 'Form endpoint is unavailable.', true);
				return;
			}

			var formData = new FormData(form);
			formData.append('action', action);
			formData.append('nonce', config.nonce);

			if (submitButton) {
				submitButton.disabled = true;
				submitButton.classList.add('is-loading');
			}
			setNote(note, 'Sending…', false);
			note.classList.remove('is-success', 'is-error');

			fetch(config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData,
			})
				.then(function (response) {
					return response.json().then(function (payload) {
						return { ok: response.ok, payload: payload };
					});
				})
				.then(function (result) {
					var payload = result.payload || {};
					var data = payload.data || {};
					var message = data.message || payload.message;

					if (!result.ok || !payload.success) {
						setNote(note, message || 'Something went wrong. Please try again.', true);
						return;
					}

					form.reset();
					setNote(note, message || 'Sent successfully.', false);
				})
				.catch(function () {
					setNote(note, 'Network error. Please try again.', true);
				})
				.finally(function () {
					if (submitButton) {
						submitButton.disabled = false;
						submitButton.classList.remove('is-loading');
					}
				});
		});
	}

	submitForm(
		document.querySelector('[data-contact-form]'),
		'ev_contact',
		document.querySelector('[data-contact-note]'),
		document.querySelector('[data-contact-submit]')
	);

	submitForm(
		document.querySelector('[data-newsletter-form]'),
		'ev_newsletter',
		document.querySelector('[data-newsletter-note]'),
		document.querySelector('[data-newsletter-submit]')
	);
})();

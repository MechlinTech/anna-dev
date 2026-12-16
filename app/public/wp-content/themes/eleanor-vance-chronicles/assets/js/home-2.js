/**
 * Home 2 page behaviour.
 *
 * - Filigree corners on framed elements
 * - Tome carousel (books come from wp_localize_script: evHome2.books)
 * - Creature card parallax
 * - Fireflies canvas in the hero
 * - Mobile nav toggle
 * - "Send a Raven" newsletter form (uses the existing ev_dispatch_subscribe AJAX action)
 *
 * Loaded after assets/js/theme.js, which provides window.evThemeData (ajaxUrl, dispatchNonce).
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function el(tag, className, text) {
		var node = document.createElement(tag);
		if (className) {
			node.className = className;
		}
		if (text) {
			node.textContent = text;
		}
		return node;
	}

	/* Filigree corners */
	document.querySelectorAll('.fr').forEach(function (frame) {
		['tl', 'tr', 'bl', 'br'].forEach(function (corner) {
			frame.insertAdjacentHTML(
				'beforeend',
				'<svg class="fil ' + corner + '" aria-hidden="true"><use href="#fc"></use></svg>'
			);
		});
	});

	/* Tome carousel */
	var books = (window.evHome2 && window.evHome2.books) || [];
	var left = document.getElementById('left');
	var right = document.getElementById('right');
	var prev = document.getElementById('prev');
	var next = document.getElementById('next');
	var index = 0;

	function showBook() {
		var book = books[index];
		if (!book || !left || !right) {
			return;
		}

		left.textContent = '';
		var cover = el('div', 'cover');
		cover.style.background = book.g;
		cover.appendChild(el('small', '', 'Chronicles of Eldenmere'));
		cover.appendChild(el('i'));
		cover.appendChild(el('span', '', book.t));
		cover.appendChild(el('small', '', 'Eleanor Vance'));
		left.appendChild(cover);

		right.textContent = '';
		right.appendChild(el('h3', '', book.t));
		right.appendChild(el('p', 'drop tome-copy', book.b));

		var actions = el('div');
		var claim = el('a', 'eld-btn', 'Claim Your Copy');
		claim.href = '#raven';
		actions.appendChild(claim);
		actions.appendChild(el('span', 'price', book.p + ' · Deluxe hardcover'));
		right.appendChild(actions);

		right.classList.remove('turn');
		void right.offsetWidth;
		right.classList.add('turn');
	}

	if (prev && next) {
		next.addEventListener('click', function () {
			index = (index + 1) % books.length;
			showBook();
		});
		prev.addEventListener('click', function () {
			index = (index + books.length - 1) % books.length;
			showBook();
		});
	}

	showBook();

	/* Creature card parallax */
	var cards = document.getElementById('cards');
	if (cards) {
		window.addEventListener(
			'pointermove',
			function (event) {
				cards.style.setProperty('--mx', (event.clientX / window.innerWidth - 0.5).toFixed(2));
				cards.style.setProperty('--my', (event.clientY / window.innerHeight - 0.5).toFixed(2));
			},
			{ passive: true }
		);
	}

	/* Fireflies */
	var canvas = document.getElementById('ff');
	if (canvas && canvas.getContext) {
		var ctx = canvas.getContext('2d');
		var width = 0;
		var height = 0;
		var flies = [];

		var resizeCanvas = function () {
			width = canvas.width = canvas.offsetWidth;
			height = canvas.height = canvas.offsetHeight;
		};
		resizeCanvas();
		window.addEventListener('resize', resizeCanvas);

		for (var n = 0; n < 45; n++) {
			flies.push({
				x: Math.random(),
				y: Math.random(),
				r: Math.random() * 2 + 1,
				s: Math.random() * 0.0004 + 0.0001,
				p: Math.random() * 6,
			});
		}

		var draw = function (time) {
			ctx.clearRect(0, 0, width, height);
			flies.forEach(function (fly) {
				fly.y -= fly.s;
				fly.x += Math.sin(time / 1500 + fly.p) * 0.0003;
				if (fly.y < 0) {
					fly.y = 1;
				}
				var alpha = 0.4 + 0.6 * Math.sin(time / 600 + fly.p);
				ctx.fillStyle = 'rgba(150, 255, 190, ' + Math.max(alpha, 0) + ')';
				ctx.shadowColor = '#7dffb0';
				ctx.shadowBlur = 12;
				ctx.beginPath();
				ctx.arc(fly.x * width, fly.y * height, fly.r, 0, 7);
				ctx.fill();
			});
			if (!reduceMotion) {
				window.requestAnimationFrame(draw);
			}
		};
		window.requestAnimationFrame(draw);
	}

	/* Mobile nav */
	var nav = document.getElementById('nav');
	var menuButton = document.getElementById('mb');
	if (nav && menuButton) {
		menuButton.addEventListener('click', function () {
			var open = nav.classList.toggle('open');
			menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
			menuButton.textContent = open ? '✕ Close' : '☰ Menu';
		});

		nav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				nav.classList.remove('open');
				menuButton.setAttribute('aria-expanded', 'false');
				menuButton.textContent = '☰ Menu';
			});
		});
	}

	/* Send a Raven (newsletter) */
	var form = document.getElementById('rv');
	var message = document.getElementById('msg');
	var successText = (window.evHome2 && window.evHome2.success) || 'Your raven has taken flight. Watch the sky.';

	if (form && message) {
		form.addEventListener('submit', function (event) {
			event.preventDefault();

			var config = window.evThemeData || {};
			if (!config.ajaxUrl || !config.dispatchNonce) {
				message.textContent = 'The raven could not be reached. Please try again later.';
				return;
			}

			var submit = form.querySelector('button[type="submit"]');
			var data = new FormData(form);
			data.append('action', 'ev_dispatch_subscribe');
			data.append('nonce', config.dispatchNonce);

			if (submit) {
				submit.disabled = true;
			}
			message.textContent = 'Sending…';

			fetch(config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: data,
			})
				.then(function (response) {
					return response.json().then(function (payload) {
						return { ok: response.ok, payload: payload };
					});
				})
				.then(function (result) {
					var payload = result.payload || {};
					var info = payload.data || {};

					if (!result.ok || !payload.success) {
						message.textContent = info.message || 'Something went wrong. Please try again.';
						return;
					}

					form.reset();
					message.textContent = successText;
				})
				.catch(function () {
					message.textContent = 'Network error. Please try again.';
				})
				.finally(function () {
					if (submit) {
						submit.disabled = false;
					}
				});
		});
	}
})();

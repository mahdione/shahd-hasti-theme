/* Shahd Kooh — cart drawer, AJAX add-to-cart, sorting and product gallery. */
(function () {
	'use strict';

	var config = window.shahdShop || {};
	var dialog = document.getElementById('cart');
	var panel = document.getElementById('cart-panel');
	var toast = document.querySelector('.toast');
	var toastTimer;

	function notify(message) {
		if (!toast || !message) return;
		toast.textContent = message;
		toast.classList.add('show');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () {
			toast.classList.remove('show');
		}, 2200);
	}

	function setCount(value) {
		if (typeof value === 'undefined') return;
		document.querySelectorAll('#cart-count').forEach(function (node) {
			node.textContent = value;
		});
	}

	function prefersReducedMotion() {
		return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
	}

	var drawerAnimation = 0;
	var openingTimer;

	function openCart() {
		if (!dialog || dialog.open) return;
		drawerAnimation++;
		dialog.classList.remove('is-closing');
		if (typeof dialog.showModal === 'function') {
			dialog.showModal();
		} else {
			dialog.setAttribute('open', '');
		}
		document.body.classList.add('cart-open');
		// Paint the off-canvas state before the class triggers the slide-in transition.
		void dialog.offsetWidth;
		dialog.classList.add('is-open', 'is-opening');
		clearTimeout(openingTimer);
		openingTimer = setTimeout(function () {
			dialog.classList.remove('is-opening');
		}, 720);
		var closeButton = dialog.querySelector('.close');
		if (closeButton) {
			closeButton.focus({ preventScroll: true });
		}
	}

	function closeCart() {
		if (!dialog || !dialog.open || dialog.classList.contains('is-closing')) return;
		var token = ++drawerAnimation;
		clearTimeout(openingTimer);
		dialog.classList.remove('is-open', 'is-opening');

		function finish() {
			if (token !== drawerAnimation || !dialog.open) return;
			dialog.classList.remove('is-closing');
			if (typeof dialog.close === 'function') {
				dialog.close();
			} else {
				dialog.removeAttribute('open');
			}
			document.body.classList.remove('cart-open');
		}

		if (prefersReducedMotion()) {
			finish();
			return;
		}

		dialog.classList.add('is-closing');
		var finished = false;
		function onTransitionEnd(event) {
			if (event.target !== dialog || event.propertyName !== 'transform' || finished) return;
			finished = true;
			dialog.removeEventListener('transitionend', onTransitionEnd);
			finish();
		}
		dialog.addEventListener('transitionend', onTransitionEnd);
		setTimeout(function () {
			if (finished) return;
			finished = true;
			dialog.removeEventListener('transitionend', onTransitionEnd);
			finish();
		}, 560);
	}

	function request(action, data) {
		var body = new FormData();
		body.append('action', action);
		body.append('nonce', config.nonce || '');
		Object.keys(data || {}).forEach(function (key) {
			body.append(key, data[key]);
		});
		return fetch(config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: body
		})
			.then(function (response) {
				return response.json();
			})
			.catch(function () {
				return { success: false, data: { message: (config.strings && config.strings.error) || 'خطا' } };
			});
	}

	function applyPayload(response) {
		if (!response || !response.success || !response.data) {
			return Promise.reject(response && response.data ? response.data : {});
		}
		setCount(response.data.count_fa);
		if (panel && typeof response.data.cart === 'string') {
			panel.innerHTML = response.data.cart;
		}
		if (response.data.message) {
			notify(response.data.message);
		}
		return response.data;
	}

	function addToCart(productId, quantity) {
		return request('shahd_add_to_cart', {
			product_id: productId,
			quantity: quantity || 1
		}).then(applyPayload);
	}

	document.addEventListener('click', function (event) {
		var add = event.target.closest('[data-add]');
		if (add) {
			event.preventDefault();
			if (add.disabled) return;
			var productId = add.getAttribute('data-add');
			var label = add.innerHTML;
			add.disabled = true;
			add.classList.add('is-loading');
			addToCart(productId, 1)
				.then(function () {
					openCart();
				})
				.catch(function (error) {
					notify((error && error.message) || (config.strings && config.strings.error) || 'افزودن انجام نشد.');
				})
				.finally(function () {
					add.disabled = false;
					add.classList.remove('is-loading');
					add.innerHTML = label;
				});
			return;
		}

		var open = event.target.closest('[data-open-cart]');
		if (open) {
			event.preventDefault();
			openCart();
			return;
		}

		if (event.target.closest('#cart .close')) {
			event.preventDefault();
			closeCart();
			return;
		}

		var change = event.target.closest('[data-cart-change]');
		if (change) {
			event.preventDefault();
			var key = change.getAttribute('data-cart-change');
			var delta = Number(change.getAttribute('data-delta'));
			change.disabled = true;
			request('shahd_update_cart', { key: key, delta: delta })
				.then(applyPayload)
				.catch(function (error) {
					notify((error && error.message) || (config.strings && config.strings.error) || 'به‌روزرسانی انجام نشد.');
				})
				.finally(function () {
					change.disabled = false;
				});
			return;
		}

		var remove = event.target.closest('[data-cart-remove]');
		if (remove) {
			event.preventDefault();
			remove.disabled = true;
			request('shahd_remove_cart_item', { key: remove.getAttribute('data-cart-remove') })
				.then(applyPayload)
				.catch(function (error) {
					notify((error && error.message) || (config.strings && config.strings.error) || 'حذف انجام نشد.');
				});
		}
	});

	if (dialog) {
		dialog.addEventListener('click', function (event) {
			if (event.target === dialog) closeCart();
		});
		dialog.addEventListener('cancel', function (event) {
			event.preventDefault();
			closeCart();
		});
		dialog.addEventListener('close', function () {
			dialog.classList.remove('is-open', 'is-opening', 'is-closing');
			document.body.classList.remove('cart-open');
		});
	}

	// Single product form: use the drawer for simple products.
	var singleForm = document.querySelector('.single-product form.cart');
	if (singleForm && !singleForm.classList.contains('variations_form')) {
		singleForm.addEventListener('submit', function (event) {
			var idInput = singleForm.querySelector('[name="add-to-cart"]');
			var qtyInput = singleForm.querySelector('input[name="quantity"]');
			if (!idInput) return;
			event.preventDefault();
			var button = singleForm.querySelector('.single_add_to_cart_button');
			if (button) {
				button.disabled = true;
				button.classList.add('loading');
			}
			addToCart(idInput.value, qtyInput ? qtyInput.value : 1)
				.then(function () {
					openCart();
				})
				.catch(function (error) {
					notify((error && error.message) || (config.strings && config.strings.error) || 'افزودن انجام نشد.');
				})
				.finally(function () {
					if (button) {
						button.disabled = false;
						button.classList.remove('loading');
					}
				});
		});
	}

	// WooCommerce ordering: submit as soon as the select changes.
	document.querySelectorAll('.woocommerce-ordering select').forEach(function (select) {
		select.addEventListener('change', function () {
			if (select.form) select.form.submit();
		});
	});

	// Product gallery thumbnails.
	document.querySelectorAll('.gallery').forEach(function (gallery) {
		var photos = Array.prototype.slice.call(gallery.querySelectorAll('.gallery-image'));
		var buttons = Array.prototype.slice.call(gallery.querySelectorAll('[data-photo]'));
		gallery.addEventListener('click', function (event) {
			var choice = event.target.closest('[data-photo]');
			if (!choice) return;
			var selected = Number(choice.getAttribute('data-photo'));
			photos.forEach(function (photo, index) {
				photo.classList.toggle('visible', index === selected);
				photo.setAttribute('aria-hidden', index === selected ? 'false' : 'true');
			});
			buttons.forEach(function (button, index) {
				button.setAttribute('aria-pressed', index === selected ? 'true' : 'false');
			});
		});
	});
})();

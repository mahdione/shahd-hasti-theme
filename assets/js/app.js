/* Shahd Hasti — cart drawer, AJAX add-to-cart, sorting and product gallery. */
(function () {
	'use strict';

	var config = window.shahdShop || {};
	var dialog = document.getElementById('cart');
	var panel = document.getElementById('cart-panel');

	var toastIcons = {
		added: 'check',
		increased: 'check',
		updated: 'bag',
		decreased: 'minus',
		removed: 'trash',
		error: 'alert'
	};

	function faNumber(value) {
		var number = Number(value);
		return isFinite(number) ? new Intl.NumberFormat('fa-IR').format(number) : '';
	}

	function toastText(type, quantity) {
		var qty = faNumber(quantity);
		if (type === 'added') return qty + ' عدد به سبد خرید اضافه شد';
		if (type === 'removed') return qty + ' عدد از سبد خرید حذف شد';
		if (type === 'increased') return 'تعداد به ' + qty + ' عدد افزایش یافت';
		if (type === 'decreased') return 'تعداد به ' + qty + ' عدد کاهش یافت';
		if (type === 'updated') return 'تعداد به ' + qty + ' عدد تغییر کرد';
		return '';
	}

	function showToast(data) {
		if (!data) return;
		var host = dialog && dialog.open
			? dialog.querySelector('.toast-stack--drawer')
			: document.querySelector('.site-toast-stack');
		if (!host) return;

		var type = data.type || 'added';
		var toast = document.createElement('div');
		toast.className = 'toast toast--' + type;

		var icon = document.createElement('span');
		icon.className = 'toast-icon';
		icon.innerHTML = '<svg aria-hidden="true"><use href="#' + (toastIcons[type] || 'bag') + '"/></svg>';

		var body = document.createElement('div');
		body.className = 'toast-body';
		var title = document.createElement('strong');
		title.textContent = data.name || (type === 'error' ? 'خطا' : 'سبد خرید');
		var message = document.createElement('span');
		message.textContent = data.text || toastText(type, data.quantity);
		body.append(title, message);

		var close = document.createElement('button');
		close.type = 'button';
		close.className = 'toast-close';
		close.setAttribute('aria-label', 'بستن اطلاعیه');
		close.textContent = '×';

		toast.append(icon, body, close);
		host.appendChild(toast);
		while (host.children.length > 3) {
			host.firstElementChild.remove();
		}

		requestAnimationFrame(function () {
			toast.classList.add('is-visible');
		});

		var dismissed = false;
		var timer = setTimeout(dismiss, 4200);

		function dismiss() {
			if (dismissed || !toast.isConnected) return;
			dismissed = true;
			clearTimeout(timer);
			toast.classList.remove('is-visible');
			toast.classList.add('is-leaving');
			setTimeout(function () {
				toast.remove();
			}, 280);
		}

		close.addEventListener('click', dismiss);
		toast.addEventListener('mouseenter', function () {
			clearTimeout(timer);
		});
		toast.addEventListener('mouseleave', function () {
			clearTimeout(timer);
			timer = setTimeout(dismiss, 1800);
		});
	}

	function showError(message) {
		showToast({
			type: 'error',
			name: 'خطا',
			text: message || (config.strings && config.strings.error) || 'انجام عملیات ممکن نشد.'
		});
	}

	function setCount(value) {
		if (typeof value === 'undefined') return;
		document.querySelectorAll('#cart-count').forEach(function (node) {
			if (node.textContent === String(value)) return;
			node.textContent = value;
			node.classList.remove('bump');
			void node.offsetWidth;
			node.classList.add('bump');
			setTimeout(function () {
				node.classList.remove('bump');
			}, 520);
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
		if (response.data.toast) {
			showToast(response.data.toast);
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
				.catch(function (error) {
					showError((error && error.message) || (config.strings && config.strings.error) || 'افزودن انجام نشد.');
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
					showError((error && error.message) || (config.strings && config.strings.error) || 'به‌روزرسانی انجام نشد.');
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
					showError((error && error.message) || (config.strings && config.strings.error) || 'حذف انجام نشد.');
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
				.catch(function (error) {
					showError((error && error.message) || (config.strings && config.strings.error) || 'افزودن انجام نشد.');
				})
				.finally(function () {
					if (button) {
						button.disabled = false;
						button.classList.remove('loading');
					}
				});
		});
	}

	// Cart page: WooCommerce scripts are intentionally not loaded, so enable
	// the update button as soon as a quantity changes.
	document.querySelectorAll('.woocommerce-cart-form .qty').forEach(function (input) {
		input.addEventListener('input', function () {
			var form = input.closest('.woocommerce-cart-form');
			var button = form ? form.querySelector('button[name="update_cart"]') : null;
			if (button) button.disabled = false;
		});
	});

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

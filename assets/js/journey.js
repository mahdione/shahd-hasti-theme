/* Shahd Hasti — pinned "flower to jar" scroll story. */
(function () {
	'use strict';

	var data = window.shahdJourney;
	if (!data) return;

	var stages = data.stages || [];
	var stops = document.querySelector('.stops');
	var frames = Array.prototype.slice.call(document.querySelectorAll('.frame-stack .frame'));
	if (!stops || !frames.length || !stages.length) return;

	var hasMotion = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';

	var stageButtons;
	var active = -1;
	var trigger;
	var lastStage = frames.length - 1;
	var formatStage = new Intl.NumberFormat('fa-IR');
	var stageIndex = document.querySelector('.stage-index');
	var stageTitle = document.querySelector('#stage-title');
	var stageDesc = document.querySelector('#stage-desc');
	var stageShop = document.querySelector('#stage-shop');
	var track = document.querySelector('.stage-track i');

	if (Array.isArray(data.images)) {
		frames.forEach(function (frame, index) {
			if (data.images[index]) frame.src = data.images[index];
		});
	}

	stops.innerHTML = stages.map(function (stage, index) {
		return '<button type="button" data-stage="' + index + '"><span class="node"><svg aria-hidden="true"><use href="#' +
			stage.icon + '"/></svg></span>' + stage.name + '</button>';
	}).join('');
	stageButtons = Array.prototype.slice.call(stops.children);

	function selectStage(index) {
		if (active === index) return;
		active = index;
		var stage = stages[index];
		if (!stage) return;
		if (stageIndex) stageIndex.textContent = 'مرحلهٔ ' + formatStage.format(index + 1) + ' از ' + formatStage.format(stages.length);
		if (stageTitle) stageTitle.textContent = stage.title;
		if (stageDesc) stageDesc.textContent = stage.description;
		if (stageShop) {
			stageShop.style.visibility = index === stages.length - 1 ? 'visible' : 'hidden';
			if (data.shopUrl) stageShop.href = data.shopUrl;
		}
		stageButtons.forEach(function (button, buttonIndex) {
			if (buttonIndex === index) {
				button.setAttribute('aria-current', 'step');
			} else {
				button.removeAttribute('aria-current');
			}
		});
		frames.forEach(function (frame, frameIndex) {
			frame.setAttribute('aria-hidden', frameIndex === index ? 'false' : 'true');
			if (!hasMotion) {
				frame.style.opacity = frameIndex === index ? 1 : 0;
			}
		});
	}

	selectStage(0);

	if (!hasMotion) {
		stops.addEventListener('click', function (event) {
			var button = event.target.closest('[data-stage]');
			if (button) selectStage(Number(button.getAttribute('data-stage')));
		});
		return;
	}

	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;
	gsap.registerPlugin(ScrollTrigger);

	var motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');

	function paintJourney(progress) {
		var position = progress * lastStage;
		var from = Math.floor(position);
		var fraction = Math.max(0, Math.min(1, (position - from - 0.04) / 0.92));
		var blend = fraction * fraction * (3 - 2 * fraction);
		var selected = Math.round(position);

		frames.forEach(function (frame, index) {
			var opacity = 0;
			if (motionPreference.matches) {
				opacity = index === selected ? 1 : 0;
			} else if (index === from) {
				opacity = 1 - blend;
			} else if (index === from + 1) {
				opacity = blend;
			}
			frame.style.opacity = opacity;
		});

		selectStage(selected);
		if (track) track.style.transform = 'scaleX(' + progress + ')';
	}

	var animationContext = gsap.matchMedia();
	var canPin = window.innerWidth > 760;
	if ( ! canPin ) {
		paintJourney(0);
	}
	if ( canPin ) animationContext.add(
		{
			normal: '(prefers-reduced-motion: no-preference)',
			reduced: '(prefers-reduced-motion: reduce)'
		},
		function (context) {
			var state = { progress: 0 };
			var sequence = gsap.to(state, {
				progress: 1,
				ease: 'none',
				onUpdate: function () {
					paintJourney(state.progress);
				},
				scrollTrigger: {
					trigger: '#journey',
					start: 'top top',
					end: function () {
						return '+=' + Math.max(1650, window.innerHeight * 2.7);
					},
					pin: '.journey-pin',
					scrub: context.conditions.reduced ? true : 0.85,
					anticipatePin: 1,
					pinSpacing: false,
					invalidateOnRefresh: true
				}
			});
			trigger = sequence.scrollTrigger;
			paintJourney(state.progress);
		}
	);

	stops.addEventListener('click', function (event) {
		var button = event.target.closest('[data-stage]');
		if (!button || !trigger) return;
		var progress = Number(button.getAttribute('data-stage')) / lastStage;
		window.scrollTo({
			top: trigger.start + progress * (trigger.end - trigger.start),
			behavior: motionPreference.matches ? 'auto' : 'smooth'
		});
	});

	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(function () {
			ScrollTrigger.refresh();
		});
	}
})();

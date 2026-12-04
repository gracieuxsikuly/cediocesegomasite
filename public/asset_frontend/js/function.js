(function ($) {
	"use strict";

	var $window = $(window);

	/* Preloader Effect */
	$window.on('load', function () {
		$(".preloader").fadeOut(600);
	});
	// Sécurité : ne jamais bloquer la page si un média tarde à charger.
	setTimeout(function () { $(".preloader").fadeOut(600); }, 4000);

	/* Slick Menu JS */
	$('#menu').slicknav({
		label: '',
		prependTo: '.responsive-menu'
	});

	/* Hero Slider Layout JS (page d'accueil uniquement) */
	if (window.Swiper && $('.hero-slider-layout .swiper').length) {
		new Swiper('.hero-slider-layout .swiper', {
			slidesPerView: 1,
			speed: 1000,
			spaceBetween: 0,
			loop: $('.hero-slider-layout .swiper-slide').length > 1,
			autoplay: {
				delay: 4000,
			},
			pagination: {
				el: '.hero-pagination',
				clickable: true,
			},
		});
	}

	/* Init Counter */
	if ($.fn.counterUp && $('.counter').length) {
		$('.counter').counterUp({ delay: 6, time: 3000 });
	}

	if (window.gsap && window.ScrollTrigger) {
		gsap.registerPlugin(ScrollTrigger);

		/* Image Reveal Animation */
		document.querySelectorAll(".reveal").forEach(function (container) {
			var image = container.querySelector("img");
			var tl = gsap.timeline({
				scrollTrigger: {
					trigger: container,
					toggleActions: "play none none none"
				}
			});
			tl.set(container, { autoAlpha: 1 });
			tl.from(container, 1, { xPercent: -100, ease: Power2.out });
			tl.from(image, 1, { xPercent: 100, scale: 1, delay: -1, ease: Power2.out });
		});

		/* Text Effect Animation */
		if (window.SplitText) {
			document.querySelectorAll('.text-anime-style-2').forEach(function (element) {
				var animationSplitText = new SplitText(element, { type: "chars, words" });
				gsap.from(animationSplitText.chars, {
					duration: 1,
					delay: 0.1,
					x: 20,
					autoAlpha: 0,
					stagger: 0.03,
					ease: "power2.out",
					scrollTrigger: { trigger: element, start: "top 85%" },
				});
			});
		}
	}

	/* Galerie : seuls les liens .gallery-popup ouvrent la visionneuse
	   (et non les boutons de partage ou la pagination). Délégation sur le
	   conteneur : continue de fonctionner après la pagination Livewire. */
	if ($.fn.magnificPopup && $('.gallery-items').length) {
		$('.gallery-items').magnificPopup({
			delegate: 'a.gallery-popup',
			type: 'image',
			closeOnContentClick: false,
			closeBtnInside: false,
			mainClass: 'mfp-with-zoom mfp-fade',
			removalDelay: 300,
			tLoading: 'Chargement...',
			image: {
				verticalFit: true,
				titleSrc: 'title',
				tError: 'Impossible de charger cette image.'
			},
			iframe: {
				markup: '<div class="mfp-iframe-scaler">' +
					'<div class="mfp-close"></div>' +
					'<iframe class="mfp-iframe" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>' +
					'</div>'
			},
			gallery: {
				enabled: true,
				tPrev: 'Précédent',
				tNext: 'Suivant',
				tCounter: '%curr% / %total%'
			},
			zoom: {
				enabled: true,
				duration: 300,
				opener: function (element) {
					return element.find('img').length ? element.find('img') : element;
				}
			}
		});
	}

	/* Animated Wow Js */
	if (window.WOW) {
		new WOW().init();
	}

})(jQuery);

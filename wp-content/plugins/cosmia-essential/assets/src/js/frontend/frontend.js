(function ($) {
	"use strict";

	////////////////////////////////////////////////////
	// GSAP Registration
	window.tjnGSAPReady = false;
	var _gsap_mm;

	function initAnimations() {
		if (typeof gsap !== "undefined") {
			gsap.registerPlugin(ScrollTrigger, ScrollSmoother, ScrollToPlugin, SplitText);

			window.tjnGSAPReady = true;
			_gsap_mm = gsap.matchMedia();

			// -----------------------------------
			// Smooth Scroll
			// -----------------------------------
			const hasSmoothWrapper = $("#smooth-wrapper").length;
			const hasSmoothContent = $("#smooth-content").length;

			// Disable on touch devices
			const isTouch = ScrollTrigger.isTouch === 1;

			// Disable inside Elementor editor
			const isEditor = typeof elementorFrontend !== "undefined" && elementorFrontend.isEditMode();

			if (hasSmoothWrapper && hasSmoothContent && !isTouch && !isEditor) {
				gsap.config({
					nullTargetWarn: false,
				});

				// Prevent duplicate smoother
				if (!ScrollSmoother.get()) {
					window.tjnSmoother = ScrollSmoother.create({
						wrapper: "#smooth-wrapper",
						content: "#smooth-content",
						smooth: 1,
						effects: true,
						smoothTouch: 0.1,
						normalizeScroll: false,
						ignoreMobileResize: true,
						preventDefault: true,
					});
				}
			}

			ScrollTrigger.refresh();
		}
	}

	////////////////////////////////////////////////////
	// Preloader
	$(window).on("load", function () {
		const tjnPreloader = $(".tjn-preloader");

		// start GSAP function
		function startGSAP() {
			requestAnimationFrame(() => {
				initAnimations();
				initRepeaterAnimations();
				initTjnHoverButtons();
				initTjnImageReveal();
				initTjnZoomIn();
				initTjnBgParallax();
			});
		}

		if (tjnPreloader.length > 0) {
			setTimeout(function () {
				tjnPreloader.addClass("is-loaded");
				tjnPreloader.fadeOut(600, function () {
					startGSAP();
				});
			}, 1000);
		} else {
			startGSAP();
		}
	});

	////////////////////////////////////////////////////
	// Mobile Menu
	if ($(".tjnMainMenu").length && $(".tjnMobileMenu").length) {
		let navContent = document.querySelector(".tjnMainMenu").innerHTML;
		let mobileNavContainer = document.querySelector(".tjnMobileMenu");
		mobileNavContainer.innerHTML = navContent;
	}

	////////////////////////////////////////////////////
	// Header Sticky
	if ($(".tjnDefaultHeader.header-sticky").length) {
		$(".tjnDefaultHeader.header-sticky")
			.clone()
			.insertAfter(".tjnDefaultHeader.header-sticky")
			.addClass("header-sticky--cloned");
	}

	var lastScrollTop = "";
	function stickyMenu($targetMenu, $toggleClass) {
		var st = $(window).scrollTop();
		if ($(window).scrollTop() > 500) {
			if (st > lastScrollTop) {
				$targetMenu.removeClass($toggleClass);
			} else {
				$targetMenu.addClass($toggleClass);
			}
		} else {
			$targetMenu.removeClass($toggleClass);
		}

		lastScrollTop = st;
	}
	$(window).on("scroll", function () {
		if ($(".tjnDefaultHeader").length) {
			stickyMenu($(".header-sticky--cloned"), "sticky");
		}
	});

	////////////////////////////////////////////////////
	// Menu hover overlay
	const allSubmenuParent = document.querySelectorAll(".tjn_main_navigation li:has(.sub-menu)");
	if (allSubmenuParent.length) {
		allSubmenuParent.forEach(li => {
			const bodyOverlay = document.querySelector(".menu-overlay");
			li.addEventListener("mouseenter", () => bodyOverlay.classList.add("opened"));
			li.addEventListener("mouseleave", () => bodyOverlay.classList.remove("opened"));
		});
	}

	////////////////////////////////////////////////////
	// Offcanvas dropdown toggler
	if ($(".tjnMobileMenu .main-menu_list").length) {
		let dropdownAnchor = $(
			".tjnMobileMenu .main-menu_list .has-dropdown > a, .tjnMobileMenu .main-menu_list .menu-item-has-children > a"
		);
		dropdownAnchor.each(function () {
			let self = $(this);
			let toggleBtn = document.createElement("BUTTON");
			toggleBtn.setAttribute("aria-label", "dropdown toggler");
			toggleBtn.innerHTML = "<span></span>";
			self.append(function () {
				return toggleBtn;
			});
			self.find("button").on("click", function (e) {
				e.preventDefault();
				let self = $(this);
				self.toggleClass("expanded");
				self.parent().toggleClass("expanded");
				self.parent().parent().children("ul").slideToggle();
			});
		});
	}

	////////////////////////////////////////////////////
	// Offcanvas Menu
	if ($(".tjnDefaultOffcanvas").length) {
		$(".tjnDefaultOffcanvasToggle").on("click", function () {
			$("body").addClass("overflow-hidden");
			$(".tjnDefaultOffcanvas").addClass("opened");
			$(".tjnDefaultOffcanvasOverlay").addClass("opened");
		});

		$(".tjnDefaultOffcanvasClose").on("click", function () {
			$("body").removeClass("overflow-hidden");
			$(".tjnDefaultOffcanvas").removeClass("opened");
			$(".tjnDefaultOffcanvasOverlay").removeClass("opened");
		});
		$(".tjnDefaultOffcanvasOverlay").on("click", function () {
			$("body").removeClass("overflow-hidden");
			$(".tjnDefaultOffcanvas").removeClass("opened");
			$(this).removeClass("opened");
		});
	}

	////////////////////////////////////////////////////
	// Cursor
	function initTjnCursor() {
		if (!$(".mouse-cursor").length || !$(".cursor-inner").length || !$(".cursor-outer").length) return;

		const inner = document.querySelector(".cursor-inner");
		const outer = document.querySelector(".cursor-outer");

		if (!inner || !outer) return;

		// Hide on touch — return only exits THIS function, nothing else affected
		if (window.matchMedia("(pointer: coarse)").matches) {
			inner.style.display = "none";
			outer.style.display = "none";
			return;
		}

		let cursorVisible = false;

		window.addEventListener("mousemove", function (e) {
			outer.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
			inner.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;

			if (!cursorVisible) {
				inner.classList.add("cursor-visible");
				outer.classList.add("cursor-visible");
				inner.classList.remove("cursor-hidden");
				outer.classList.remove("cursor-hidden");
				cursorVisible = true;
			}
		});

		document.addEventListener("mouseleave", function () {
			inner.classList.remove("cursor-visible");
			outer.classList.remove("cursor-visible");
			inner.classList.add("cursor-hidden");
			outer.classList.add("cursor-hidden");
			cursorVisible = false;
		});

		document.addEventListener("mouseenter", function () {
			inner.classList.add("cursor-visible");
			outer.classList.add("cursor-visible");
			inner.classList.remove("cursor-hidden");
			outer.classList.remove("cursor-hidden");
			cursorVisible = true;
		});

		$("body").on("mouseenter", "a, .know_tm_topbar .trigger, .cursor-pointer", function () {
			inner.classList.add("cursor-hover");
			outer.classList.add("cursor-hover");
		});

		$("body").on("mouseleave", "a, .know_tm_topbar .trigger, .cursor-pointer", function () {
			if (!($(this).is("a") && $(this).closest(".cursor-pointer").length)) {
				inner.classList.remove("cursor-hover");
				outer.classList.remove("cursor-hover");
			}
		});
	}
	initTjnCursor();

	// Make sure you run this code under Elementor.
	$(window).on("elementor/frontend/init", function () {
		// data bg image
		elementorFrontend.hooks.addAction("frontend/element_ready/widget", function ($scope, $) {
			let bgImage = $scope.find("[data-bg-image]");

			if (bgImage.length > 0) {
				bgImage.each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-bg-image") + " )");
				});
			}
		});
	});

	////////////////////////////////////////////////////
	// GSAP Animations

	// Repeater Animation (fade)
	function initRepeaterAnimations() {
		$("[data-tjn-animation]").each(function () {
			let $el = $(this);

			if ($el.hasClass("tjn-anim-initialized")) return;
			$el.addClass("tjn-anim-initialized");

			let settings = $el.data("tjn-animation");

			// jQuery sometimes parses automatically,
			// sometimes returns string
			if (typeof settings === "string") {
				settings = JSON.parse(settings);
			}

			// Build the initial hidden state
			let fromState = { autoAlpha: 0, willChange: "transform" };
			if (settings.animation === "fade") {
				switch (settings.from) {
					case "left":
						fromState.x = -50;
						break;
					case "right":
						fromState.x = 50;
						break;
					case "top":
						fromState.y = -50;
						break;
					case "bottom":
						fromState.y = 50;
						break;
				}
			}

			// Set initial state immediately (no flash, no conflict)
			gsap.killTweensOf($el[0]);
			gsap.set($el[0], fromState);

			// Animate TO visible — delay fires AFTER ScrollTrigger, not after page load
			ScrollTrigger.create({
				trigger: $el[0],
				start: "top 85%",
				once: true,
				invalidateOnRefresh: true,
				onEnter: function () {
					gsap.to($el[0], {
						autoAlpha: 1,
						x: 0,
						y: 0,
						duration: settings.duration,
						delay: settings.delay, // ← now relative to viewport entry
						ease: settings.ease,
					});
				},
			});
		});
	}

	// Image zoom in
	function initTjnZoomIn() {
		const zoomItems = gsap.utils.toArray(".tjn-zoom-in");
		if (!zoomItems.length) return;

		zoomItems.forEach(element => {
			if (element.classList.contains("tjn-img-zoom-initialized")) return;
			element.classList.add("tjn-img-zoom-initialized");

			// Create wrap if not already present
			if (!element.parentElement.classList.contains("tjn-zoom-in-wrap")) {
				const wrap = document.createElement("div");
				wrap.classList.add("tjn-zoom-in-wrap");
				element.parentNode.insertBefore(wrap, element);
				wrap.appendChild(element);
			}

			const container = element.parentElement;

			// gsap.set initial hidden state — no flash, no gsap.from conflict
			gsap.set(element, {
				autoAlpha: 0,
				scale: 1.15,
				willChange: "transform",
			});

			gsap
				.timeline({
					scrollTrigger: {
						trigger: container, // ← stable wrapper as trigger
						start: "top 85%",
						once: true,
						invalidateOnRefresh: true,
					},
				})
				.to(element, {
					duration: 1.4,
					autoAlpha: 1,
					scale: 1,
					ease: "power2.out",
					clearProps: "willChange", // ← only clear willChange, not transform
				});
		});
	}

	// image reveal
	function initTjnImageReveal() {
		const revealItems = gsap.utils.toArray(".tjn-img-reveal");
		if (!revealItems.length) return;

		const isRTL = document.documentElement.dir === "rtl";

		revealItems.forEach(container => {
			if (container.classList.contains("tjn-img-reveal-initialized")) return;
			container.classList.add("tjn-img-reveal-initialized");

			const image = container.querySelector("img");
			if (!image) return;

			// Create a separate overflow wrapper — never animate the
			//         element that has overflow:hidden, animate what's inside it
			const wrapper = document.createElement("div");
			wrapper.classList.add("tjn-img-reveal-wrap");
			wrapper.style.overflow = "hidden";
			wrapper.style.display = "block";
			container.parentNode.insertBefore(wrapper, container);
			wrapper.appendChild(container);

			// gsap.set initial state — no flash
			gsap.set(container, {
				autoAlpha: 0,
				xPercent: isRTL ? 100 : -100,
				willChange: "transform",
			});
			gsap.set(image, {
				xPercent: isRTL ? -100 : 100,
				scale: 1.3,
				willChange: "transform",
			});

			const tl = gsap.timeline({
				scrollTrigger: {
					trigger: wrapper, // ← trigger on wrapper, not container
					start: "top 70%",
					once: true,
					invalidateOnRefresh: true,
				},
			});

			// Slide container in
			tl.to(container, {
				duration: 1.5,
				autoAlpha: 1,
				xPercent: 0,
				ease: "power2.out",
			});

			// Counter-slide image + scale — at same time
			tl.to(
				image,
				{
					duration: 1.5,
					xPercent: 0,
					scale: 1,
					ease: "power2.out",
				},
				0
			);
		});
	}

	// Hover buttons
	function initTjnHoverButtons() {
		const wrappers = gsap.utils.toArray(".tjn-hover-btn-wrapper");
		if (!wrappers.length) return;

		wrappers.forEach(wrapper => {
			// Duplicate init guard
			if (wrapper.classList.contains("tjn-hover-btn-initialized")) return;
			wrapper.classList.add("tjn-hover-btn-initialized");

			// Find item scoped inside its own wrapper — no index pairing
			const target = wrapper.querySelector(".tjn-hover-btn-item");
			if (!target) return;

			// Use offsetX/offsetY relative to wrapper — immune to
			//         ScrollSmoother transforms, no getBoundingClientRect needed
			function onMouseMove(e) {
				const w = wrapper.offsetWidth;
				const h = wrapper.offsetHeight;

				// offsetX/Y are always relative to the element, regardless of scroll transform
				const relX = e.offsetX;
				const relY = e.offsetY;

				gsap.to(target, {
					duration: 1,
					x: ((relX - w / 2) / w) * 30,
					y: ((relY - h / 2) / h) * 30,
					ease: "power2.out",
					overwrite: "auto", // ← cancel any in-progress tween cleanly
				});
			}

			function onMouseLeave() {
				gsap.to(target, {
					duration: 1,
					x: 0,
					y: 0,
					ease: "power2.out",
					overwrite: "auto",
				});
			}

			// Store references so listeners can be removed on destroy
			wrapper._hoverMoveHandler = onMouseMove;
			wrapper._hoverLeaveHandler = onMouseLeave;

			wrapper.addEventListener("mousemove", onMouseMove);
			wrapper.addEventListener("mouseleave", onMouseLeave);
		});
	}

	// Image parallax
	function initTjnBgParallax() {
		const items = gsap.utils.toArray(".tjn-img-parallax");
		if (!items.length) return;

		items.forEach(el => {
			// Duplicate init guard
			if (el.classList.contains("tjn-parallax-initialized")) return;
			el.classList.add("tjn-parallax-initialized");

			const speed = parseFloat(el.dataset.speed) || 40;

			// Split X and Y — reliable cross-browser interpolation
			// Center X stays fixed, only Y moves
			gsap.set(el, {
				backgroundPositionX: "50%",
				backgroundPositionY: "0%",
			});

			gsap.to(el, {
				backgroundPositionY: `${speed}%`,
				ease: "none",
				scrollTrigger: {
					trigger: el,
					start: "top bottom",
					end: "bottom top",
					scrub: true,
					invalidateOnRefresh: true, // ← recalculate on resize
				},
			});
		});
	}

	// Make sure you run this code under Elementor.
	$(window).on("elementor/frontend/init", function () {
		let breakpoints = elementorFrontend.config.responsive.activeBreakpoints;

		var AnimationHandler = elementorModules.frontend.handlers.Base.extend({
			bindEvents: function () {
				this.run();
			},

			run: function () {
				if (!window.tjnGSAPReady) {
					// wait until GSAP is ready
					setTimeout(() => this.run(), 50);
					return;
				}

				//fade animation using in container and all widget
				runAnimation(this);

				//widget animation
				if ("widget" === this.getElementType()) {
					runTextAnimation(this);
					initRepeaterAnimations(this);

					initTjnImageReveal(this);
					initTjnZoomIn(this);
					initTjnHoverButtons(this);
					initTjnBgParallax(this);
				}
			},

			onDestroy: function () {
				// ↓ Clean up hover listeners scoped to this widget only
				this.$element.find(".tjn-hover-btn-wrapper").each(function () {
					const wrapper = this;

					if (wrapper._hoverMoveHandler) {
						wrapper.removeEventListener("mousemove", wrapper._hoverMoveHandler);
						wrapper.removeEventListener("mouseleave", wrapper._hoverLeaveHandler);
						delete wrapper._hoverMoveHandler;
						delete wrapper._hoverLeaveHandler;
					}

					wrapper.classList.remove("tjn-hover-btn-initialized");
				});
			},
		});

		// Run Global (Fade & 3D) Animation
		function runAnimation(ctx) {
			let settings = ctx.getElementSettings();

			if (!settings || settings.tjn_animation === "none") return;

			if (ctx.isEdit && settings.tjn_enable_animation_editor !== "yes") return;

			let $el = ctx.$element;

			$el.css("transition", "none");

			// --- Breakpoint ---
			let matchMediaKey = "all";
			if (settings.fade_animation_breakpoint && breakpoints[settings.fade_animation_breakpoint]) {
				let bpValue = breakpoints[settings.fade_animation_breakpoint].value;
				matchMediaKey =
					settings.fade_breakpoint_min_max === "min"
						? "(min-width: " + bpValue + "px)"
						: "(max-width: " + bpValue + "px)";
			}

			// initial hidden state vs tween target vars ---
			let fromState = { autoAlpha: 0, willChange: "transform" };

			let tweenVars = {
				autoAlpha: 1,
				x: 0,
				y: 0,
				scale: 1,
				rotationX: 0,
				rotationY: 0,
				duration: settings.data_duration || 1.5,
				delay: settings.delay || 0,
				ease: settings.ease || "power2.out",
				force3D: false,
				transformOrigin: "center center",
			};

			// --- FADE ---
			if (settings.tjn_animation === "fade") {
				let offset = settings.fade_offset || 50;
				switch (settings.tjn_fade_from) {
					case "top":
						fromState.y = -offset;
						break;
					case "bottom":
						fromState.y = offset;
						break;
					case "left":
						fromState.x = -offset;
						break;
					case "right":
						fromState.x = offset;
						break;
					case "scale":
						fromState.scale = settings.tjn_a_scale || 0.7;
						break;
				}
			}

			// --- MOVE ---
			if (settings.tjn_animation === "move") {
				tweenVars.force3D = true;
				tweenVars.transformOrigin = settings.tjn_a_transform_origin || "top center";

				if (settings.tjn_a_rotation_di === "x") {
					fromState.rotationX = settings.tjn_a_rotation || -80;
				} else {
					fromState.rotationY = settings.tjn_a_rotation || -80;
				}

				gsap.set($el.parent(), { perspective: 400 });
			}

			// --- Kill previous tweens (important for editor) ---
			gsap.killTweensOf($el[0]);

			// --- Set initial hidden state immediately (no flash) ---
			gsap.set($el[0], { autoAlpha: 0 });

			// --- Build the animate function ---
			function animate() {
				if (settings.tjn_on_scroll) {
					ScrollTrigger.create({
						trigger: $el[0],
						start: "top 85%",
						once: true,
						markers: settings.tjn_show_markers === "yes",
						invalidateOnRefresh: true,
						onEnter: function () {
							// delay is now relative to scroll entry, not page load
							gsap.fromTo($el[0], fromState, tweenVars);
						},
					});
				} else {
					// No scroll — animate immediately (delay from load is intentional here)
					gsap.fromTo($el[0], fromState, tweenVars);
				}
			}

			// --- Apply with or without media query ---
			if (matchMediaKey === "all") {
				animate();
			} else {
				_gsap_mm.add(matchMediaKey, () => {
					animate();
				});
			}

			// --- Editor refresh ---
			if (ctx.isEdit) {
				setTimeout(() => ScrollTrigger.refresh(), 50);
			}
		}

		// Text Animation Initialize
		function runTextAnimation(ctx) {
			let settings = ctx.getElementSettings();

			if (!settings || settings.tjn_text_animation === "none") return;

			if (ctx.isEdit && settings.tjn_text_animation_editor !== "yes") return;

			let $el = ctx.$element;

			$el.css("transition", "none");

			// Get real text element safely
			let element = $el.find(".elementor-widget-container").children().last();
			if (!element.length) {
				element = $el;
			}

			// Breakpoint logic
			let matchMediaKey = "all";

			if (
				settings.text_animation_breakpoint &&
				elementorFrontend.config.responsive.activeBreakpoints[settings.text_animation_breakpoint]
			) {
				let bp = elementorFrontend.config.responsive.activeBreakpoints[settings.text_animation_breakpoint].value;

				matchMediaKey = settings.text_breakpoint_min_max === "min" ? `(min-width: ${bp}px)` : `(max-width: ${bp}px)`;
			}

			function run() {
				switch (settings.tjn_text_animation) {
					case "char":
					case "word":
						runCharWord(ctx, element, settings);
						break;

					case "text_move":
						runTextMove(ctx, element, settings);
						break;

					case "text_reveal":
						runTextReveal(ctx, element, settings);
						break;

					case "text_spin":
						runTextSpin(ctx, element, settings);
						break;

					case "text_invert":
						runTextInvert(ctx, element, settings);
						break;
				}
			}

			if (matchMediaKey === "all") {
				run();
			} else {
				_gsap_mm.add(matchMediaKey, () => {
					run();
				});
			}
		}

		// Char & Word
		function runCharWord(ctx, element, settings) {
			// HIDE ENTIRE ELEMENT IMMEDIATELY
			gsap.set(element, {
				autoAlpha: 0,
			});

			let split = new SplitText(element[0], {
				type: "chars, words",
				charsClass: "char",
				wordsClass: "word",
			});

			let targets = settings.tjn_text_animation === "word" ? split.words : split.chars;

			let initialX = settings.text_translate_x || 0;
			let initialY = settings.text_translate_y || 0;

			// Set targets hidden immediately — before parent becomes visible
			gsap.set(targets, { autoAlpha: 0, x: initialX, y: initialY });

			// SHOW ELEMENT AGAIN
			gsap.set(element, {
				autoAlpha: 1,
			});

			let tween;

			if (settings.text_on_scroll === "yes") {
				// Use onEnter so delay is relative to scroll entry, not page load
				let st = ScrollTrigger.create({
					trigger: element[0],
					start: settings.spin_text_start || "top 85%",
					once: true,
					markers: settings.tjn_text_show_markers === "yes",
					onEnter: function () {
						tween = gsap.to(targets, {
							autoAlpha: 1,
							x: 0,
							y: 0,
							duration: settings.text_duration || 1,
							delay: settings.text_delay || 0, // ← now relative to scroll entry
							stagger: settings.text_stagger || 0.02,
							ease: settings.ease || "power2.out",
						});
					},
				});

				ctx.onDestroy(() => {
					st.kill();
					if (tween) tween.kill();
					split.revert();
				});
			} else {
				tween = gsap.to(targets, {
					autoAlpha: 1,
					x: 0,
					y: 0,
					duration: settings.text_duration || 1,
					delay: settings.text_delay || 0,
					stagger: settings.text_stagger || 0.02,
					ease: settings.ease || "power2.out",
				});

				ctx.onDestroy(() => {
					if (tween) tween.kill();
					split.revert();
				});
			}
		}

		// Text Move
		function runTextMove(ctx, element, settings) {
			// Hide element BEFORE SplitText
			gsap.set(element, {
				autoAlpha: 0,
			});

			let split = new SplitText(element[0], {
				type: "lines",
				linesClass: "line",
			});

			// Show element after split
			gsap.set(element, {
				autoAlpha: 1,
			});

			gsap.set(element[0], { perspective: 400 });

			// Set lines hidden immediately with their initial rotation
			let initialRotation = settings.text_rotation || -80;
			let initialState = {
				autoAlpha: 0,
				force3D: true,
				transformOrigin: settings.text_transform_origin || "top center",
			};
			if (settings.text_rotation_di === "x") {
				initialState.rotationX = initialRotation;
			} else {
				initialState.rotationY = initialRotation;
			}
			gsap.set(split.lines, initialState);

			let tlConfig = {};
			if (settings.text_on_scroll === "yes") {
				tlConfig.scrollTrigger = {
					trigger: element[0],
					start: settings.spin_text_start || "top 85%",
					once: true,
					markers: settings.tjn_text_show_markers === "yes",
				};
			}

			let tl = gsap.timeline(tlConfig);

			// Now gsap.to() instead of gsap.from() since we set initial state above
			tl.to(split.lines, {
				autoAlpha: 1,
				rotationX: 0,
				rotationY: 0,
				duration: settings.text_duration || 1,
				delay: settings.text_delay || 0,
				stagger: settings.text_stagger || 0.05,
				force3D: true,
				transformOrigin: settings.text_transform_origin || "top center",
				ease: settings.ease || "power2.out",
			});

			ctx.onDestroy(() => {
				split.revert();
				tl.kill(); // also kills attached ScrollTrigger
			});
		}

		// Text Reveal
		function runTextReveal(ctx, element, settings) {
			// HIDE ENTIRE ELEMENT IMMEDIATELY
			gsap.set(element, {
				autoAlpha: 0,
			});

			let split = new SplitText(element[0], {
				type: "lines,words,chars",
				charsClass: "char",
				wordsClass: "word",
				linesClass: "anim-reveal-line",
			});

			let initialY = settings.text_translate_y || 80;

			// Set chars hidden immediately
			gsap.set(split.chars, { autoAlpha: 0, y: initialY });

			// SHOW ELEMENT AGAIN
			gsap.set(element, {
				autoAlpha: 1,
			});

			let tween;

			if (settings.text_on_scroll === "yes") {
				// onEnter so delay is scroll-relative
				let st = ScrollTrigger.create({
					trigger: element[0],
					start: settings.spin_text_start || "top 85%",
					once: true,
					markers: settings.tjn_text_show_markers === "yes",
					onEnter: function () {
						tween = gsap.to(split.chars, {
							autoAlpha: 1,
							y: 0,
							duration: settings.text_duration || 1,
							delay: settings.text_delay || 0,
							stagger: settings.text_stagger || 0.02,
							ease: settings.ease || "circ.out",
						});
					},
				});

				ctx.onDestroy(() => {
					st.kill();
					if (tween) tween.kill();
					split.revert();
				});
			} else {
				tween = gsap.to(split.chars, {
					autoAlpha: 1,
					y: 0,
					duration: settings.text_duration || 1,
					delay: settings.text_delay || 0,
					stagger: settings.text_stagger || 0.02,
					ease: settings.ease || "circ.out",
				});

				ctx.onDestroy(() => {
					if (tween) tween.kill();
					split.revert();
				});
			}
		}

		// Text Invert
		function runTextInvert(ctx, element, settings) {
			let split = new SplitText(element[0], {
				type: "lines,words,chars",
				charsClass: "char",
				wordsClass: "word",
				linesClass: "split-line",
			});

			// Initial state
			gsap.set(split.chars, {
				opacity: 0.3,
				x: settings.text_translate_x || -7,
				willChange: "transform, opacity",
			});

			let tween = gsap.to(split.chars, {
				x: 0,
				y: 0,
				opacity: 1,
				duration: settings.text_duration || 0.7,
				stagger: settings.text_stagger || 0.03,
				ease: settings.ease || "power2.out",

				scrollTrigger: {
					trigger: element[0],
					start: settings.spin_text_start || "top 90%",
					end: settings.spin_text_end || "top 60%",
					scrub: settings.spin_text_scrub === "yes" ? 1.2 : false,
					toggleActions: settings.spin_text_toggle_action || "play none none none",

					markers: settings.tjn_text_show_markers === "yes",
					once: true,
				},
			});

			ctx.onDestroy(() => {
				tween.kill();

				if (split) {
					split.revert();
				}
			});
		}

		// Text Spin
		function runTextSpin(ctx, element, settings) {
			let original = element;

			original.parent().css({
				position: "relative",
				display: "inline-block",
			});

			let clone = original.clone();

			clone.addClass("duplicate-text");
			original.after(clone);

			let originalSplit = SplitText.create(original[0], { type: "chars" });
			let cloneSplit = SplitText.create(clone[0], { type: "chars" });

			gsap.set(cloneSplit.chars, {
				opacity: 0,
				rotationX: -90,
				transformOrigin: settings.text_transform_origin || "50% 50% -20",
			});

			let tl = gsap.timeline();

			tl.to(originalSplit.chars, {
				rotationX: 90,
				transformOrigin: "50% 50% -20",
				opacity: 0,
				stagger: 0.03,
				duration: 0.4,
				ease: "power2.out",
			});

			tl.to(
				cloneSplit.chars,
				{
					opacity: 1,
					rotationX: 0,
					stagger: 0.03,
					duration: 0.4,
					ease: "power2.out",
				},
				0
			);

			let st; // ← store ScrollTrigger instance

			if (settings.text_on_scroll === "yes") {
				st = ScrollTrigger.create({
					trigger: element[0],
					start: settings.spin_text_start || "top 85%",
					end: settings.spin_text_end || "bottom 20%",
					scrub: settings.spin_text_scrub === "yes",
					toggleActions: settings.spin_text_toggle_action || "play none none reverse",
					animation: tl,
					markers: settings.tjn_text_show_markers === "yes",
				});
			}

			ctx.onDestroy(() => {
				if (st) st.kill(); // ←  kill ScrollTrigger separately
				originalSplit.revert();
				cloneSplit.revert();
				clone.remove();
				tl.kill();
			});
		}

		elementorFrontend.hooks.addAction("frontend/element_ready/global", function ($scope) {
			elementorFrontend.elementsHandler.addHandler(AnimationHandler, {
				$element: $scope,
			});
		});
	});
})(jQuery);

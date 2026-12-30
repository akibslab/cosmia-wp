(function ($) {
	"use strict";

	////////////////////////////////////////////////////
	// Data Bg JS
	$("[data-bg-image]").each(function () {
		$(this).css("background-image", "url(" + $(this).attr("data-bg-image") + ")");
	});

	////////////////////////////////////////////////////
	// Nice Select
	$(
		".tjn-select, .tjn_post_details_content select, .tjn_sidebar_widget select, .tjn_footer_widget select"
	).niceSelect();

	////////////////////////////////////////////////////
	// Mobile Menu
	if ($(".tjn-wp-main-menu").length && $(".tjn-wp-mobile-menu").length) {
		let navContent = document.querySelector(".tjn-wp-main-menu").innerHTML;
		let mobileNavContainer = document.querySelector(".tjn-wp-mobile-menu");
		mobileNavContainer.innerHTML = navContent;
	}

	////////////////////////////////////////////////////
	// Header Sticky
	if ($(".tjn-wp-header.header-sticky").length) {
		$(".tjn-wp-header.header-sticky")
			.clone()
			.insertAfter(".tjn-wp-header.header-sticky")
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
		if ($(".tjn-wp-header").length) {
			stickyMenu($(".header-sticky"), "sticky");
		}
	});

	////////////////////////////////////////////////////
	// Offcanvas dropdown toggler
	if ($(".tjn-wp-mobile-menu .main-menu_list").length) {
		let dropdownAnchor = $(
			".tjn-wp-mobile-menu .main-menu_list .has-dropdown > a, .tjn-wp-mobile-menu .main-menu_list .menu-item-has-children > a"
		);
		dropdownAnchor.each(function () {
			let self = $(this);
			let toggleBtn = document.createElement("BUTTON");
			toggleBtn.setAttribute("aria-label", "dropdown toggler");
			toggleBtn.innerHTML = "<i class='tjni-t-angle-down'></i>";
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
	if ($(".tjn-wp-offcanvas").length) {
		$(".tjn-wp-offcanvas-toggle").on("click", function () {
			$("body").addClass("overflow-hidden");
			$(".tjn-wp-offcanvas").addClass("opened");
			$(".tjn-wp-offcanvas-overlay").addClass("opened");
		});

		$(".tjn-wp-offcanvas-close").on("click", function () {
			$("body").removeClass("overflow-hidden");
			$(".tjn-wp-offcanvas").removeClass("opened");
			$(".tjn-wp-offcanvas-overlay").removeClass("opened");
		});
		$(".tjn-wp-offcanvas-overlay").on("click", function () {
			$("body").removeClass("overflow-hidden");
			$(".tjn-wp-offcanvas").removeClass("opened");
			$(this).removeClass("opened");
		});
	}
})(jQuery);

/**
 * Admin JS
 */
jQuery(document).ready(function ($) {
	"use strict";
	var ajaxurl = tjn_cosmia_admin_vars.ajaxurl;
	var redirect_deactivate = tjn_cosmia_admin_vars.redirect_deactivate;
	var redirect_activate = tjn_cosmia_admin_vars.redirect_activate;

	/*--------------------------------------------------------------
	 * Handle License Activation
	 * ------------------------------------------------------------*/
	$(document).on("submit", "#cosmia-license-form", function (e) {
		e.preventDefault();

		const $form = $(this);
		const messageBox = $("#cosmia-form-messages");
		const code = $form.find("#cosmia_license_code").val();
		const email = $form.find("#cosmia_license_email").val();
		const nonce = $("#envato_api_nonce_field").val();

		messageBox.removeClass("error success").html("<p>Verifying license...</p>");
		// $form.find("button").prop("disabled", true);

		$.ajax({
			url: ajaxurl,
			type: "POST",
			dataType: "json",
			data: {
				action: "cosmia_purchase_verify",
				cosmia_license_code: code,
				cosmia_license_email: email,
				nonce: nonce,
			},
			success: function (response) {
				if (response.success) {
					messageBox.addClass("success").html(response.data.message);
					// setTimeout(() => {
					// 	window.location.href = redirect_activate;
					// }, 1200);
					setTimeout(() => location.reload(), 1000); // small delay to show message
				} else {
					messageBox.addClass("error").html(response.data.message || "Activation failed.");
				}
			},
			error: function (xhr, status, error) {
				console.error("AJAX Error:", status, error, xhr.responseText);
				messageBox.addClass("error").html("Server error. Please try again.");
			},
			complete: function () {
				$form.find("button").prop("disabled", false);
			},
		});
	});

	/*--------------------------------------------------------------
	 * Handle License Deactivation
	 * ------------------------------------------------------------*/
	$(document).on("submit", "#cosmia-deactivation-form", function (e) {
		e.preventDefault();

		const form = $(this);
		const messageBox = $("#cosmia-form-messages");

		messageBox.removeClass("error success").text("Deactivating...");
		// form.find("button").prop("disabled", true);

		$.ajax({
			url: ajaxurl,
			method: "POST",
			data: form.serialize(), // sends action + nonce
			dataType: "json",
			success: function (response) {
				if (response.success) {
					messageBox.addClass("success").text(response.data.message);
					setTimeout(() => {
						window.location.href = redirect_deactivate;
					}, 1200);
				} else {
					messageBox.addClass("error").text(response.data.message || "Deactivation failed.");
				}
			},
			error: function (xhr, status, error) {
				console.error("AJAX Error:", status, error, xhr.responseText);
				messageBox.addClass("error").text("Server error. Please try again.");
			},
			complete: function () {
				form.find("button").prop("disabled", false);
			},
		});
	});

	// Video Popup
	if ($(".tjn-popup-video").length > 0) {
		$(".tjn-popup-video").magnificPopup({
			type: "iframe",
		});
	}
});

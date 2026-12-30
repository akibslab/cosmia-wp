/**
 * Admin JS
 */
jQuery(document).ready(function ($) {
	"use strict";

	var ajaxurl = tjn_admin_vars.ajaxurl;
	var nonce = tjn_admin_vars.nonce;

	/*--------------------------------------------------------------
	 * Feedback
	 * ------------------------------------------------------------*/
	$("#tjn-feedback-submit").on("click", function (e) {
		e.preventDefault();

		var $button = $(this);
		var button_text = $button.text();
		var form_messages = $("#form-messages");
		var email = $("#tjn_feedback_email").val();
		var email_subject = $("#tjn_feedback_subject").val();
		var message = $("#tjn_feedback_message").val();
		var feedback_nonce = $("#tjn_feedback_nonce").val();

		if (!email) {
			form_messages.html('<span class="error">Please provide email address.</span>');
		} else if (!email_subject) {
			form_messages.html('<span class="error">Please select subject.</span>');
		} else if (!message) {
			form_messages.html('<span class="error">Please enter message.</span>');
		} else {
			form_messages.html("");

			jQuery.ajax({
				type: "POST",
				dataType: "json",
				url: ajaxurl,
				data: {
					action: "tjn_cosmia_feedback",
					email: email,
					subject: email_subject,
					message: message,
					feedback_nonce: feedback_nonce,
				},
				beforeSend: function () {
					$button.addClass("updating-message");
				},
				complete: function () {
					$button.removeClass("updating-message");
				},
				success: function (response) {
					if (response.success) {
						document.getElementById("admin-tjn-form").reset();
						form_messages.html('<span class="success">' + response.msg + "</span>");
					} else {
						form_messages.html('<span class="error">' + response.msg + "</span>");
					}

					setTimeout(function () {
						form_messages.html("");
					}, 2500);
				},
				error: function (errorThrown) {},
			});
		}
	});
});

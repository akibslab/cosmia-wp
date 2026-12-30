(function ($, window, document) {
	// Run only inside Elementor Editor
	$(window).on("elementor:init", function () {
		// Play animation toggle on widget activation
		elementor.channels.editor.on("tjn:editor:play_animation", function (n, t) {
			n.$el.parent().find(".elementor-control-tjn_enable_animation_editor .elementor-switch-input").trigger("change");
			n.$el.parent().find(".elementor-control-tjn_img_animation_editor .elementor-switch-input").trigger("change");
			n.$el.parent().find(".elementor-control-tjn_text_animation_editor .elementor-switch-input").trigger("change");
		});
	});
})(jQuery, window, document);

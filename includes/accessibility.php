<?php
/**
 * Accessibility Fixes:
 * Ensures Popup Maker ARIA dialogs (role="dialog") always have an accessible name
 * (aria-label) when the Popup Maker title field is intentionally left blank.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_footer', 'gxp_core_pum_dialog_accessible_names', 999 );
function gxp_core_pum_dialog_accessible_names() {
	?>
	<script>
	(function() {
		var labelDialogs = function() {
			var dialogs = document.querySelectorAll('.pum-overlay[role="dialog"]:not([aria-label]):not([aria-labelledby])');
			for (var i = 0; i < dialogs.length; i++) {
				var el = dialogs[i];
				var label = '';
				var heading = el.querySelector('.pum-title, .pum-content h1, .pum-content h2, .pum-content h3, .pum-content h4, .mailpoet_heading');
				if (heading && heading.textContent) {
					label = heading.textContent.replace(/\s+/g, ' ').trim();
				}
				if (!label && el.dataset && el.dataset.popmake) {
					try {
						var cfg = JSON.parse(el.dataset.popmake);
						if (cfg && cfg.slug) {
							label = cfg.slug.replace(/[-_]+/g, ' ').replace(/\b\w/g, function(c) { return c.toUpperCase(); });
						}
					} catch (e) {}
				}
				el.setAttribute('aria-label', label || 'Dialog');
			}
		};
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', labelDialogs);
		} else {
			labelDialogs();
		}
	})();
	</script>
	<?php
}

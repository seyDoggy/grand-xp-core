# GEMINI.md — Grand-XP Core Functionality

Repository-specific guidelines for `grand-xp-core`, the theme-independent WordPress functionality plugin for **Grand Experiences** (`grand-experiences.com`).

## Architecture & Guardrails

- **Flat procedural plugin:** Keep the plugin lightweight with zero build steps, no Composer/npm dependencies, and no unnecessary OOP/namespaces. Organize features as single-responsibility files in `includes/*.php`, loaded explicitly via `require_once GXP_CORE_DIR . 'includes/...'` in `grand-xp-core.php`.
- **Direct-access guard:** Every PHP file in the plugin must begin (after its file docblock) with:
  ```php
  if ( ! defined( 'ABSPATH' ) ) {
  	exit;
  }
  ```
- **Preserve cross-theme & database contracts:** Do NOT rename or change semantics of the following without an explicit migration plan:
  - Theme-consumed helper functions: `gxp_core_get_current_id()`, `gxp_core_should_show_header_cta()`, `gxp_core_get_header_cta_config()`.
  - Shortcode tags: `[fareharbor]`, `[lightframe]`, `[fa]`, `[copyright]`, `[safe_email]`.
  - Taxonomy slug: `page_section`.
  - Post meta keys: `ge_show_title`, `ge_hide_header_cta`, `ge_header_cta_url`, `fh_item_id`, `fh_flow_id`, `fh_cta_text`.
  - CSS class hooks: `.ge-product-header`, `.hide-on-desktop`, `.hide-on-mobile`, `.ge-admin-view`, `.ge-hidden-value`, `.ge-input-{key}`.

## Coding Conventions

### PHP (WPCS-Aligned)
- **Naming:** Prefix all PHP functions and custom admin actions with `gxp_core_` (`snake_case`). Prefix constants with `GXP_CORE_` (`UPPER_SNAKE_CASE`).
- **Hook registration:** Place `add_action()`, `add_filter()`, and `add_shortcode()` immediately above their named callback function. Avoid anonymous closures for hooks.
- **Formatting:**
  - Use **tabs** (`\t`) for indentation and LF line endings.
  - Use K&R braces, WordPress inner-parenthesis spacing (`if ( ! empty( $var ) )`), and classic `array( ... )` syntax with aligned `=>` arrows and trailing commas on multiline arrays.
  - Use Yoda conditions (`'page' !== $post_type`) and strict comparisons (`===`, `!==`, `in_array( ..., true )`).
- **Docblocks:** Include a concise `/** ... */` header comment at the top of every `includes/*.php` file and on shared helper functions.
- **Security & escaping:**
  - Always unslash and sanitize superglobals (`wp_unslash()` + `sanitize_text_field()`, `sanitize_key()`, `sanitize_email()`, `absint()`).
  - Always escape output (`esc_url()`, `esc_attr()`, `esc_html()`, `esc_js()`, `rawurlencode()`, `wp_json_encode()`). For unquoted numeric JS values (such as FareHarbor item/flow IDs), coerce with `absint()`.
  - Guard admin actions and meta saves with capability checks (`current_user_can()`) and nonce verification (`wp_verify_nonce()`).

### JavaScript, CSS & Performance
- **Frontend JS:** Prefer small, dependency-free ES5-compatible inline IIFEs (`(function() { ... })();`) in `wp_footer` using `camelCase` identifiers and plain `<script>` tags. Never introduce frontend jQuery dependencies.
- **Third-party embeds:** Lazy-load external scripts (e.g., FareHarbor API v1) on first user interaction (`scroll`, `mousemove`, `touchstart`, `keydown` with `{passive: true, once: true}`).
- **Stylesheets & Block Editor:** Enqueue assets with explicit version strings (`GXP_CORE_VERSION` for local assets once added, or exact library versions for CDN assets). When editor iframe styling is needed, hook `enqueue_block_assets` with an `is_admin()` guard.
- **CSS deferral:** Manage non-critical stylesheet deferral centrally via `$defer_handles` in `includes/performance.php` rather than ad-hoc tag filters.

## Versioning & Documentation Rules

- Whenever plugin behavior changes for a release, bump the version **in both places** inside `grand-xp-core.php` so they never drift:
  1. Plugin header `Version:` line
  2. `define( 'GXP_CORE_VERSION', 'X.Y.Z' );`
- Follow semantic versioning consistent with git history (`v1.0.x` for fixes/enhancements, `v1.x.0` for new features/modules).
- When adding, removing, or significantly changing a module, update both `readme.md` (Included Modules list) and the `Description:` header in `grand-xp-core.php`.

## Verification Checklist

Before finalizing any change:
1. **PHP syntax check (required):** Run `php -l` on every plugin and test PHP file:
   ```bash
   for f in grand-xp-core.php includes/*.php tests/*.php; do php -l "$f"; done
   ```
2. **Zero-dependency CLI test suite (required):** Execute the standalone assertion suite (no Composer/vendor needed):
   ```bash
   php -d zend.assertions=1 tests/run-tests.php
   ```
3. **JSON-LD validation (when editing `includes/schema.php`):** Verify the `$schema` array encodes cleanly to valid JSON with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE` and matches Schema.org types/properties.
4. **Formatting & diff check:** Confirm tabs (no leading spaces), `ABSPATH` guards, synchronized version numbers, and clean `git diff`.

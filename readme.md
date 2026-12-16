# Grand-XP Core Functionality

Theme-independent site functionality plugin for **Grand Experiences** (`grand-experiences.com`).

Keeping these features in a plugin ensures your admin workflows, shortcodes, and SEO schema remain intact across theme updates or theme switches.

## Included Modules

- **`includes/admin-sections.php`** — Registers the hierarchical `page_section` taxonomy for Pages (with Block Editor + Quick/Bulk Edit support) and adds the "Show All Sections" filter dropdown on the All Pages screen.
- **`includes/quick-bulk-edit.php`** — Registers REST-enabled post meta, admin columns, Quick Edit, and Bulk Edit for `ge_show_title`, `fh_item_id`, `fh_flow_id`, `fh_cta_text`, `ge_header_cta_url`, and `ge_hide_header_cta`.
- **`includes/duplicate-post.php`** — Adds a "Duplicate" row action to Posts and Pages (copies content, taxonomies including Page Sections, and post meta cleanly as a draft).
- **`includes/fareharbor.php`** — Lazy-loads the FareHarbor v1 embed script on first user interaction, registers `[fareharbor]` and `[lightframe]` shortcodes, and provides per-page Header CTA resolution helpers (supporting custom URLs via `ge_header_cta_url` as well as FareHarbor items/flows).
- **`includes/font-awesome.php`** — Enqueues Font Awesome 6.5.1 (frontend + Block Editor iframe) and provides the `[fa]` shortcode.
- **`includes/schema.php`** — Outputs LocalBusiness (`SportsActivityLocation`) JSON-LD schema in `<head>`.
- **`includes/shortcodes.php`** — Provides `[copyright]` and `[safe_email address="..."]`.
- **`includes/performance.php`** — Disables MailPoet's frontend Google Fonts, defers non-critical plugin & Font Awesome CSS asynchronously, and auto-preloads above-the-fold `.ge-product-header` / Cover hero images with `fetchpriority="high"`.
- **`includes/accessibility.php`** — Automatically assigns accessible `aria-label` names to untitled Popup Maker `role="dialog"` modals.

## Header CTA Custom Fields

Per-page Header CTA resolution (`gxp_core_get_header_cta_config()`) evaluates post meta in the following precedence order:

1. **`ge_header_cta_url`** — Sets a custom link destination (relative path such as `/schools-and-groups/` or absolute `https://` URL) and returns an empty `onclick` handler so the button bypasses the FareHarbor Lightframe. Takes precedence over `fh_item_id`, `fh_flow_id`, and `ge_hide_header_cta`.
2. **`fh_item_id`** — Opens the specified FareHarbor item in Lightframe (defaults label to `"Book This Trip"`).
3. **`fh_flow_id`** — Opens the specified FareHarbor flow in Lightframe.
4. **Default fallback** — Opens FareHarbor flow `1495255` with label `"Book Your Adventure"`, unless `ge_hide_header_cta` is truthy.

Use **`fh_cta_text`** to override the button label for any of the modes above. All fields are editable from the Pages/Posts list via **Quick Edit** and **Bulk Edit**.

## Installation

1. Upload `grand-xp-core.zip` in **Plugins → Add New → Upload Plugin** (or copy `grand-xp-core/` into `wp-content/plugins/`).
2. Activate **Grand-XP Core Functionality**.
3. Activate the **Grand-XP Theme** block theme in **Appearance → Themes**.

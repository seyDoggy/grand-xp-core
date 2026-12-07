# Grand-XP Core Functionality

Theme-independent site functionality plugin for **Grand Experiences** (`grand-experiences.com`).

Keeping these features in a plugin ensures your admin workflows, shortcodes, and SEO schema remain intact across theme updates or theme switches.

## Included Modules

- **`includes/admin-sections.php`** — Registers the hierarchical `page_section` taxonomy for Pages (with Block Editor + Quick/Bulk Edit support) and adds the "Show All Sections" filter dropdown on the All Pages screen.
- **`includes/quick-bulk-edit.php`** — Registers REST-enabled post meta, admin columns, Quick Edit, and Bulk Edit for `ge_show_title`, `fh_item_id`, `fh_flow_id`, `fh_cta_text`, and `ge_hide_header_cta`.
- **`includes/duplicate-post.php`** — Adds a "Duplicate" row action to Posts and Pages (copies content, taxonomies including Page Sections, and post meta cleanly as a draft).
- **`includes/fareharbor.php`** — Lazy-loads the FareHarbor v1 embed script on first user interaction, registers `[fareharbor]` and `[lightframe]` shortcodes, and provides CTA resolution helpers for the theme.
- **`includes/font-awesome.php`** — Enqueues Font Awesome 6.5.1 (frontend + Block Editor iframe) and provides the `[fa]` shortcode.
- **`includes/schema.php`** — Outputs LocalBusiness (`SportsActivityLocation`) JSON-LD schema in `<head>`.
- **`includes/shortcodes.php`** — Provides `[copyright]` and `[safe_email address="..."]`.
- **`includes/performance.php`** — Disables MailPoet's frontend Google Fonts, defers non-critical plugin & Font Awesome CSS asynchronously, and auto-preloads above-the-fold `.ge-product-header` / Cover hero images with `fetchpriority="high"`.
- **`includes/accessibility.php`** — Automatically assigns accessible `aria-label` names to untitled Popup Maker `role="dialog"` modals.

## Installation

1. Upload `grand-xp-core.zip` in **Plugins → Add New → Upload Plugin** (or copy `grand-xp-core/` into `wp-content/plugins/`).
2. Activate **Grand-XP Core Functionality**.
3. Activate the **Grand-XP Theme** block theme in **Appearance → Themes**.

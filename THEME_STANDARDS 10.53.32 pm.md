# Feedingback theme – standards and best practices

This document describes how the theme is built so it stays **stable, scalable, and maintainable**. Follow it when changing or extending the theme.

---

## 1. Coding standards and clean logic

- **WordPress Coding Standards**  
  Follow [WordPress PHP](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/), [JavaScript](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/), [CSS](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/), and [HTML](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/html/) standards. They improve maintainability and compatibility with plugins and core.

- **Theme setup in `functions.php` (or included files)**  
  Register menus, thumbnails, HTML5 support, etc. in a function hooked to `after_setup_theme`. Do not scatter setup across templates.

- **Enqueue assets properly**  
  Use `wp_enqueue_scripts` / `wp_enqueue_style` (and `wp_enqueue_script` / `wp_enqueue_style` inside that hook). Do not hard-code `<script>` or `<link>` in templates.

- **Template hierarchy**  
  Prefer specific templates (`single-{post_type}.php`, `category-{slug}.php`, etc.) over one big `index.php` full of conditionals.

- **No business logic in templates**  
  Templates should focus on **markup and minimal view logic**. Move heavy logic (queries, URL building, data shaping) into:
  - **`inc/theme-helpers.php`** – functions used by templates (e.g. `feedingback_get_portfolio_project_data()`, `feedingback_get_adjacent_portfolio_posts()`).
  - **`functions.php`** or other included PHP – registration, hooks, filters.

---

## 2. theme.json, blocks, and patterns

- **theme.json**  
  The theme uses **`theme.json`** as the central place for:
  - Color palette, typography scale, spacing, layout widths.
  - Block editor settings so the editor aligns with the front-end design.

- **Design consistency**  
  Limit or lock block options where it makes sense so editors don’t break the design system.

- **Block patterns**  
  Prefer block patterns (and, if needed, custom blocks or ACF blocks) for reusable section layouts instead of hard-coded HTML in templates. This keeps the theme easier to maintain.

---

## 3. Design and UX

- **Clarity**  
  Logo links to the homepage; navigation is clear; layout is consistent across templates.

- **Accessible copy**  
  Use descriptive link and button text (avoid “click here”). Keep links visually distinct (e.g. underlines, clear hover states).

- **Accessibility**  
  Respect minimum font sizes, readable line-height, and sufficient color contrast (e.g. WebAIM contrast checker). The palette in `theme.json` and `style.css` is chosen with contrast in mind.

- **Responsive, mobile-first**  
  Layout is responsive. Use theme.json spacing and layout settings where possible; avoid ad-hoc CSS for layout when a standard approach fits.

---

## 4. Performance, security, and scalability

- **Lean theme**  
  Do not bundle page-builder-style logic or large JS frameworks unless necessary.

- **Conditional enqueue**  
  Only enqueue scripts and styles on templates that need them (e.g. filters on front page, lightbox on single portfolio). See `custom_theme_scripts()` in `functions.php`.

- **Escape output, sanitize input**  
  Use `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses()` (or `wp_kses_post()`) for output. Sanitize and validate all inputs (e.g. `sanitize_text_field()`, `absint()`). Never output raw `$_GET`/`$_POST` in templates.

- **Reuse markup**  
  Use **template parts** (e.g. `template-parts/portfolio-grid.php`, `template-parts/project-gallery.php`) and shared components instead of duplicating markup. This reduces bugs and simplifies future changes.

---

## 5. Content editors

- **Sensible defaults**  
  Provide a small set of clear default templates and a few well-defined patterns rather than many near-duplicates.

- **Custom fields**  
  Use custom fields (and ACF if present) only where they add real value. Avoid overloading the editor with options.

- **Limited exposed options**  
  Expose only options that fit the brand and design system so editors can’t easily break layouts or consistency.

---

## File layout (reference)

- **`functions.php`** – Setup, enqueue, CPT/taxonomy, customizer, AJAX. Includes `inc/theme-helpers.php` and `admin-footer-content.php`.
- **`inc/theme-helpers.php`** – Pure logic used by templates (portfolio data, adjacent posts, filter URLs, video embed).
- **`template-parts/`** – Reusable markup (portfolio grid, project gallery).
- **`theme.json`** – Design tokens and block editor config.
- **Templates** – Prefer markup + `get_template_part()` and helper calls; no heavy logic.

When adding features, keep logic in helpers or `functions.php`, keep templates thin, and keep escaping and sanitization consistent with this document.

---

## 6. SEO and AI / crawler optimisation

- **Canonical, meta, OG, Twitter:** Handled in `inc/seo-ai.php` (description, Open Graph, Twitter Card, canonical URL). No duplicate or conflicting meta in templates.
- **Structured data:** JSON-LD (WebSite on all pages, CreativeWork on single portfolio) gives search and AI clear semantics (name, description, date, author, image). Keep schema minimal and accurate.
- **Content:** Use the portfolio SEO meta box (title, description) so each project has a unique, indexable summary. Site tagline is used for the homepage.
- See **SEO-AI.md** for details and editor workflow.

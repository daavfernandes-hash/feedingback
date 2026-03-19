# SEO and AI / crawler optimisation

The theme includes built-in support for **search engines** and **AI/crawler** use (e.g. rich results, chatbots, summarisation). All logic lives in **`inc/seo-ai.php`**.

---

## What’s included

### Search engines

- **Canonical URL** – One canonical `<link>` per page (singular, front, home, category, tag, taxonomy, author, archive) to avoid duplicate-content issues.
- **Meta description** – Unique description per context (from SEO meta box on portfolio, excerpt or content elsewhere, site tagline on front).
- **Open Graph** – `og:title`, `og:description`, `og:url`, `og:type` (article vs website), `og:site_name`, `og:locale`, `og:image` + `og:image:alt` when a featured image exists.
- **Twitter Card** – `summary` or `summary_large_image` with title, description, and image so links look good when shared.

### AI / crawler friendly

- **JSON-LD structured data**
  - **WebSite** – On every page: site name, URL, description. Helps search and AI understand the site.
  - **CreativeWork** – On single portfolio projects: name, description, url, image, dateCreated (year), author (Person with site name), genre (project type). Gives AI and search a clear “who, what, when, where” for each work.

Portfolio fields (year, type, SEO title/description) are used so project pages are easy to index and cite.

---

## Editor workflow

- **Portfolio:** Use the **SEO Settings** meta box (Meta Title, Meta Description, Focus Keywords). Title and description are used in meta tags and in CreativeWork JSON-LD when set.
- **Site:** Set **Settings → General → Tagline**; it’s used for the homepage meta description and WebSite schema when no custom description is set.

---

## Technical notes

- Meta tags and JSON-LD are output in `wp_head` at priority 1 (after title).
- Canonical uses the same URL logic as Open Graph so they stay in sync.
- All output is escaped (`esc_attr`, `esc_url`); JSON-LD is built with `wp_json_encode()`.
- No extra HTTP requests or JS; everything is server-rendered in the HTML.

For more on theme structure, see **THEME_STANDARDS.md**.

# Local theme preview (with demo portfolio content)

## Option A — Full WordPress (Docker)

**Requirements:** [Docker Desktop](https://www.docker.com/products/docker-desktop/) (or Docker Engine + Compose) installed and running.

From this folder:

```bash
docker compose up -d
./scripts/preview-with-demo.sh
```

- **Site:** http://localhost:8080  
- **Admin:** http://localhost:8080/wp-admin/ — user `admin`, password `admin`  

The script installs WordPress once, activates **Feedingback**, and adds a few **portfolio** posts with categories, tags, years, and placeholder images (requires internet inside the container for picsum.photos).

To reset everything (including the database):

```bash
docker compose down -v
docker compose up -d
./scripts/preview-with-demo.sh
```

If you already have portfolio posts, the script skips seeding. Delete those posts in WP to seed again.

## Option B — Static HTML (no WordPress)

Open `preview.html` in a browser for a **layout-only** mock (not the real PHP templates or dynamic content).

## Other tools

You can instead copy this repo into `wp-content/themes/feedingback` on [Local WP](https://localwp.com/), MAMP, Laravel Valet, etc., then use **Tools → Import** or create portfolio items by hand.

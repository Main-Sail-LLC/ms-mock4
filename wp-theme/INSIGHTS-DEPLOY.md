# Insights (blog) — deploy & publishing notes

Added 2026-12-18. Theme-only change, plus one permalink setting.

## Deploy (staging first, then live)
1. Appearance → Themes → Add New → Upload Theme → `wp-theme/dist/main-sail.zip` → **Replace current with uploaded**.
2. Settings → Permalinks → **Custom Structure** = `/insights/%postname%/` → **Save Changes**.
   (Pages and the 11 marketing URLs are unaffected; only post URLs change. There were 0 published posts, so nothing to redirect.)
3. Purge the page cache (admin bar → **Delete Cache**).
4. Check: publish a short test post → `/insights/` lists it, "Insights" appears in the top nav,
   mobile menu and footer Quick Links, the post page clears the header (logged in and logged out),
   and Preview of a draft looks the same. Then move the test post to Trash → nav link disappears and `/insights/` 404s.

## How it behaves
- `/insights/` (and `/insights/page/N/`) is owned by the theme — no WP Page or Reading setting needed.
  Page 1 = newest post as a wide featured card + up to 9 cards; later pages = 9 cards.
- The Insights section and every nav/footer link appear automatically once **one** post is published.
- Byline is always "Main Sail"; author/category/tag/date archives redirect to `/insights/`; comments off;
  the public REST user list is hidden from logged-out visitors.
- Featured image optional (1600×900 recommended). Without one, cards show the branded teal panel and
  shares use `brand_assets/og-insights.jpg`.
- Excerpt optional: if written, it becomes the card summary and the dek under the post title;
  otherwise the card trims the post body.
- Yoast owns post titles/meta/share tags/sitemap; the theme prints the listing page's own head tags.
- RSS: `/insights/feed/` (alias of the main feed).

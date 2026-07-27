# Changelog

All notable changes to ZEJ Base are recorded here. Versions follow the `Version:` header in `style.css`, which is the single source of truth for the current release number.

Entries before the first Git commit are reconstructed from file modification timestamps on disk, since the theme was built for two months before it was placed under version control. They are dated to the day, not the minute, and grouped by what the timestamps show landing together.

## 1.0.0 (2026-07-12, first commit under version control)

Initial import into Git (`c99e406`). No functional changes from the code below; this is the point where the existing theme, as built through 2026-05-22, got a `.gitignore` and a repo.

### Built 2026-05-22

- `functions.php` entry point wiring all includes
- `header.php`, `footer.php`, `front-page.php` templates
- Admin panel: `includes/admin-menu.php` (General, Performance, Security, SEO, Schema, SMTP, Advanced tabs)
- `includes/settings.php` (defaults, sanitize/save)
- `includes/asset-builder.php` (CSS bundling, JS prep, cache busting)
- `includes/performance.php` (frontend cleanup toggles, lazy images, deferred JS)
- `includes/security.php` (headers, CSP modes, XML-RPC, login limiting, author enumeration)
- `includes/seo.php` (meta box, Open Graph, Twitter cards)
- `includes/schema.php` (JSON-LD schema output, per-page override)
- `includes/smtp.php` (mail delivery config, test email)
- `assets/css/base/global.css`
- `README.md`

### Built 2026-05-21 (scaffold)

- `style.css` theme header (`Version: 1.0.0` from the start)
- `theme.json`
- Base templates: `index.php`, `home.php`, `category.php`, `single.php`, `404.php`
- `assets/css/base/tokens.css`, `assets/css/base/fonts.css`, `assets/css/main.css`
- `assets/js/nav.js`
- `favicon.svg`, `screenshot.png`
- `includes/image-helpers.php` (auto alt text fallback)

## Security hardening (2026-07)

Before this open-source release the theme was put through an adversarial security audit. The findings were fixed and verified, and are disclosed here rather than hidden:

- JSON-LD output now escapes so a stored schema value cannot break out of its `<script>` tag.
- The SMTP password is never rendered back into the admin page, is stored with autoload off, and can be supplied through a `wp-config.php` constant instead of the database.
- Settings input is unslashed once at the entry point, so stored text no longer accumulates slashes on repeated saves.
- The port setting is no longer mistaken for a checkbox.
- Canonical and Open Graph URLs are derived from WordPress rather than the request host header.
- The security module's XML-RPC, REST, login-limiting, and author-enumeration controls were tightened, and the asset builder now degrades safely on read-only hosting.

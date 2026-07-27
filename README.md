# ZEJ Base

A classic (non-block) WordPress starter theme I built for my own client work, published here as open-source reference code.

It is the foundation every site I build starts on: a clean template hierarchy and design-token system, plus an admin panel that handles the infrastructure most sites bolt on with a stack of plugins.

## What it does

Everything is controlled from a single **ZEJ Base** admin screen, so a site's configuration lives in one place rather than hardcoded across template files:

- **SEO**: meta description, Open Graph, and Twitter card output, with a per-post override box. Derives canonical URLs from WordPress, not the request.
- **Schema**: JSON-LD output for the site, with a per-page override, escaped so stored values cannot break out of the script tag.
- **Security**: optional security headers and CSP modes, XML-RPC and pingback hardening, REST allow-listing, login-attempt limiting, and author-enumeration blocking.
- **Email**: optional SMTP delivery with a test-email button. The password is never rendered back into the page and can be set through a `wp-config.php` constant.
- **Performance**: a CSS/JS asset builder with optional minification, WordPress frontend cleanup toggles, lazy images, and deferred scripts.
- **Structure**: menu locations, a custom logo, an automatic alt-text fallback, and a design-token CSS system meant to be replaced per project.

## What it is not

- Not a block/full-site-editing theme. Templates and CSS stay in code.
- Not a page builder, and not a no-code system.
- Not a supported product. This is reference code, published as-is. There is no support channel and no upgrade guarantee.

Forms belong in a dedicated plugin. Full-page caching belongs at the host or CDN. This theme deliberately stays out of both.

## Using it

Copy the theme into `wp-content/themes/`, activate it, and configure a site from **ZEJ Base** in the admin. It is written to be forked per project: set your design tokens in `assets/css/base/tokens.css` first, then build templates on top.

## Security

The code was put through an adversarial audit before release; the findings were fixed and are disclosed in [CHANGELOG.md](CHANGELOG.md). If you find a vulnerability, please report it privately through the contact route on <https://zeeshanejaz.com/contact/> rather than opening a public issue.

## License

GNU General Public License v2 or later. See [LICENSE](LICENSE).

Built by [Muhammad Zeeshan Ejaz](https://zeeshanejaz.com).

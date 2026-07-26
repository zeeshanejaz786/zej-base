# ZEJ Base

ZEJ Base is a small, presentation-only classic WordPress starter theme. It is
the public foundation used to begin custom builds, not a paid theme product.

The repository has two clearly separated installable layers:

| You want | Install |
|---|---|
| A clean developer starter | `zej-base.zip` |
| The starter with a visual demo and patterns | `zej-base.zip`, then `zej-base-demo.zip` |

The parent stays deliberately quiet. The demo is a child theme, so removing
the sample design never means deleting PHP or untangling client code.

## Quick start

### Blank starter

1. Download `zej-base.zip` from a release.
2. In WordPress, go to `Appearance > Themes > Add New > Upload Theme`.
3. Upload the zip and activate **ZEJ Base**.
4. Set menus under `Appearance > Menus`.
5. Replace the tokens and presentation rules in `assets/css/main.css`.

### Demo and patterns

1. Install the parent theme first.
2. Upload and activate `zej-base-demo.zip`.
3. Leave the selected front page empty to see the bundled demo.
4. Add page content to replace the demo, or use the **ZEJ Base Demo** patterns
   from the block inserter.
5. Activate the parent theme again to remove the demo layer completely.

## What is included

- Standard classic-theme template hierarchy
- WordPress title, feed, thumbnail, logo, HTML5, and wide-alignment supports
- Accessible skip link and small-screen navigation
- Native comments, search, archives, pages, posts, and 404 handling
- A neutral `theme.json` token layer
- Visible focus states and reduced-motion support
- Context-safe output escaping
- Translation-ready strings
- A separate child theme with neutral landing-page patterns

## What is not included

ZEJ Base does not bundle SEO settings, schema editors, SMTP credentials,
security headers, code injection, login controls, analytics, forms, or
request-time asset caching. Those are operational plugin concerns, not theme
presentation.

This boundary is intentional. Switching a theme should never disable email,
security, metadata, or site operations.

## Developer workflow

```text
zej-base/
  assets/
    css/main.css
    js/navigation.js
  template-parts/
  variants/
    zej-base-demo/
      assets/css/demo.css
      patterns/
  tools/
  functions.php
  theme.json
  style.css
```

Run the local checks:

```powershell
composer install
composer check
powershell -ExecutionPolicy Bypass -File tools/check-public-surface.ps1
powershell -ExecutionPolicy Bypass -File tools/build-release.ps1
```

The release script uses explicit allowlists and produces two independently
installable zip files under `releases/`.

## Support and compatibility

The repository is shared as reusable source and proof of how the foundation is
built. It has no paid tier, license key, uptime promise, or guaranteed support
response.

- WordPress 6.6 or newer
- PHP 7.4 or newer
- Tested through WordPress 7.0

Bug reports and focused pull requests are welcome. See `CONTRIBUTING.md` and
`SECURITY.md` before opening an issue.

## License

ZEJ Base and the ZEJ Base Demo child theme are licensed under GPL v2 or later.
See `LICENSE`.

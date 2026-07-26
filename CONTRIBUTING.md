# Contributing

Thank you for helping improve ZEJ Base.

## Before opening a change

Keep the parent theme small and presentation-only. A proposal belongs
elsewhere if it changes site operations, stores credentials, injects arbitrary
code, performs SEO or security work, creates custom business data, or writes
runtime caches into the theme directory.

## Local checks

1. Use WordPress 6.6 or newer and PHP 7.4 or newer.
2. Run `composer install`.
3. Run `composer check`.
4. Run `tools/check-public-surface.ps1`.
5. Activate both the parent and demo child theme locally.
6. Check the home page, post index, single post, page, archive, search, 404,
   comments, menus, keyboard navigation, and reduced-motion behavior.

## Pull requests

- Keep one logical change per pull request.
- Explain the user-visible outcome.
- Add or update a check when fixing a defect.
- Do not include client content, credentials, build caches, generated archives,
  or backup files.
- Do not add automated external calls or telemetry.

By contributing, you agree that your contribution is licensed under GPL v2 or
later.

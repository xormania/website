# UXor Website Starter (`xormania/website`)

An editable, interactive Symfony 8.2 website starter built with [UXor](https://github.com/xormania/uxor) Toolkit
components, Turbo Drive navigation, Tailwind CSS v4 via SymfonyCasts TailwindBundle, and AssetMapper (no Node.js
build step required).

`xormania/uxor` is preinstalled in `require-dev` so developers and coding agents immediately have UXor's Mate recipe
catalog, setup CLI, and browser diagnostics.

## Requirements

- PHP `>=8.4`
- Composer `>=2.8.2`

## Create a project

Once published on Packagist:

```bash
composer create-project xormania/website my-site
cd my-site
composer serve
```

Or install directly from GitHub before Packagist publication:

```bash
composer create-project --repository='{"type":"vcs","url":"https://github.com/xormania/website"}' xormania/website my-site dev-main
cd my-site
composer serve
```

Open `http://127.0.0.1:8000` (or use `symfony serve` / FrankenPHP / Docker if preferred).

If you clone this repository directly instead of running `composer create-project`, run:

```bash
composer install
composer build
```

## What's included

- **Five cohesive pages**: Home (`/`), Features (`/features`), Pricing (`/pricing`), Help & FAQ (`/help`), and
  Contact (`/contact`), rendered through `src/Controller/SiteController.php` with an aligned sticky navbar and footer.
- **Interactive UXor 0.3.6 components**: `alert`, `avatar`, `badge`, `breadcrumb`, `button`, `card`, `checkbox`,
  `drawer`, `form-field`, `indicator`, `input`, `kbd`, `label`, `mobile-nav`, `modal`, `nav-menu`, `navbar`,
  `page-header`, `select`, `stat-card`, `table`, `tabs`, `textarea`, `theme`, `theme-toggle`, and `toast`.
- **Real interactivity out of the box**:
  - Turbo Drive navigation with smooth page transitions and themed progress bar.
  - Pre-paint light/dark theme switching (`assets/theme-init.js` + `<twig:ThemeToggle />`).
  - Keyboard-accessible WAI-ARIA `<twig:Tabs>` on Home and Pricing (Annual / Monthly toggle).
  - Global native `<dialog>` walkthrough `<twig:Modal>` reachable from the navbar on every page.
  - CSRF-protected, server-validated Contact form (HTTP 422 inline field errors, Pricing `?plan=` pre-selection,
    HTTP 303 redirect, and live Turbo Stream `<twig:Toast>` confirmation).
  - Dismissible `<twig:Alert>`, responsive `<twig:MobileNav>` drawer, and Turbo Back FAQ disclosure reset.
- **UXor development tooling (`xormania/uxor`)**: Symfony AI Mate catalog, `vendor/bin/uxor`, and
  `vendor/bin/uxor-browser`.

## Customize

- **Brand name**: change `site_name` in `config/packages/twig.yaml` (updates navbar, page titles, modal, and footer).
- **Pages & navigation**: `templates/site/` and `templates/site/_menu.html.twig`
- **Routes, forms & validation**: `src/Controller/SiteController.php`
- **Theme colors & tokens**: `assets/styles/uxor.css` and `assets/styles/app.css` (run `composer build` after edits)

## Add more UXor components

Search the bundled catalog with Mate or the UXor CLI:

```bash
vendor/bin/mate tools:call uxor_catalog --query=kbd --format=json
vendor/bin/uxor catalog --query=date-picker --format=json
```

Install any additional recipe from the UXor kit and rebuild icons and styles:

```bash
php bin/console ux:install date-picker --kit=https://github.com/xormania/uxor:0.3.6
composer build
```

Run `vendor/bin/uxor setup` to configure optional editor/agent integrations (`--client=codex` or `--client=claude`),
and `vendor/bin/uxor-browser http://127.0.0.1:8000/` to inspect console errors, failed requests, and profiler tokens.

## License

MIT. See [LICENSE](LICENSE) and [NOTICE](NOTICE).

# Nuqd — GCC Crypto Platform (WordPress theme)

A one-page **classic WordPress theme** for **Nuqd**, the Gulf's everything-money platform: crypto, tokenized stocks, tokenized real estate, and the NUQD startup coin. Arabic-first positioning, six GCC currencies, dual custodial + self-custody wallet story.

> Marketing/preview site. Nothing here is financial advice; NUQD is a utility token and the products described are a fictional preview build.

![Nuqd](assets/logo.svg)

## What's inside

Standard classic-theme structure — no page builder, no database content required. The whole landing page renders from the theme templates:

```
nuqd-wp/
├── style.css        # theme header + license
├── functions.php    # enqueues fonts, CSS and JS; theme supports
├── header.php       # <head>, nav, mobile menu
├── front-page.php   # the full one-page site (hero → markets → assets → coin → wallets → products → GCC → earn → security → CTA → FAQ)
├── footer.php       # footer + wp_footer()
├── index.php        # fallback (same one-page layout)
└── assets/
    ├── css/styles.css
    ├── js/main.js
    └── logo.svg     # the "noon" (ن) brand mark
```

## Install

1. **Zip:** compress the `nuqd-wp` folder (the folder itself must be the top level of the zip).
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose the zip, **Install**, then **Activate**.
3. Make the landing page show on the homepage: **Settings → Reading → Your homepage displays → A static page** (or leave on "Latest posts" — `front-page.php` takes priority automatically).

Or drop the `nuqd-wp` folder straight into `wp-content/themes/` and activate.

## Requirements

- WordPress 6.0+
- PHP 7.4+

## Tech notes

- Fonts: Space Grotesk (display) + Inter (body), loaded from Google Fonts.
- Fully responsive; dark-mode design system driven by CSS custom properties in `assets/css/styles.css`.
- Nuqd brand blue `#2563FF`, navy `#060a13`, DeFi cyan accents.
- No external JS dependencies — `main.js` is vanilla (mobile menu, scroll reveals, stat counters).

## License

GPL-2.0-or-later. See the header in `style.css`.

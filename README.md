# Beflex Child

Child theme of [Beflex](https://github.com/Eoxia/BeFlex), the Eoxia block theme. Copy it for each site to customize the site without touching Beflex, which then keeps receiving its updates.

Requires Beflex 5.0 or later, WordPress 6.6 or later and PHP 7.4 or later.

## Customize the site

Most changes are made in **Appearance > Editor** and need no code. For what belongs in the theme, add files to the child: WordPress uses a child file instead of the Beflex file with the same path.

| What | Where |
| --- | --- |
| Colors, fonts, spacing, block settings | `theme.json` (merged with the Beflex one) |
| Style variations (palettes, font sets) | `styles/*.json` |
| Templates (home, page, single…) | `templates/*.html` |
| Template parts (header, footer…) | `parts/*.html` |
| Patterns | `patterns/*.php`, registered by WordPress on its own |
| Other CSS, kept in order | `assets/scss/style.scss`, compiled into `assets/css/` |
| Quick CSS fixes, no build needed | `style.css`, loaded last |
| Site-specific blocks | `blocks/<name>/`, one folder per block, registered on their own from their `block.json` |
| Translations | `languages/<locale>.po` and `.mo` (for example `fr_FR.mo`) |
| ACF field groups | `acf-json/`, saved there by ACF |

See [AGENTS.md](AGENTS.md) for the rules followed by developers and AI agents: where each change goes, where to look for the current WordPress standards, and the checks to run. See [DESIGN.md](https://github.com/Eoxia/BeFlex/blob/develop/DESIGN.md) in Beflex for the palette, font and pattern conventions.

Blocks shared between sites belong in the EO Blocks plugin.

## Development

Requires Node.js 22.13 or later and Composer.

```sh
npm install
npm run build      # compile assets/scss and blocks/*/style.scss
npm start          # rebuild on every SCSS change
composer install
composer lint      # WordPress coding standards
npm run zip        # beflex-child.zip, without the development files
```

The compiled CSS (`assets/css/`) is committed so that the theme can be installed from git. Both `assets/css/style.min.css` and `style.css` are loaded on the site and in the editor only when they hold CSS rules, in that order, after Beflex.

## License

GPLv2 or later, like Beflex.

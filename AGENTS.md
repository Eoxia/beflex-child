# Instructions for AI agents and developers

This is **Beflex Child**, the child theme used to build custom sites on top of [Beflex](https://github.com/Eoxia/BeFlex), a WordPress block theme (Full Site Editing). Follow these rules for every change. When a request conflicts with them, say so before writing code.

Never edit the Beflex parent theme or WordPress core: everything site-specific goes in this child theme, or in a plugin when it must survive a theme change.

**WordPress standards change from one version to the next, this file does not.** It tells you where things go and where to look, not how to write them. Before writing code, check the current WordPress way of doing it in the sources below, for the WordPress version of the site.

## Know the target first

1. The WordPress version running the site: `$wp_version` in `wp-includes/version.php` (or `wp core version`).
2. The minimum versions this theme promises: `Requires at least` and `Requires PHP` in `style.css`. Do not use an API newer than `Requires at least` without raising it, and say so.
3. The parent conventions: Beflex `DESIGN.md` and its `theme.json` (palette, font sizes, spacing presets, pattern categories).

## Where to look

Consult them in this order, and prefer what the installed WordPress actually does over what you remember:

1. **The installed WordPress code**, the truth for this site:
   - `wp-includes/blocks.php`, `wp-includes/class-wp-block-type.php`, `wp-includes/block-supports/`: how blocks are registered and what `block.json` keys and supports do.
   - `wp-includes/blocks/*/block.json` and the matching `.php` files: core blocks, the reference examples of structure, attributes, supports and server rendering.
   - `wp-includes/theme.json` and `wp-includes/class-wp-theme-json.php`: valid theme.json settings and styles.
   - `wp-includes/block-i18n.json`: which block.json strings WordPress translates.
2. **The handbooks** on developer.wordpress.org:
   - [Block Editor Handbook](https://developer.wordpress.org/block-editor/): getting started, block.json metadata, supports, static vs dynamic rendering, Interactivity API, block bindings.
   - [Theme Handbook](https://developer.wordpress.org/themes/): child themes, templates, patterns, theme.json, style variations.
   - [Coding Standards](https://developer.wordpress.org/coding-standards/), [Security](https://developer.wordpress.org/apis/security/), [Internationalization](https://developer.wordpress.org/apis/internationalization/), [Accessibility](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/accessibility/).
3. **The schemas**: [block.json](https://schemas.wp.org/trunk/block.json) and [theme.json](https://schemas.wp.org/trunk/theme.json) (a version-specific one is `https://schemas.wp.org/wp/<x.y>/theme.json`).
4. **What changed recently**: the dev notes and the Field Guide of each release on [Make WordPress Core](https://make.wordpress.org/core/tag/dev-notes/). New APIs appear there before the handbooks are updated.
5. **The Gutenberg repository** ([github.com/WordPress/gutenberg](https://github.com/WordPress/gutenberg)): `packages/block-library/` for real blocks, `docs/` for the source of the handbook, and [@wordpress/create-block](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-create-block/) for the official scaffolding.

Use only stable APIs: nothing prefixed `__experimental` or `__unstable`, nothing marked experimental in the handbook or the dev notes.

## Where things go

Choose the first solution that works, in this order:

1. **Site Editor / Global Styles**: what the site owner changes themselves. Nothing to code.
2. **`theme.json`**: colors, fonts, sizes, spacing, layout, block settings and styles. Use the presets, never hard-coded values when a preset exists. Only write what differs from Beflex: the two files are merged.
3. **Patterns** (`patterns/`): any section made of existing blocks. Most "custom block" requests are patterns.
4. **Templates and parts** (`templates/`, `parts/`): copy the Beflex file with the same name, then change it.
5. **Block styles**: a new look for an existing block.
6. **Custom block**: only when no core block, pattern or block style can do it. See [Blocks](#blocks).
7. **A plugin**: custom post types, taxonomies, forms that store data, REST endpoints, integrations, and blocks shared between sites (EO Blocks).

## Blocks

- **One folder per block in `blocks/`**: `blocks/<name>/`, with everything the block needs inside (block.json, render file, styles, scripts, sources). `beflex_child_register_blocks()` in `functions.php` registers each folder from its `block.json`, or from `build/block.json` when the block is compiled. Do not register blocks anywhere else.
- Build the structure from the sources above, for the site's WordPress version: start from what `@wordpress/create-block` generates today and from similar core blocks.
- `block.json` is the single source of truth: name `beflex-child/<name>`, text domain `beflex-child`, and the files (render, style, scripts) are declared there, never enqueued by hand.
- Choose the simplest structure that works: a dynamic block rendered in PHP and without a JavaScript build when the WordPress version allows it; a build only when the editor needs it (rich editing in the canvas, inner blocks, custom controls). Ask before adding a build, and keep its sources and its output in the block folder.
- Presentation goes through block supports and theme.json presets, not through attributes.
- Every output is escaped at the last moment, every attribute is treated as untrusted input.
- Front-end JavaScript: no jQuery, progressive enhancement (the page works without JS), respect `prefers-reduced-motion`.
- The SCSS of a block (`blocks/<name>/style.scss`) is compiled next to it by `npm run build`, unless the block has its own build.

## CSS

- Write CSS in `assets/scss/` (one partial per block or part), compiled by `npm run build` into `assets/css/style.min.css`.
- `style.css` at the root is for quick fixes written by hand, loaded last. Do not add rules there; if you find some, offer to move them to `assets/scss/`.
- Presets and CSS custom properties from theme.json, mobile first, no `!important` without a reason, no ID selectors.
- Never load fonts, scripts or styles from a CDN or Google: bundle them in the theme.

## Code

- Follow the WordPress Coding Standards; `composer lint` must pass.
- Prefix everything global with `beflex_child_` (functions, hooks, handles, global variables). PHP files start with a docblock and the `ABSPATH` guard; functions have a docblock with `@since`.
- Security: sanitize and validate input, escape output late, check capabilities and nonces on every action that changes data, use the WordPress APIs rather than direct SQL (`$wpdb->prepare()` otherwise).
- Build on native WordPress features (core blocks, forms, templates) so that security, cache and captcha plugins keep working.
- Strings in English with the `beflex-child` text domain; translations in `languages/<locale>.po|.mo` (for example `fr_FR.mo`), generated with the official tools (`wp i18n make-pot`, `wp i18n make-mo`). Content written for one French site (pattern text) may be in French directly.
- Accessibility: semantic HTML, headings in order, visible focus, AA contrast, alternative text, everything usable with the keyboard.

## Check before handing over

1. `npm run build` without error; compiled CSS committed.
2. `composer lint` without error.
3. The changed pages render without PHP notice (`wp-content/debug.log`), without console error, and without block validation error in the editor.
4. Result checked on a phone width and a desktop width, on the site and in the editor.
5. New strings translated, versions bumped when needed (`Version` in `style.css`, `version` in a changed `block.json`).
6. Tell what you checked in the sources, and any choice that depends on the WordPress version.

# Instructions for AI agents and developers

This is **Beflex Child**, the child theme used to build custom sites on top of [Beflex](https://github.com/Eoxia/BeFlex), a WordPress block theme (Full Site Editing). Follow these rules for every change. When a request conflicts with them, say so before writing code.

Requirements: WordPress 7.0+, PHP 7.4+, Beflex 5.0+. Never edit the Beflex parent theme or WordPress core: everything site-specific goes in this child theme.

## Where things go

Choose the first solution that works, in this order:

1. **Site Editor / Global Styles**: content and settings the site owner changes themselves. Nothing to code.
2. **`theme.json`**: colors, fonts, font sizes, spacing, layout widths, block settings and block styles. Use presets (`var(--wp--preset--color--primary)`), never hard-coded values when a preset exists. The child `theme.json` is merged with the Beflex one: only write what changes.
3. **Patterns** (`patterns/<slug>.php`): any section made of existing blocks (hero, cards, call to action, team, FAQ…). Most "custom block" requests are patterns. See [Patterns](#patterns).
4. **Templates and parts** (`templates/*.html`, `parts/*.html`): copy the Beflex file with the same name, then change it. Prefer a template that references a pattern (`<!-- wp:pattern {"slug":"beflex-child/..."} /-->`) so the markup stays in one place.
5. **Block style variations**: a new look for an existing block → `register_block_style()` in `functions.php` or a JSON file in `styles/blocks/` (WP 6.6+), CSS in `assets/scss`.
6. **Custom block** (`blocks/<name>/`): only when no core block, pattern or block style can do it, e.g. data computed in PHP, markup that must stay locked, or front-end behavior. See [Blocks](#blocks).
7. **Plugin territory**: custom post types, taxonomies, forms that store data, REST endpoints, integrations, anything that must survive a theme change → **not in the theme**. Use or extend a plugin (EO Blocks for blocks shared between sites).

### CSS

- `assets/scss/style.scss` (and partials it imports, one file per block or part: `assets/scss/blocks/_button.scss`…) → compiled to `assets/css/style.min.css` by `npm run build`. **Agents write CSS here.**
- `style.css` at the root holds the theme header and the quick fixes a person writes by hand. It is loaded last. Do not add rules there; if you find some, offer to move them to `assets/scss`.
- A block's own CSS lives in `blocks/<name>/style.scss`.
- Use theme.json presets and CSS custom properties, logical properties where useful, no `!important` unless overriding inline styles from a plugin, no IDs as selectors. Mobile first, and test at 390px wide.
- Never load fonts or scripts from a CDN or Google: bundle them (`assets/fonts/`, declared in `theme.json` `fontFace`).

## Blocks

A block is a folder in `blocks/`, registered automatically by `beflex_child_register_blocks()`. Copy `blocks/key-figure/`, the reference example:

```
blocks/<name>/
  block.json   Metadata: name, attributes, supports, files (required)
  render.php   Server-side markup (required)
  labels.php   Translated labels of the editor fields (when the block has attributes)
  style.scss   Styles on the site and in the editor → style.css (npm run build)
  view.js      Front-end behavior, plain ES module (optional)
```

These blocks need **no JavaScript build**: `"supports": { "autoRegister": true }` (WordPress 7.0+) makes the editor show the PHP rendering and one sidebar field per attribute of type `string`, `number`, `integer` or `boolean` (an `enum` becomes a select).

Rules:

- `block.json`: `"$schema": "https://schemas.wp.org/trunk/block.json"`, `"apiVersion": 3`, name `beflex-child/<name>` (kebab-case), `"textdomain": "beflex-child"`, a core `category` (`text`, `media`, `design`, `widgets`, `theme`, `embed`), a Dashicon `icon`, a `version` bumped on each change (it busts the cache of the block files). Title, description and keywords in English.
- Files are declared in `block.json` only: `"render": "file:./render.php"`, `"style": "file:./style.css"`, `"viewScriptModule": "file:./view.js"`. Never `wp_enqueue_*` a block asset by hand: WordPress loads them only on pages that use the block.
- Use block **supports** (`color`, `spacing`, `typography`, `align`, `anchor`…) instead of attributes for presentation. Attributes are for content and behavior.
- Attribute defaults are content and are not translated: keep them empty or language-neutral (`100`, `%`).
- `labels.php` returns `attribute => __( 'Label', 'beflex-child' )`. WordPress does not translate attribute labels written in `block.json`.
- `render.php` receives `$attributes`, `$content` and `$block`. Start with the `ABSPATH` guard. The wrapper is `<div <?php echo get_block_wrapper_attributes(); ?>>` (it adds the classes and styles of the supports). Prefix every variable with `beflex_child_` (they are global for the linter). Escape every output at the last moment: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`; cast numbers (`(int)`, `(float)`). Never trust attributes: anyone who can edit a post sets them.
- `view.js`: a plain ES module, no jQuery, no build. Read data from `data-*` attributes printed by `render.php`. Respect `prefers-reduced-motion`. The page must work without JavaScript (progressive enhancement). For state shared between blocks, use the Interactivity API (`@wordpress/interactivity`, module dependency in a `view.asset.php`) rather than ad hoc code.
- A block that needs rich editing in the canvas (RichText, InnerBlocks, media upload) or custom editor controls needs a JavaScript build: it belongs in the **EO Blocks** plugin, not here. Ask before adding a JS build to this theme.
- Classes follow BEM on the block class: `.wp-block-beflex-child-<name>__element`.

## Patterns

- One file per pattern in `patterns/`, registered by WordPress from its header: `Title`, `Slug: beflex-child/<slug>`, `Categories`, `Keywords`, `Description`, `Viewport Width`, `Inserter: no` for patterns used only in templates.
- Use the Beflex pattern categories (`beflex-design`, `beflex-pages`) or core ones (`banner`, `call-to-action`, `text`, `gallery`, `about`, `contact`, `team`, `testimonials`, `services`, `portfolio`, `posts`, `footer`, `header`…).
- Markup is valid block markup (copy it from the editor's Code editor). Strings visible to visitors go through `esc_html_e()` / `esc_html__()` with the `beflex-child` domain; images through `esc_url( get_theme_file_uri( 'assets/images/...' ) )`.
- No hard-coded colors or sizes: presets only, so the patterns follow style variations.

## PHP

- WordPress Coding Standards (WPCS 3): `composer lint` must pass. Tabs, Yoda conditions, `array()`, spaces inside parentheses.
- Prefix everything global with `beflex_child_` (functions, hooks, variables, constants, handles).
- PHP files start with a file docblock and `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
- Every function has a docblock: summary, `@since`, `@param`, `@return`.
- Security: sanitize input (`sanitize_text_field()`, `absint()`…), validate it, escape output late, check capabilities (`current_user_can()`) and nonces (`wp_verify_nonce()` / `check_ajax_referer()`) on every action that changes data, use `$wpdb->prepare()` for SQL (better: WordPress APIs, no direct queries). No `eval`, no `extract`, no remote calls on page load.
- Build on WordPress native features (core blocks, templates, comments and search forms, `wp_login_form()`…) so that security and captcha plugins keep working.

## Translations

- Code and source strings in **English**, with the `beflex-child` text domain. Translations in `languages/`: `beflex-child.pot`, `fr_FR.po`, `fr_FR.mo` (named `<locale>.mo`, loaded by `load_child_theme_textdomain()`).
- After adding strings: `wp i18n make-pot . languages/beflex-child.pot --exclude=node_modules,vendor`, update `fr_FR.po` (French typography: `’`, non-breaking space before `: ; ! ?`), then `wp i18n make-mo languages`. Strings of `block.json` are extracted with their context (`block title`, `block description`, `block keyword`).
- Content written for one French site (pattern text, page content) may be in French directly.

## Accessibility

- Semantic HTML: one `h1` per page (the template's title), headings in order, real `<button>` and `<a href>`, `alt` on images (empty for decorative ones), labels on form fields.
- Visible focus, contrast AA (4.5:1 for text), targets of 24px minimum, no information carried by color alone, motion behind `prefers-reduced-motion`.

## Check before handing over

1. `npm run build`: no Sass error, compiled CSS committed.
2. `composer lint`: no error.
3. Render the changed pages: no PHP notice in `wp-content/debug.log`, no console error, no block validation error ("This block contains unexpected content") in the editor.
4. Look at the result at 390px and 1280px wide, and in the editor.
5. New strings translated in `languages/fr_FR.po`, `.mo` rebuilt.
6. Bump `Version` in `style.css` for a release, and the block `version` in `block.json` when a block changes.

## Tooling

```sh
npm install && npm run build    # or npm start to rebuild on save (Node 22.13+)
composer install && composer lint
npm run zip                     # installable beflex-child.zip
```

References: [Theme handbook](https://developer.wordpress.org/themes/), [Block editor handbook](https://developer.wordpress.org/block-editor/), [block.json](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/), [theme.json](https://developer.wordpress.org/themes/global-settings-and-styles/), [Coding standards](https://developer.wordpress.org/coding-standards/), [Security](https://developer.wordpress.org/apis/security/), [Beflex DESIGN.md](https://github.com/Eoxia/BeFlex/blob/develop/DESIGN.md).

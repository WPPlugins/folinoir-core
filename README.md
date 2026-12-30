# Folinoir Core

Companion plugin for the **Folinoir** block theme. Registers the Portfolio post
type and the Project Types / Project Tags taxonomies so portfolio content
survives theme changes.

- **Version:** 1.1.0
- **Requires:** WordPress 6.6+, PHP 7.4+
- **Text domain:** `folinoir-core`
- **License:** GPL-2.0-or-later

## Content types

| Type | Key | Public URL / REST |
| --- | --- | --- |
| Post type | `folinoir_portfolio` | Archive at `/portfolio/`, REST at `/wp/v2/folinoir_portfolio` |
| Taxonomy | `folinoir_project_type` | Hierarchical, archive at `/project-type/…`, REST at `/wp/v2/folinoir_project_type` |
| Taxonomy | `folinoir_project_tag` | Non-hierarchical, archive at `/project-tag/…`, REST at `/wp/v2/folinoir_project_tag` |

The public rewrite slugs (`portfolio`, `project-type`, `project-tag`) are kept
stable so existing front-end URLs continue to work.

## Behavior

- Registers content types on `init`.
- Flushes rewrite rules on activation, deactivation, `after_switch_theme`, and
  once after a version change.
- Uninstall keeps all posts, terms, and options; only rewrite rules are flushed.

## Translations

The translation template is `languages/folinoir-core.pot`. Copy it to
`languages/folinoir-core-<locale>.po`, translate it, and compile the `.mo` file.
WordPress 6.6+ loads bundled plugin translations automatically from the
`Text Domain` and `Domain Path` headers, so the plugin does not call
`load_plugin_textdomain()`.

## Development

```bash
php -l folinoir-core.php
phpcs --standard=phpcs.xml.dist
wp eval-file tests/smoke.php
```

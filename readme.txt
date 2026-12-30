=== Folinoir Core ===
Contributors: wpaladin
Tags: portfolio, custom-post-type, custom-taxonomy, block-theme, folinoir
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Registers the Portfolio post type and the Project Types and Project Tags taxonomies for the Folinoir theme.

== Description ==

Folinoir Core is the companion plugin for the Folinoir block theme. It keeps site content independent of the theme by registering:

* The **Portfolio** custom post type (`folinoir_portfolio`) with archive support at `/portfolio/` and REST API access at `/wp/v2/folinoir_portfolio`.
* The **Project Types** hierarchical taxonomy (`folinoir_project_type`) with archives at `/project-type/`.
* The **Project Tags** taxonomy (`folinoir_project_tag`) with archives at `/project-tag/`.

The plugin flushes rewrite rules on activation, deactivation, and theme switch. Uninstalling the plugin keeps all portfolio content and terms intact.

== Installation ==

1. Upload the `folinoir-core` folder to `/wp-content/plugins/` or install the ZIP from **Plugins > Add New**.
2. Activate the plugin through the **Plugins** screen.
3. Activate the Folinoir theme (recommended).

== Frequently Asked Questions ==

= Does the plugin work without the Folinoir theme? =

Yes. It registers the Portfolio post type and taxonomies on its own, so you can use it with any theme that supports custom post types.

= Are my projects deleted if I uninstall the plugin? =

No. Posts, terms, and plugin options are left untouched. They become available again as soon as you reactivate the plugin.

= Are the translations loaded automatically? =

Yes. The plugin ships its translation template in `languages/folinoir-core.pot` and relies on the automatic just-in-time text domain loading added in WordPress 6.6. It does not call `load_plugin_textdomain()` manually.

== Screenshots ==

1. Projects list: the Portfolio post type with Project Types and Project Tags columns.
2. Editing a project: the Project Types and Project Tags panels in the block editor.
3. Project Types: hierarchical taxonomy terms.
4. Project Tags: flat taxonomy terms.

== Changelog ==

= 1.1.0 =
* Rebranded the plugin as Folinoir Core with the `folinoir-core` slug and text domain.
* Prefixed the post type and taxonomies as `folinoir_portfolio`, `folinoir_project_type`, and `folinoir_project_tag`. Public archive URLs `/portfolio/`, `/project-type/`, and `/project-tag/` are unchanged.
* Renamed PHP functions, constants, options, handles, and package prefixes to the `folinoir_core` / `FolinoirCore` namespace.
* Removed the redundant `load_plugin_textdomain()` call; WordPress 6.6+ loads bundled translations automatically.
* Updated readme, translation template, banners, tests, and CI configuration.

= 1.0.0 =
* Initial internal development release.

== Upgrade Notice ==

= 1.1.0 =
Rebranded as Folinoir Core with prefixed content keys and automatic translation loading.

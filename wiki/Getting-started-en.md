# Getting started

[Deutsch](Getting-started-de)

Upload the plugin ZIP under Plugins → Add New → Upload Plugin. Activate it and open Elementor → Purify Elementor (or Settings → Purify Elementor when Elementor is inactive). Administrator permissions (manage_options) are required to change preferences. Without active Elementor, cleanup pauses while preferences remain available for preparation.

Bundled deckerweb Library 1.3.0 and deckerweb Updater 2.4.0 use the existing host textdomain and native WordPress update flow. The optional online catalog is off by default; Library preferences are shared between hosts. PHP 8.1 or newer is required. These components are absent from the standalone snippet.

The explicitly authorized standalone snippet uses the same cleanup engine. Run it everywhere in a PHP snippet manager and activate only one variant. Home and the entire dashboard widget are hidden by default. It has code configuration instead of a settings page, and includes neither Library nor updater. Its own German fallback works without plugin language files; load timing depends on the manager.

Personal comfort tools, profiles and support information require the plugin; they are not included in the generated standalone cleanup snippet.

# Purify Elementor

![Purify Elementor](assets-github/banner-en.png)

A calmer Elementor workspace. Hide audited promotions and simplify navigation while keeping content and stored Elementor preferences intact.

[Deutsch](README.de.md) · Version 1.2.0 · WordPress 6.7+ · PHP 8.1+

[Download](https://github.com/deckerweb/purify-elementor/releases/latest) · [FAQ](docs/FAQ.en.md)

## Contents

- [At a glance](#at-a-glance)
- [Installation](#installation)
- [Features](#features)
- [Limits](#limits)
- [Components](#components)
- [External connections](#external-connections)
- [Data and Multisite](#data-and-multisite)
- [Snippet](#snippet)
- [FAQ](#faq)
- [Screenshots](#screenshots)
- [Changelog](#changelog)
- [Author and support](#author-and-support)

## At a glance

- Eight website preferences under Settings → Purify Elementor.
- Home hidden by default; Account and MCP remain available.
- Optional locked-widget, AI, news and dashboard-widget controls.
- Compact localized header, accessible local changelog and documentation links.
- Read-only compatibility status and targeted MCP/Angie promotion cleanup.

## Installation

Upload the plugin ZIP under Plugins → Add New → Upload Plugin. Activate it and open Elementor → Purify Elementor (or Settings → Purify Elementor when Elementor is inactive). Administrator permissions (manage_options) are required to change preferences. Without active Elementor, cleanup pauses while preferences remain available for preparation.

## Features

With Elementor Free, audited Pro-only menu entries and promotional Global Widgets surfaces are hidden. Global colors and fonts remain usable. Pro entry points are retained when Pro is loaded. Direct links open saved Templates, Add New Template, Settings and Element Manager; existing Elementor permissions still apply. With advertising cleanup enabled, audited Angie installation prompts, empty Custom Widget promotions, the Structure upgrade footer and MCP upgrade advertising are hidden. Active Angie tools, populated custom-widget categories and free MCP functions remain available. A compact status shows detected versions and whether cleanup is active, paused or disabled.

### Personal editor comfort

Website administrators can choose a gentle or thorough starting profile, then adjust the normal checkboxes and save. Profiles do not change anything until saved.

“My editor preferences” offers a compact classic widget panel and an optional paid-template filter, both off by default and scoped to the current user on this website. Other editors can save the same personal choices in Users → Profile → Purify Elementor. Existing editor tabs need a reload. The classic template library includes a toggle to show all templates again. Only clearly paid remote entries are hidden; local, cloud and unclassified entries stay visible. A free Elementor account may still be required. Atomic/V4-specific views are not covered by these classic-panel tools.

Pause all Purify adjustments for the current login for 15 minutes from the settings page or personal profile. It does not change website settings or other users. A signed HttpOnly cookie binds the pause to the current website and login, expires automatically and is not stored in the database. After expiry, the next page load resumes cleanup; existing editor tabs are never automatically reloaded. Save your changes before reloading.

Open local support information on the settings page and copy the displayed report. Versions and active choices are included; site addresses, user identities, login tokens and content are excluded. “Not inspected on this page” is an explicit limitation, not a failed compatibility check. Nothing is sent to an external service. If clipboard access is unavailable, select the text and copy it manually.

Purify settings are available under Elementor → Purify Elementor while Elementor is active, and under Settings → Purify Elementor otherwise. Existing settings links remain usable. The admin toolbar stays free of a permanent Purify entry; during an active pause it offers a compact pause notice and a resume action. Sidebar upgrade cards on the Elementor Home screen are hidden with advertising cleanup enabled.

## Limits

Cleanup uses matching Elementor hooks and specifically identified promotional elements. New Elementor versions do not disable it globally; missing individual targets are skipped. Atomic/V4 and third-party promotions are not fully covered. Technical, license and security notices and usable tools remain available. Pro4.3.1/4.3.2 received source and protection checks only, not a full live Pro-site verification.

## Components

Bundled deckerweb Library 1.3.0 and deckerweb Updater 2.4.0 use the existing host textdomain and native WordPress update flow. The optional online catalog is off by default; Library preferences are shared between hosts. PHP 8.1 or newer is required. These components are absent from the standalone snippet.

## External connections

Release metadata and chosen update ZIPs are requested from GitHub. Optional Library online discovery requests the deckerweb GitHub raw catalog; installation requires release and package validation. Endpoints see the requesting IP. No site URL, user ID or plugin inventory is submitted by the Library. Public use requires no token.

## Data and Multisite

The eight Purify preferences belong to each website, including in Multisite. Deactivation and uninstall retain them. Uninstall removes the host update cache and invokes the shared Library cleanup contract; another installed host, even inactive, protects shared data. Library settings remain unless its separate deletion option is enabled. Elementor data and installed catalog plugins are retained.

Personal comfort choices are stored per user and website and remain after deactivation or uninstall. The temporary comparison pause uses only a short-lived signed cookie and needs no scheduled cleanup.

## Snippet

The explicitly authorized standalone snippet uses the same cleanup engine. Run it everywhere in a PHP snippet manager and activate only one variant. Home and the entire dashboard widget are hidden by default. It has code configuration instead of a settings page, and includes neither Library nor updater. Its own German fallback works without plugin language files; load timing depends on the manager.

Personal comfort tools, profiles and support information require the plugin; they are not included in the generated standalone cleanup snippet.

## FAQ

**Where are the preferences?**

Elementor → Purify Elementor while Elementor is active; otherwise Settings → Purify Elementor. The Settings link in the plugin list always leads to the current location.

**Can I keep Home, Account and MCP?**

Yes. Home is initially hidden; Account and MCP are initially shown. Change their independent preferences without disconnecting services.

**Does this disable Elementor Pro?**

No. Pro widgets, content and license data are not removed. Audited Pro-only entry points are hidden only in Free.

**What happens after deactivation or uninstall?**

Website preferences, personal editor choices and Elementor data remain. The comparison pause expires automatically with its short-lived cookie. Only temporary host/shared component data is cleaned according to ownership.

**Does it support every Elementor version and Multisite?**

Cleanup stays enabled on new Elementor versions; missing individual targets are skipped. Preferences belong to each website, including Multisite. No full live Pro/network compatibility claim.

[FAQ by topic](docs/FAQ.en.md)

## Screenshots

![Manage website cleanup and personal editor preferences separately](docs/screenshots/settings-en.png)

Website cleanup, starting profiles and personal preferences on one page.

![Compact widget overview beside a neutral example page in the Elementor editor](docs/screenshots/compact-en.png)

The compact view keeps the same widgets in shorter tiles.

## Changelog

### 1.2.0 · December 14, 2026

- **New:** Temporarily pause Purify for the current login for 15 minutes without changing website settings.
- **New:** Copy local support information without site addresses, user details or content.
- **New:** Use gentle or thorough cleanup profiles as editable starting points.
- **New:** Choose a personal compact widget overview and hide clearly paid remote templates in the classic library view.
- **Improved:** Cleanup remains enabled after Elementor updates and skips only promotional targets that are no longer available.
- **Improved:** Website preferences can be prepared even when Elementor is inactive.
- **Improved:** Includes PHP translation files alongside the existing translation formats.
- **Improved:** Adds plugin details and localized newsletter links to the plugin list and admin footer.
- **Improved:** Refreshed plugin icons and banners with consistent English and German artwork.
- **Improved:** Purify settings appear under Elementor while it is active, with a fallback under WordPress Settings.
- **Improved:** The admin footer groups its right-hand links into two rows where space permits.
- **Fixed:** The toolbar only shows a compact notice while cleanup is paused, with a resume action.
- **Fixed:** Home sidebar upgrade promotions are removed while cleanup is active.
- **Fixed:** Compact widget tiles use less space without hiding widgets or clipping their names.

### 1.1.2 · November 9, 2026

- **Fixed:** Updated deckerweb Library to 1.3.0 and Updater to 2.4.0: normal updates are independent of the catalog, with bounded downloads and stricter package checks.

### 1.1.1 · October 21, 2026

- **Improved:** Includes deckerweb Library 1.1.0 and the pinned deckerweb Updater 2.2.1; an older updater loaded by another plugin no longer selects the wrong engine.
- **Fixed:** Changelog, documentation links and artwork follow the active WordPress interface language.
- **Fixed:** Paused cleanup preserves saved preferences and rejects changes until a checked Elementor version is active.
- **Misc:** Requires PHP 8.1 or newer; WordPress 6.7 remains supported. Wiki navigation and bilingual footer are consistent.

### 1.1.0 · October 14, 2026

- **New:** Compact compatibility status shows detected Elementor versions and whether cleanup is active or paused.
- **Improved:** Hides audited Angie installation promotions, empty Custom Widget advertising, Structure upsells and MCP upgrade advertising while retaining usable widgets and MCP features.
- **Improved:** Supports audited Elementor Free 4.3.4 and 4.3.5 alongside 4.3.3 and includes deckerweb Library 0.9.0.
- **Improved:** Localized Focus artwork uses IBM Plex Sans with self-contained vector outlines.
- **Fixed:** Admin notices remain below the complete header; saving produces one confirmation.
- **Fixed:** Scoped form compatibility avoids the Elementor dashboard-tracking error on the Purify settings page.
- **Fixed:** Editor cleanup pauses for unreviewed Elementor versions.
- **Fixed:** Footer dialogs remain closed under conflicting global styles and use isolated controls, native closing and keyboard focus return. The plugin changelog retains a direct link if its dialog is unavailable.

### 1.0.1 · October 2, 2026

- **Improved:** Compact deckerweb footer with version, changelog, documentation and author links.
- **Fixed:** Selected icon displayed in the admin header and localized banners displayed in both READMEs.

### 1.0.0 · October 2, 2026

- **New:** First public stable release with plugin ZIP and optional standalone snippet.
- **Improved:** GitHub release updates and localized artwork.

### 0.3.0 · October 2, 2026

- **New:** Direct admin links for Templates, Add New Template, Settings and Element Manager.
- **Improved:** Hide Pro-only navigation in Free; apply Account and MCP preferences to the internal sidebar.
- **Fixed:** Hide the top Upgrade button.

## Author and support

Developer and publisher: David Decker – DECKERWEB. GitHub direct distribution; no WordPress.org build. [Issues](https://github.com/deckerweb/purify-elementor/issues) · [Security](SECURITY.md) · [Ko-fi](https://ko-fi.com/deckerweb) · [Buy Me a Coffee](https://buymeacoffee.com/daveshine) · [PayPal](https://paypal.me/deckerweb)

[Plugin website](https://deckerwebplugins.com/en/plugins/purify-elementor/) · [Newsletter](https://deckerwebplugins.com/newsletter/?source=purify-elementor&platform=github&lang=en)

Copyright © 2026 David Decker – DECKERWEB. GPL-2.0-or-later. Embedded Library and updater are deckerweb components under the same license. Focus artwork: native SVG vector shapes, gradients, geometric textures and IBM Plex Sans glyph outlines (SIL OFL 1.1), without embedded raster images or external resources. [Font license](assets/artwork/licenses/OFL-IBM-Plex-Sans.txt).

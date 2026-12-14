# Purify Elementor

![Purify Elementor](assets-github/banner-de.png)

Eine ruhigere Elementor-Oberfläche. Geprüfte Werbung ausblenden und die Navigation vereinfachen; Inhalte und gespeicherte Elementor-Einstellungen bleiben erhalten.

[English](README.md) · Version 1.2.0 · WordPress 6.7+ · PHP 8.1+

[Download](https://github.com/deckerweb/purify-elementor/releases/latest) · [FAQ](docs/FAQ.de.md)

## Inhalt

- [Auf einen Blick](#auf-einen-blick)
- [Installation](#installation)
- [Funktionen](#funktionen)
- [Grenzen](#grenzen)
- [Komponenten](#komponenten)
- [Externe Verbindungen](#externe-verbindungen)
- [Daten und Multisite](#daten-und-multisite)
- [Snippet](#snippet)
- [FAQ](#faq)
- [Screenshots](#screenshots)
- [Änderungsverlauf](#änderungsverlauf)
- [Autor und Unterstützung](#autor-und-unterstützung)

## Auf einen Blick

- Acht Website-Einstellungen unter Einstellungen → Purify Elementor.
- Home standardmäßig verborgen; Konto und MCP bleiben verfügbar.
- Optionale Schalter für Werbe-Widgets, AI, News und das Dashboard-Widget.
- Kompakter sprachgerechter Header, zugänglicher lokaler Änderungsverlauf und Dokumentationslinks.
- Kompatibilitätsstatus und gezielte Bereinigung von MCP-/Angie-Werbung.

## Installation

Plugin-ZIP unter Plugins → Neues Plugin hinzufügen → Plugin hochladen installieren. Aktivieren und Elementor → Purify Elementor öffnen; bei inaktivem Elementor unter Einstellungen → Purify Elementor. Änderungen erfordern Administratorrechte (manage_options). Ohne aktives Elementor pausiert die Bereinigung; Einstellungen lassen sich weiterhin vorbereiten.

## Funktionen

Mit Elementor Free werden geprüfte Pro-Menüeinträge und globale Widget-Werbung ausgeblendet. Globale Farben und Schriften bleiben nutzbar. Bei geladenem Pro bleiben Pro-Einstiege erhalten. Direkte Links öffnen gespeicherte Templates, ein neues Template, Einstellungen und Element-Manager; die Elementor-Berechtigungen gelten weiterhin. Bei aktivierter Werbebereinigung werden geprüfte Angie-Installationshinweise, leere Custom-Widget-Werbung, der Struktur-Upgrade-Footer und MCP-Upgrade-Werbung ausgeblendet. Aktive Angie-Werkzeuge, befüllte Custom-Widget-Kategorien und kostenlose MCP-Funktionen bleiben verfügbar. Ein kompakter Status zeigt erkannte Versionen und aktive, pausierte oder ausgeschaltete Bereinigung.

### Persönlicher Editor-Komfort

Website-Administratoren können ein zurückhaltendes oder konsequentes Ausgangsprofil wählen, anschließend die normalen Kontrollkästchen anpassen und speichern. Vor dem Speichern ändert ein Profil nichts.

„Meine Editor-Vorlieben“ bietet eine kompakte klassische Widgetübersicht und einen optionalen Filter für kostenpflichtige Vorlagen. Beide sind zunächst ausgeschaltet und gelten nur für den aktuellen Nutzer auf dieser Website. Andere Redakteure speichern dieselben persönlichen Optionen unter Benutzer → Profil → Purify Elementor. Bereits geöffnete Editor-Tabs müssen neu geladen werden. Die klassische Vorlagenbibliothek bietet einen Schalter, um wieder alle Vorlagen anzuzeigen. Nur eindeutig kostenpflichtige Remote-Einträge werden ausgeblendet; lokale Vorlagen, Cloud-Vorlagen und nicht eindeutig eingestufte Einträge bleiben sichtbar. Ein kostenloses Elementor-Konto kann weiterhin nötig sein. Atomic-/V4-spezifische Ansichten werden von diesen Werkzeugen für die klassische Oberfläche nicht abgedeckt.

Alle Purify-Anpassungen lassen sich auf der Einstellungsseite oder im eigenen Profil für die aktuelle Anmeldung 15 Minuten pausieren. Website-Einstellungen und andere Nutzer bleiben unverändert. Ein signierter HttpOnly-Cookie bindet die Pause an Website und Anmeldung, läuft automatisch ab und wird nicht in der Datenbank gespeichert. Danach setzt der nächste Seitenaufruf die Bereinigung fort; offene Editor-Tabs werden nie automatisch neu geladen. Vor dem Neuladen bitte Änderungen speichern.

Auf der Einstellungsseite lassen sich lokale Supportinformationen öffnen und kopieren. Versionen und aktive Optionen sind enthalten; Website-Adressen, Nutzerdaten, Anmeldetoken und Inhalte fehlen. „Auf dieser Seite nicht geprüft“ kennzeichnet eine konkrete Prüfgrenze und keinen fehlgeschlagenen Kompatibilitätstest. Es erfolgt keine Übertragung an einen externen Dienst. Ist kein Zwischenablagezugriff möglich, den Text markieren und manuell kopieren.

Die Purify-Einstellungen befinden sich bei aktivem Elementor unter Elementor → Purify Elementor, sonst unter Einstellungen → Purify Elementor. Bisherige Einstellungslinks bleiben nutzbar. Es gibt keinen dauerhaften Purify-Eintrag in der Admin-Toolbar; nur während einer aktiven Pause erscheint ein kompakter Hinweis mit Fortsetzungsmöglichkeit. Upgrade-Werbekacheln in der Seitenleiste der Elementor-Startseite werden bei eingeschalteter Werbebereinigung ausgeblendet.

## Grenzen

Die Bereinigung arbeitet mit passenden Elementor-Hooks und eindeutig zugeordneten Werbeelementen. Neue Elementor-Versionen schalten sie nicht pauschal ab; fehlende Einzelziele werden übersprungen. Atomic-/V4- und Drittanbieter-Werbung wird nicht vollständig abgedeckt. Technische, Lizenz- und Sicherheitsmeldungen sowie nutzbare Werkzeuge bleiben erhalten. Pro4.3.1/4.3.2 wurden ausschließlich anhand ihrer Quellen und der Schutzlogik geprüft, nicht vollständig auf einer realen Pro-Website.

## Komponenten

Gebündelte deckerweb Library 1.3.0 und deckerweb Updater 2.4.0 nutzen die vorhandene Host-Textdomain und den nativen WordPress-Updateablauf. Der optionale Online-Katalog ist standardmäßig ausgeschaltet; Library-Einstellungen werden zwischen Hosts geteilt. Mindestens PHP 8.1 ist erforderlich. Das eigenständige Snippet enthält diese Komponenten nicht.

## Externe Verbindungen

Release-Metadaten und ausgewählte Update-ZIPs werden bei GitHub abgefragt. Die optionale Library-Onlineabfrage nutzt den deckerweb-GitHub-Raw-Katalog; Installationen prüfen Release und Paket. Die Endpunkte sehen die anfragende IP-Adresse. Die Library überträgt keine Website-URL, Nutzer-ID oder Pluginliste. Öffentliche Nutzung benötigt keinen Token.

## Daten und Multisite

Die acht Purify-Einstellungen gelten je Website, auch in Multisite. Deaktivierung und Deinstallation erhalten sie. Deinstallation entfernt den Host-Updatecache und ruft die gemeinsame Library-Bereinigung auf; andere installierte Hosts schützen gemeinsame Daten auch bei Deaktivierung. Library-Einstellungen bleiben ohne ihre separate Löschoption erhalten. Elementor-Daten und über den Katalog installierte Plugins bleiben erhalten.

Persönliche Komfortoptionen werden je Nutzer und Website gespeichert und bleiben nach Deaktivierung und Deinstallation erhalten. Die vorübergehende Vergleichspause nutzt ausschließlich einen kurzlebigen signierten Cookie und benötigt keine geplante Bereinigung.

## Snippet

Das ausdrücklich freigegebene eigenständige Snippet nutzt dieselbe Bereinigungsengine. Im PHP-Snippet-Manager überall ausführen und nur eine Variante aktivieren. Home und das gesamte Dashboard-Widget sind standardmäßig verborgen. Konfiguration erfolgt im Code statt auf einer Einstellungsseite; Library und Updater fehlen. Sein deutscher Fallback funktioniert ohne Plugin-Sprachdateien; die Ladezeit hängt vom Manager ab.

Persönliche Komfortwerkzeuge, Profile und Supportinformationen benötigen das Plugin; sie sind im erzeugten eigenständigen Bereinigungs-Snippet nicht enthalten.

## FAQ

**Wo finde ich die Einstellungen?**

Bei aktivem Elementor unter Elementor → Purify Elementor, sonst unter Einstellungen → Purify Elementor. Der Einstellungen-Link in der Pluginliste führt stets zum passenden Zugang.

**Kann ich Home, Konto und MCP behalten?**

Ja. Home ist zunächst verborgen; Konto und MCP werden zunächst angezeigt. Die unabhängigen Schalter ändern keine Verbindung.

**Deaktiviert das Elementor Pro?**

Nein. Pro-Widgets, Inhalte und Lizenzdaten bleiben erhalten. Geprüfte Pro-Einstiege werden nur in Free verborgen.

**Was passiert bei Deaktivierung oder Deinstallation?**

Website-Einstellungen, persönliche Editor-Vorlieben und Elementor-Daten bleiben erhalten. Die Vergleichspause läuft mit ihrem kurzlebigen Cookie automatisch ab. Nur temporäre Host-/Komponentendaten werden entsprechend ihrer Zuständigkeit bereinigt.

**Werden alle Elementor-Versionen und Multisite unterstützt?**

Die Bereinigung bleibt bei neuen Elementor-Versionen aktiv; fehlende Einzelziele werden übersprungen. Einstellungen gelten je Website, auch in Multisite. Keine vollständige Live-Pro-/Netzwerk-Kompatibilitätszusage.

[Fragen nach Themen](docs/FAQ.de.md)

## Screenshots

![Website-Einstellungen und persönliche Editor-Vorlieben getrennt verwalten](docs/screenshots/settings-de.png)

Website-Einstellungen, Ausgangsprofile und persönliche Vorlieben auf einer Seite.

![Kompakte Widgetübersicht im Elementor-Editor neben einer neutralen Beispielseite](docs/screenshots/compact-de.png)

Die kompakte Ansicht zeigt dieselben Widgets mit flacheren Kacheln.

## Änderungsverlauf

### 1.2.0 · 14. Dezember 2026

- **Neu:** Purify für die aktuelle Anmeldung 15 Minuten pausieren, ohne Website-Einstellungen zu ändern.
- **Neu:** Lokale Supportinformationen ohne Website-Adressen, Nutzerdaten oder Inhalte kopieren.
- **Neu:** Zurückhaltende oder konsequente Bereinigungsprofile als anpassbare Ausgangspunkte verwenden.
- **Neu:** Persönlich eine kompakte Widgetübersicht wählen und eindeutig kostenpflichtige Remote-Vorlagen in der klassischen Bibliotheksansicht ausblenden.
- **Verbessert:** Die Bereinigung bleibt nach Elementor-Updates aktiv und überspringt nur nicht mehr vorhandene Werbeziele.
- **Verbessert:** Website-Einstellungen lassen sich auch bei inaktivem Elementor vorbereiten.
- **Verbessert:** Enthält PHP-Übersetzungsdateien zusätzlich zu den bisherigen Übersetzungsformaten.
- **Verbessert:** Ergänzt Plugin-Details und sprachgerechte Newsletterlinks in Pluginliste und Admin-Footer.
- **Verbessert:** Überarbeitete Plugin-Icons und Banner mit einheitlichen deutschen und englischen Grafiken.
- **Verbessert:** Purify-Einstellungen erscheinen bei aktivem Elementor in dessen Menü, sonst unter den WordPress-Einstellungen.
- **Verbessert:** Der Admin-Footer fasst seine rechten Links bei ausreichend Platz in zwei Zeilen zusammen.
- **Behoben:** Die Toolbar zeigt nur während einer Pause einen kompakten Hinweis mit Fortsetzungsmöglichkeit.
- **Behoben:** Upgrade-Werbung in der Seitenleiste der Elementor-Startseite wird bei aktiver Bereinigung entfernt.
- **Fixed:** Kompakte Widgetkacheln benötigen weniger Platz, ohne Widgets auszublenden oder ihre Namen abzuschneiden.

### 1.1.2 · 9. November 2026

- **Behoben:** deckerweb Library auf 1.3.0 und Updater auf 2.4.0 aktualisiert: normale Updates unabhängig vom Katalog, begrenzte Downloads und strengere Paketprüfung.

### 1.1.1 · 21. Oktober 2026

- **Verbessert:** Enthält deckerweb Library 1.1.0 und den fest eingebundenen deckerweb Updater 2.2.1; ein zuvor von einem anderen Plugin geladener älterer Updater bestimmt nicht mehr die verwendete Engine.
- **Behoben:** Änderungsverlauf, Dokumentationslinks und Grafiken folgen der aktiven WordPress-Oberflächensprache.
- **Behoben:** Pausierte Bereinigung erhält gespeicherte Einstellungen und lässt Änderungen erst wieder mit einer aktiven geprüften Elementor-Version zu.
- **Sonstiges:** Benötigt mindestens PHP 8.1; WordPress 6.7 bleibt unterstützt. Wiki-Navigation und zweisprachiger Footer sind vereinheitlicht.

### 1.1.0 · 14. Oktober 2026

- **Neu:** Kompakter Kompatibilitätsstatus zeigt erkannte Elementor-Versionen und aktive oder pausierte Bereinigung.
- **Verbessert:** Geprüfte Angie-Installationswerbung, leere Custom-Widget-Werbung, Struktur-Upsells und MCP-Upgrade-Werbung werden ausgeblendet; nutzbare Widgets und MCP-Funktionen bleiben erhalten.
- **Verbessert:** Unterstützt die geprüften Elementor-Free-Versionen 4.3.4 und 4.3.5 zusätzlich zu 4.3.3 und enthält deckerweb Library 0.9.0.
- **Verbessert:** Sprachgerechte Fokus-Grafiken verwenden IBM Plex Sans als eigenständige Vektorkonturen.
- **Behoben:** Admin-Hinweise bleiben unterhalb des vollständigen Headers; Speichern erzeugt genau eine Bestätigung.
- **Behoben:** Gezielte Formular-Kompatibilität vermeidet den Elementor-Trackingfehler auf der Purify-Einstellungsseite.
- **Behoben:** Editor-Bereinigung pausiert bei ungeprüften Elementor-Versionen.
- **Behoben:** Footer-Dialoge bleiben trotz globaler Fremdstyles geschlossen und verwenden abgegrenzte Bedienelemente, natives Schließen und Fokusrückgabe. Der Plugin-Änderungsverlauf bleibt bei nicht verfügbarem Dialog direkt verlinkt.

### 1.0.1 · 2. Oktober 2026

- **Verbessert:** Kompakter deckerweb-Footer mit Version, Änderungsverlauf, Dokumentation und Autorenlinks.
- **Behoben:** Ausgewähltes Icon im Admin-Header und sprachgerechte Banner in beiden READMEs sichtbar.

### 1.0.0 · 2. Oktober 2026

- **Neu:** Erste öffentliche stabile Version mit Plugin-ZIP und optionalem eigenständigem Snippet.
- **Verbessert:** GitHub-Release-Updates und sprachgerechte Grafiken.

### 0.3.0 · 2. Oktober 2026

- **Neu:** Direkte Admin-Links für Templates, neues Template, Einstellungen und Element-Manager.
- **Verbessert:** Pro-Navigation in Free ausblenden; Konto- und MCP-Einstellungen auch in der internen Seitenleiste anwenden.
- **Behoben:** Oberen Upgrade-Button ausblenden.

## Autor und Unterstützung

Entwickler und Herausgeber: David Decker – DECKERWEB. GitHub-Direktvertrieb; keine WordPress.org-Fassung. [Issues](https://github.com/deckerweb/purify-elementor/issues) · [Security](SECURITY.md) · [Ko-fi](https://ko-fi.com/deckerweb) · [Buy Me a Coffee](https://buymeacoffee.com/daveshine) · [PayPal](https://paypal.me/deckerweb)

Copyright © 2026 David Decker – DECKERWEB. GPL-2.0-or-later. Eingebettete Library und Updater stammen von deckerweb und stehen unter derselben Lizenz. Fokus-Grafiken: native SVG-Vektorformen, Verläufe, geometrische Texturen und Schriftkonturen aus IBM Plex Sans (SIL OFL 1.1), ohne eingebettete Rasterbilder oder externe Ressourcen. [Schriftlizenz](assets/artwork/licenses/OFL-IBM-Plex-Sans.txt).

[Plugin website](https://deckerwebplugins.com/de/plugins/purify-elementor/) · [Newsletter](https://deckerwebplugins.com/newsletter/?source=purify-elementor&platform=github&lang=de)

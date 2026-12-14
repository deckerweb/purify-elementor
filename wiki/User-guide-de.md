# Anleitung

[English](User-guide-en)

Mit Elementor Free werden geprüfte Pro-Menüeinträge und globale Widget-Werbung ausgeblendet. Globale Farben und Schriften bleiben nutzbar. Bei geladenem Pro bleiben Pro-Einstiege erhalten. Direkte Links öffnen gespeicherte Templates, ein neues Template, Einstellungen und Element-Manager; die Elementor-Berechtigungen gelten weiterhin. Bei aktivierter Werbebereinigung werden geprüfte Angie-Installationshinweise, leere Custom-Widget-Werbung, der Struktur-Upgrade-Footer und MCP-Upgrade-Werbung ausgeblendet. Aktive Angie-Werkzeuge, befüllte Custom-Widget-Kategorien und kostenlose MCP-Funktionen bleiben verfügbar. Ein kompakter Status zeigt erkannte Versionen und aktive, pausierte oder ausgeschaltete Bereinigung.

### Persönlicher Editor-Komfort

Website-Administratoren können ein zurückhaltendes oder konsequentes Ausgangsprofil wählen, anschließend die normalen Kontrollkästchen anpassen und speichern. Vor dem Speichern ändert ein Profil nichts.

„Meine Editor-Vorlieben“ bietet eine kompakte klassische Widgetübersicht und einen optionalen Filter für kostenpflichtige Vorlagen. Beide sind zunächst ausgeschaltet und gelten nur für den aktuellen Nutzer auf dieser Website. Andere Redakteure speichern dieselben persönlichen Optionen unter Benutzer → Profil → Purify Elementor. Bereits geöffnete Editor-Tabs müssen neu geladen werden. Die klassische Vorlagenbibliothek bietet einen Schalter, um wieder alle Vorlagen anzuzeigen. Nur eindeutig kostenpflichtige Remote-Einträge werden ausgeblendet; lokale Vorlagen, Cloud-Vorlagen und nicht eindeutig eingestufte Einträge bleiben sichtbar. Ein kostenloses Elementor-Konto kann weiterhin nötig sein. Atomic-/V4-spezifische Ansichten werden von diesen Werkzeugen für die klassische Oberfläche nicht abgedeckt.

Alle Purify-Anpassungen lassen sich auf der Einstellungsseite oder im eigenen Profil für die aktuelle Anmeldung 15 Minuten pausieren. Website-Einstellungen und andere Nutzer bleiben unverändert. Ein signierter HttpOnly-Cookie bindet die Pause an Website und Anmeldung, läuft automatisch ab und wird nicht in der Datenbank gespeichert. Danach setzt der nächste Seitenaufruf die Bereinigung fort; offene Editor-Tabs werden nie automatisch neu geladen. Vor dem Neuladen bitte Änderungen speichern.

Auf der Einstellungsseite lassen sich lokale Supportinformationen öffnen und kopieren. Versionen und aktive Optionen sind enthalten; Website-Adressen, Nutzerdaten, Anmeldetoken und Inhalte fehlen. „Auf dieser Seite nicht geprüft“ kennzeichnet eine konkrete Prüfgrenze und keinen fehlgeschlagenen Kompatibilitätstest. Es erfolgt keine Übertragung an einen externen Dienst. Ist kein Zwischenablagezugriff möglich, den Text markieren und manuell kopieren.

Die Purify-Einstellungen befinden sich bei aktivem Elementor unter Elementor → Purify Elementor, sonst unter Einstellungen → Purify Elementor. Bisherige Einstellungslinks bleiben nutzbar. Es gibt keinen dauerhaften Purify-Eintrag in der Admin-Toolbar; nur während einer aktiven Pause erscheint ein kompakter Hinweis mit Fortsetzungsmöglichkeit. Upgrade-Werbekacheln in der Seitenleiste der Elementor-Startseite werden bei eingeschalteter Werbebereinigung ausgeblendet.

## So sieht es aus

### Website-Einstellungen, Ausgangsprofile und persönliche Vorlieben auf einer Seite.

![Website-Einstellungen und persönliche Editor-Vorlieben getrennt verwalten](https://raw.githubusercontent.com/deckerweb/purify-elementor/main/docs/screenshots/settings-de.png)

### Die kompakte Ansicht zeigt dieselben Widgets mit flacheren Kacheln.

![Kompakte Widgetübersicht im Elementor-Editor neben einer neutralen Beispielseite](https://raw.githubusercontent.com/deckerweb/purify-elementor/main/docs/screenshots/compact-de.png)

### Die Pause gilt nur für diese Anmeldung. In der Toolbar lässt sie sich jederzeit beenden.

![Aktive persönliche Bereinigungspause mit Fortsetzen in der Toolbar](https://raw.githubusercontent.com/deckerweb/purify-elementor/main/docs/screenshots/pause-de.png)

### Lokale Diagnose mit Versionen und Prüfgrenzen, ohne Website-Adresse oder Nutzerdaten.

![Aufgeklappte lokale Supportinformationen mit Kopierknopf](https://raw.githubusercontent.com/deckerweb/purify-elementor/main/docs/screenshots/diagnostic-de.png)

## Grenzen

Die Bereinigung arbeitet mit passenden Elementor-Hooks und eindeutig zugeordneten Werbeelementen. Neue Elementor-Versionen schalten sie nicht pauschal ab; fehlende Einzelziele werden übersprungen. Atomic-/V4- und Drittanbieter-Werbung wird nicht vollständig abgedeckt. Technische, Lizenz- und Sicherheitsmeldungen sowie nutzbare Werkzeuge bleiben erhalten. Pro4.3.1/4.3.2 wurden ausschließlich anhand ihrer Quellen und der Schutzlogik geprüft, nicht vollständig auf einer realen Pro-Website.

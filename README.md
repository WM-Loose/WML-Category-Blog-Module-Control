# WML Category Blog or Category List Module Control

**Joomla System Plugin · Version 1.2.0 · by WM-Loose Webdesign & Medien**
![WML Category Blog or Category List Module Control – Joomla 6 Plugin](wml-category-blog-module-control.png)
[Deutsch](#deutsch) · [English](#english)

---

## Deutsch

### Zweck

**WML Category Blog or Category List Module Control** steuert die Ausgabe ausgewählter Joomla-Module und ganzer Modulpositionen in Verbindung mit einem Kategorieblog oder Kategorieliste.

Konfigurierte Module oder Modulpositionen bleiben auf der Kategorieblog oder Kategorieliste-Übersicht sichtbar. Auf den zugehörigen Einzelbeitragsseiten wird ihre Ausgabe unterdrückt, wenn Joomla dort dieselbe Menü-ID wie beim konfigurierten Kategorieblog oder Kategorieliste verwendet.

Das Plugin ermöglicht damit eine gezielte Steuerung der Modulausgabe, ohne zusätzliche Menüpunkte oder manuelle CSS-Ausblendungen.

### Funktionen

- Steuerung einzelner Joomla-Module über ihre Modul-ID.
- Steuerung sämtlicher Module einer ausgewählten Modulposition.
- Auswahl der Modulposition über ein Dropdown.
- Berücksichtigung der in installierten Frontend-Templates definierten Modulpositionen sowie bereits verwendeter Frontend-Modulpositionen.
- Mehrere Regeln können angelegt werden.
- Die Menüauswahl ist auf veröffentlichte Menüeinträge des Typs **Beiträge → Kategorieblog oder Kategorieliste** beschränkt.
- Konfigurierte Module und Modulpositionen bleiben auf der Kategorieblog oder Kategorieliste-Übersicht sichtbar.
- Die Ausgabe wird auf den zugehörigen Einzelbeitragsseiten ausgeblendet.
- Leere Astroid-Modulpositionscontainer werden entfernt.
- Leere Astroid-Spalten werden entfernt, wenn sie keine weiteren Inhalte enthalten.
- Verbleibende Astroid-Spalten werden in Desktop-Layouts proportional verbreitert.
- Deutsche und englische Backend-Texte.

### Voraussetzungen

- Joomla 6.x
- Ein Joomla-Menüeintrag vom Typ **Beiträge → Kategorieblog oder Kategorieliste**
- Ein Modul oder eine Modulposition, die dem Kategorieblog oder Kategorieliste zugeordnet ist
- Für die automatische Bereinigung und Anpassung der Spalten: Astroid Framework

Das Plugin wurde mit Joomla 6 und dem Astroid Framework getestet. Andere Template-Frameworks können die Modulsteuerung nutzen; die spezielle Bereinigung und Anpassung der Astroid-Spalten ist auf die entsprechende Astroid-Struktur ausgelegt.

### Installation

1. Das Installationspaket `plg_system_wml_category_blog_module_control_v1.2.0.zip` über **System → Installieren → Erweiterungen** installieren.
2. Unter **System → Plugins** das Plugin **WML Category Blog or Category List Module Control** öffnen und aktivieren.
3. Unter **Kategorieblog oder Kategorieliste-Regeln** eine neue Regel hinzufügen.
4. Entweder die ID eines einzelnen Joomla-Moduls eintragen oder eine Modulposition auswählen.
5. Den passenden Kategorieblog oder Kategorieliste-Menüeintrag auswählen.
6. Das Modul wie gewohnt dem Kategorieblog oder Kategorieliste-Menüeintrag zuweisen und die Einstellungen speichern.
7. Cache leeren und sowohl die Kategorieblog oder Kategorieliste- als auch die Einzelbeitragsansicht prüfen.

### Funktionsweise und Hinweise

- Das Plugin arbeitet im Frontend und bei `com_content`.
- Auf der Kategorieblog oder Kategorieliste-Ansicht wird die Modulausgabe nicht verändert.
- Auf den zugehörigen Einzelbeitragsseiten wird die Ausgabe der konfigurierten Module beziehungsweise Modulpositionen unterdrückt.
- Pro Regel wird entweder eine Modul-ID oder eine Modulposition festgelegt.
- Bei einer Modul-ID wird nur das betreffende Modul ausgeblendet.
- Bei einer Modulposition werden alle Module dieser Position ausgeblendet.
- Das Plugin ändert weder Menü- noch Modulzuweisungen und löscht keine Inhalte.
- Die Wirkung hängt davon ab, dass Joomla auf der Einzelbeitragsseite die Menü-ID des Kategorieblog oder Kategorielistes übernimmt.
- Leere Astroid-Positionscontainer und dadurch leere Spalten werden im Frontend bereinigt. Enthält eine Spalte noch weitere Inhalte, bleibt sie bestehen.
- Vor dem produktiven Einsatz sollte die Konfiguration mit einer einzelnen Regel getestet werden.

### Änderungsprotokoll

Siehe [CHANGELOG_DE.txt](CHANGELOG_DE.txt) und [CHANGELOG_EN.txt](CHANGELOG_EN.txt).

---

## English

### Purpose

**WML Category Blog or Category List Module Control** controls the output of selected Joomla modules and entire module positions in connection with a category blog or category list.

Configured modules or module positions remain visible on the category blog or category list overview. Their output is suppressed on the corresponding individual article pages when Joomla uses the same menu item ID as the configured category blog or category list.

The plugin provides targeted control over module output without requiring additional menu items or manual CSS hiding.

### Features

- Control individual Joomla modules by module ID.
- Control all modules assigned to a selected module position.
- Select module positions using a dropdown field.
- Includes positions defined in installed frontend template manifests as well as frontend module positions already in use.
- Multiple rules are supported.
- The menu selector is limited to published menu items of type **Articles → Category Blog or Category List**.
- Configured modules and module positions remain visible on the category blog or category list overview.
- Their output is hidden on the corresponding individual article pages.
- Empty Astroid module-position wrappers are removed.
- Empty Astroid columns are removed when they contain no remaining content.
- Remaining Astroid columns are proportionally expanded in desktop layouts.
- German and English backend language files.

### Requirements

- Joomla 6.x
- A Joomla menu item of type **Articles → Category Blog or Category List**
- A module or module position assigned to the category blog or category list
- Astroid Framework for automatic cleanup and column adjustment

The plugin has been tested with Joomla 6 and the Astroid Framework. Other template frameworks can use the module visibility control; the specific cleanup and adjustment of columns is designed for the corresponding Astroid structure.

### Installation

1. Install `plg_system_wml_category_blog_module_control_v1.2.0.zip` via **System → Install → Extensions**.
2. Open **System → Plugins**, find **WML Category Blog or Category List Module Control**, and enable it.
3. Under **Category blog rules**, add a new rule.
4. Either enter the ID of an individual Joomla module or select a module position.
5. Select the relevant category blog or category list menu item.
6. Keep the module assigned to the category blog or category list menu item as usual, then save the settings.
7. Clear the cache and test both the category blog or category list and individual article views.

### Behaviour and notes

- The plugin runs on the frontend and for `com_content`.
- The category blog or category list view is not modified.
- On the corresponding individual article pages, output from configured modules or module positions is suppressed.
- Each rule uses either a module ID or a module position.
- When a module ID is specified, only that module is hidden.
- When a module position is specified, all modules assigned to that position are hidden.
- The plugin does not change menu or module assignments and does not delete content.
- The behaviour depends on Joomla carrying over the category blog or category list menu item ID to the individual article page.
- Empty Astroid module-position wrappers and resulting empty columns are cleaned up in the frontend. A column containing other content remains in place.
- Test the configuration with a single rule before using it in production.

### Changelog

See [CHANGELOG_EN.txt](CHANGELOG_EN.txt) and [CHANGELOG_DE.txt](CHANGELOG_DE.txt).

---

## Repository contents

- `wmmodulecontrol.xml` – Joomla extension manifest
- `services/`, `src/`, `forms/`, `language/` – plugin source files
- `CHANGELOG_DE.txt`, `CHANGELOG_EN.txt` – release history
- `README.txt` – short package notes
- `release/` – installation packages

## License

This project is licensed under the **GNU General Public License v2.0 or later** (`GPL-2.0-or-later`). You may use, study, modify, and redistribute the software under the terms of this license. When distributing modified versions, the applicable GPL conditions must be followed.

The complete license text is available in the [`LICENSE`](LICENSE) file. The license identifier is also declared in the Joomla extension manifest.

## Copyright

Copyright (C) 2026 WM-Loose Webdesign & Medien.

## Author

WM-Loose Webdesign & Medien

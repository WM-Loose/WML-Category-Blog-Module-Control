# WML Category Blog Module Control

**Joomla System Plugin · Version 1.0.0 · by WM-Loose Webdesign & Medien**

[Deutsch](#deutsch) · [English](#english)

---

## Deutsch

### Zweck

**WML Category Blog Module Control** steuert die Ausgabe ausgewählter Joomla-Module in Verbindung mit einem Kategorieblog.

Ein konfiguriertes Modul bleibt auf der Kategorieblog-Übersicht sichtbar. Auf Einzelbeitragsseiten wird seine Ausgabe unterdrückt, wenn Joomla dort dieselbe Menü-ID wie beim konfigurierten Kategorieblog verwendet.

Das Plugin ist bewusst auf diese eine Aufgabe beschränkt: einfach konfigurieren, keine zusätzlichen Menüs und keine manuelle CSS-Ausblendung.

### Funktionen

- Zuordnung über Joomla-Modul-ID und Kategorieblog-Menüeintrag.
- Mehrere Modulzuordnungen möglich.
- Die Menüauswahl ist auf veröffentlichte Menüeinträge des Typs **Beiträge → Kategorieblog** beschränkt.
- Das Modul bleibt auf der Kategorieblog-Ansicht sichtbar.
- Das Modul wird auf Einzelbeiträgen mit derselben Menü-ID ausgeblendet.
- Deutsche und englische Backend-Texte.

### Voraussetzungen

- Joomla 5.x oder Joomla 6.x
- Ein Joomla-Menüeintrag vom Typ **Beiträge → Kategorieblog**
- Ein Modul, das diesem Menüeintrag regulär zugewiesen ist

Das Plugin wurde für Joomla 6.2.x bereitgestellt. Andere Joomla-Versionen sollten vor dem produktiven Einsatz geprüft werden.

### Installation

1. Das Installationspaket `plg_system_wml_category_blog_module_control_v1.0.0.zip` über **System → Installieren → Erweiterungen** installieren.
2. Unter **System → Plugins** das Plugin **WML Category Blog Module Control** öffnen und aktivieren.
3. Unter **Kategorieblog-Regeln** eine Zuordnung hinzufügen.
4. Die Joomla-Modul-ID eintragen.
5. Den passenden Kategorieblog-Menüeintrag auswählen.
6. Das Modul wie gewohnt dem Kategorieblog-Menüeintrag zuweisen und die Einstellungen speichern.
7. Cache leeren und die Kategorieblog- sowie Einzelbeitragsansicht prüfen.

### Funktionsweise und Hinweise

- Das Plugin arbeitet im Frontend und bei `com_content`.
- Auf der Kategorieansicht (`view=category`) wird die Modulausgabe nicht verändert.
- Auf anderen `com_content`-Ansichten wird die Ausgabe des konfigurierten Moduls unterdrückt, wenn die konfigurierte Menü-ID aktiv ist.
- Das Plugin ändert weder Menü- noch Modulzuweisungen und löscht keine Inhalte.
- Die Wirkung hängt davon ab, dass Joomla auf der Einzelbeitragsseite die Menü-ID des Kategorieblogs übernimmt.
- Vor dem produktiven Einsatz sollte die Konfiguration mit einer einzelnen Modulregel getestet werden.

### Änderungsprotokoll

Siehe [CHANGELOG_DE.txt](CHANGELOG_DE.txt) und [CHANGELOG_EN.txt](CHANGELOG_EN.txt).

---

## English

### Purpose

**WML Category Blog Module Control** controls the output of selected Joomla modules in connection with a category blog menu item.

A configured module remains visible on the category blog overview. Its output is suppressed on individual article pages when Joomla uses the same menu item ID as the configured category blog.

The plugin deliberately focuses on this single task: straightforward configuration without additional menu items or manual CSS hiding.

### Features

- Mapping by Joomla module ID and category blog menu item.
- Multiple module mappings are supported.
- The menu selector is limited to published menu items of type **Articles → Category Blog**.
- The module remains visible on the category blog view.
- The module is hidden on individual articles using the same menu item ID.
- German and English backend language strings.

### Requirements

- Joomla 5.x or Joomla 6.x
- A Joomla menu item of type **Articles → Category Blog**
- A module normally assigned to that menu item

The plugin package was prepared for Joomla 6.2.x. Other Joomla versions should be tested before production use.

### Installation

1. Install `plg_system_wml_category_blog_module_control_v1.0.0.zip` via **System → Install → Extensions**.
2. Open **System → Plugins**, find **WML Category Blog Module Control**, and enable it.
3. Under **Category blog rules**, add a mapping.
4. Enter the Joomla module ID.
5. Select the relevant category blog menu item.
6. Keep the module assigned to the category blog menu item as usual, then save the settings.
7. Clear the cache and test both the category blog and individual article views.

### Behaviour and notes

- The plugin runs on the frontend and for `com_content`.
- The category view (`view=category`) is not modified.
- On other `com_content` views, output from the configured module is suppressed when the configured menu item ID is active.
- The plugin does not change menu or module assignments and does not delete content.
- The behaviour depends on Joomla carrying over the category blog menu item ID to the individual article page.
- Test the configuration with a single module rule before using it in production.

### Changelog

See [CHANGELOG_EN.txt](CHANGELOG_EN.txt) and [CHANGELOG_DE.txt](CHANGELOG_DE.txt).

---

## Repository contents

- `wmmodulecontrol.xml` – Joomla extension manifest
- `services/`, `src/`, `forms/`, `language/` – plugin source files
- `CHANGELOG_DE.txt`, `CHANGELOG_EN.txt` – release history
- `README.txt` – short package notes

## License

This project is licensed under the **GNU General Public License v2.0 or later** (`GPL-2.0-or-later`). You may use, study, modify, and redistribute the software under the terms of this license. When distributing modified versions, the applicable GPL conditions must be followed.

The complete license text is available in the [`LICENSE`](LICENSE) file. The license identifier is also declared in the Joomla extension manifest.

## Copyright

Copyright (C) 2026 WM-Loose Webdesign & Medien.

## Author

WM-Loose Webdesign & Medien

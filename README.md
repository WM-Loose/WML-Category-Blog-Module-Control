# WML Category Blog Module Control

**Joomla System Plugin · Version 1.2.0 · by WM-Loose Webdesign & Medien**

![WML Category Blog Module Control – Joomla 6 Plugin](wml-category-blog-module-control.png)

[Deutsch](#deutsch) · [English](#english)

---

## Deutsch

### Zweck

**WML Category Blog Module Control** steuert die Ausgabe ausgewählter Joomla-Module und ganzer Modulpositionen in Verbindung mit Kategorieblog- und Kategorielisten-Menüeinträgen.

Konfigurierte Module oder Modulpositionen bleiben auf den Kategorieübersichten sichtbar. Auf den zugehörigen Einzelbeitragsseiten wird ihre Ausgabe unterdrückt, wenn Joomla dort dieselbe Menü-ID wie beim konfigurierten Kategorie-Menüeintrag verwendet.

### Funktionen

- Steuerung einzelner Joomla-Module über ihre Modul-ID.
- Steuerung sämtlicher Module einer ausgewählten Modulposition.
- Auswahl der Modulposition über ein Dropdown.
- Berücksichtigung der in installierten Frontend-Templates definierten Modulpositionen sowie bereits verwendeter Frontend-Modulpositionen.
- Mehrere Regeln können angelegt werden.
- Die Menüauswahl umfasst veröffentlichte Menüeinträge vom Typ **Beiträge → Kategorieblog** und **Beiträge → Kategorieliste**.
- Kategorieübersichten bleiben unverändert; konfigurierte Module und Modulpositionen werden auf den zugehörigen Einzelbeitragsseiten ausgeblendet.
- Leere Astroid-Modulpositionscontainer und tatsächlich leere Astroid-Spalten werden bereinigt; verbleibende Spalten werden in Desktop-Layouts proportional verbreitert.
- Deutsche und englische Backend-Texte.

### Voraussetzungen

- Joomla 6.x
- Ein Joomla-Menüeintrag vom Typ **Beiträge → Kategorieblog** oder **Beiträge → Kategorieliste**
- Ein Modul oder eine Modulposition, die dem betreffenden Menüeintrag zugeordnet ist
- Astroid Framework für die spezielle Bereinigung und Anpassung der Astroid-Spalten

### Installation

1. Das Installationspaket `plg_system_wml_category_blog_module_control_v1.2.0.zip` über **System → Installieren → Erweiterungen** installieren.
2. Unter **System → Plugins** das Plugin **WML Category Blog Module Control** aktivieren.
3. Eine Regel hinzufügen und entweder eine Modul-ID oder eine Modulposition festlegen.
4. Den passenden Kategorieblog- oder Kategorielisten-Menüeintrag auswählen.
5. Cache leeren und Kategorieübersicht sowie zugehörige Einzelbeitragsseiten prüfen.

Das Update kann direkt über die bestehende Installation erfolgen. Der Plugin-Elementname bleibt `wmmodulecontrol`.

### Änderungsprotokoll

Siehe [CHANGELOG_DE.txt](CHANGELOG_DE.txt) und [CHANGELOG_EN.txt](CHANGELOG_EN.txt).

---

## English

### Purpose

**WML Category Blog Module Control** controls selected Joomla modules and entire module positions in connection with Category Blog and Category List menu items.

Configured modules and positions remain visible on category overview pages. Their output is suppressed on the corresponding individual article pages when Joomla uses the same menu item ID as the configured category menu item.

### Features

- Control individual Joomla modules by module ID.
- Control all modules assigned to a selected module position.
- Select module positions using a dropdown field.
- Includes positions defined in installed frontend template manifests and frontend module positions already in use.
- Multiple rules are supported.
- The menu selector includes published **Articles → Category Blog** and **Articles → Category List** menu items.
- Category overview pages remain unchanged; configured modules and positions are hidden on the corresponding individual article pages.
- Empty Astroid module-position wrappers and genuinely empty Astroid columns are cleaned up; remaining columns are proportionally expanded in desktop layouts.
- German and English backend language files.

### Requirements

- Joomla 6.x
- A Joomla menu item of type **Articles → Category Blog** or **Articles → Category List**
- A module or module position assigned to the relevant menu item
- Astroid Framework for the specific Astroid cleanup and column adjustment

### Installation

1. Install `plg_system_wml_category_blog_module_control_v1.2.0.zip` via **System → Install → Extensions**.
2. Open **System → Plugins** and enable **WML Category Blog Module Control**.
3. Add a rule and specify either a module ID or a module position.
4. Select the relevant Category Blog or Category List menu item.
5. Clear the cache and test the category overview and corresponding individual article pages.

The package can be installed directly over the existing version. The plugin element name remains `wmmodulecontrol`.

### Changelog

See [CHANGELOG_EN.txt](CHANGELOG_EN.txt) and [CHANGELOG_DE.txt](CHANGELOG_DE.txt).

---

## Repository contents

- `wmmodulecontrol.xml` – Joomla extension manifest
- `services/`, `src/`, `forms/`, `language/` – plugin source files
- `CHANGELOG_DE.txt`, `CHANGELOG_EN.txt` – release history
- `release/` – installation packages

## License

This project is licensed under the **GNU General Public License v2.0 or later** (`GPL-2.0-or-later`). The complete license text is available in [LICENSE](LICENSE).

## Copyright

Copyright (C) 2026 WM-Loose Webdesign & Medien.

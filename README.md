# WML Category Blog Module Control

**Joomla System Plugin · Version 2.0.0 · by WM-Loose Webdesign & Medien**

![WML Category Blog Module Control – Joomla 6 Plugin](wml-category-blog-module-control.png)

[Deutsch](#deutsch) · [English](#english)

---

## Deutsch

### Download und Installation

**Wichtig:** Das offizielle Joomla-Installationspaket findest du unter [Releases – Version 2.0.0](https://github.com/WM-Loose/WML-Category-Blog-Module-Control/releases/latest).

Bitte lade dort die ZIP-Datei unter **Assets** herunter und installiere sie über **System → Installieren → Erweiterungen**.

Der Download über **Code → Download ZIP** enthält den gesamten Repository-Inhalt und ist nicht der vorgesehene Download für die Plugin-Installation.

### Zweck

**WML Category Blog Module Control** steuert die Ausgabe ausgewählter Joomla-Module und ganzer Modulpositionen in Verbindung mit Kategorieblog- und Kategorielisten-Menüeinträgen.

Konfigurierte Module oder Modulpositionen bleiben auf den Kategorieübersichten sichtbar. Auf den zugehörigen Einzelbeitragsseiten wird ihre Ausgabe unterdrückt, wenn Joomla dort dieselbe Menü-ID wie beim konfigurierten Kategorie-Menüeintrag verwendet. Zusätzlich können einzelne Beiträge gezielt von den Regeln ausgenommen werden.

### Funktionen

- Steuerung einzelner Joomla-Module über ihre Modul-ID.
- Steuerung sämtlicher Module einer ausgewählten Modulposition.
- Auswahl der Modulposition über ein Dropdown.
- Berücksichtigung der in installierten Frontend-Templates definierten Modulpositionen sowie bereits verwendeter Frontend-Modulpositionen.
- Mehrere Regeln können angelegt werden.
- Die Menüauswahl umfasst veröffentlichte Menüeinträge vom Typ **Beiträge → Kategorieblog** und **Beiträge → Kategorieliste**.
- Kategorieübersichten bleiben unverändert; konfigurierte Module und Modulpositionen werden auf den zugehörigen Einzelbeitragsseiten ausgeblendet.
- **Beitragsausnahmen:** Einzelne Beiträge können gezielt von der Modulsteuerung ausgeschlossen werden.
- **Modul-Ausnahmen für Beiträge:** Auf ausgewählten Beiträgen können zuvor ausgeblendete Module oder Modulpositionen wieder eingeblendet werden.
- **Grafische, aufklappbare Konfigurationsübersicht:** Menüzuordnungen, ausgeschlossene Module und Modulpositionen sowie Beitragsausnahmen und wieder eingeblendete Module sind übersichtlich einsehbar.
- Leere Astroid-Modulpositionscontainer und tatsächlich leere Astroid-Spalten werden bereinigt; verbleibende Spalten werden in Desktop-Layouts proportional verbreitert.
- Deutsche und englische Backend-Texte.

### Bedienkonzept

Das Plugin wurde bewusst so gestaltet, dass die Konfiguration möglichst einfach und intuitiv bleibt. Die aufklappbare Übersicht sorgt zugleich für Transparenz: Auch Anwender ohne spezielle technische Kenntnisse können die vorhandenen Zuordnungen und Regeln nachvollziehen und ihre Einstellungen übersichtlich verwalten.

### Voraussetzungen

- Joomla 6.x
- Ein Joomla-Menüeintrag vom Typ **Beiträge → Kategorieblog** oder **Beiträge → Kategorieliste**
- Ein Modul oder eine Modulposition, die dem betreffenden Menüeintrag zugeordnet ist
- Astroid Framework für die spezielle Bereinigung und Anpassung der Astroid-Spalten

### Installation

1. Das Installationspaket `plg_system_wml_category_blog_module_control_v2.0.0.zip` über **System → Installieren → Erweiterungen** installieren.
2. Unter **System → Plugins** das Plugin **WML Category Blog Module Control** aktivieren.
3. Eine Regel hinzufügen und entweder eine Modul-ID oder eine Modulposition festlegen.
4. Den passenden Kategorieblog- oder Kategorielisten-Menüeintrag auswählen.
5. Bei Bedarf Beitragsausnahmen konfigurieren.
6. Cache leeren und Kategorieübersicht sowie zugehörige Einzelbeitragsseiten prüfen.

Das Update kann direkt über die bestehende Installation erfolgen. Der Plugin-Elementname bleibt `wmmodulecontrol`.

### Änderungsprotokoll

Siehe [CHANGELOG_DE.txt](CHANGELOG_DE.txt) und [CHANGELOG_EN.txt](CHANGELOG_EN.txt).

---

## English

### Download and Installation

**Important:** The official Joomla installation package is available under [Releases – Version 2.0.0](https://github.com/WM-Loose/WML-Category-Blog-Module-Control/releases/latest).

Download the ZIP file listed under **Assets** and install it via **System → Install → Extensions**.

The **Code → Download ZIP** option contains the entire repository and is not the recommended download for installing the plugin.

### Purpose

**WML Category Blog Module Control** controls selected Joomla modules and entire module positions in connection with Category Blog and Category List menu items.

Configured modules and positions remain visible on category overview pages. Their output is suppressed on the corresponding individual article pages when Joomla uses the same menu item ID as the configured category menu item. Individual articles can also be specifically excluded from the control rules.

### Features

- Control individual Joomla modules by module ID.
- Control all modules assigned to a selected module position.
- Select module positions using a dropdown field.
- Includes positions defined in installed frontend template manifests and frontend module positions already in use.
- Multiple rules are supported.
- The menu selector includes published **Articles → Category Blog** and **Articles → Category List** menu items.
- Category overview pages remain unchanged; configured modules and positions are hidden on the corresponding individual article pages.
- **Article exclusions:** Individual articles can be specifically excluded from the module control rules.
- **Article-specific module exceptions:** Modules or module positions that are normally hidden can be made visible again on selected articles.
- **Graphical, expandable configuration overview:** Menu assignments, excluded modules and module positions, article exclusions, and modules made visible again are presented in a clear overview.
- Empty Astroid module-position wrappers and genuinely empty Astroid columns are cleaned up; remaining columns are proportionally expanded in desktop layouts.
- German and English backend language files.

### Design approach

The plugin is deliberately designed to be as simple and intuitive as possible. Its expandable overview provides transparency at the same time, allowing everyday Joomla users to understand the configured assignments and rules and manage their settings without unnecessary complexity.

### Requirements

- Joomla 6.x
- A Joomla menu item of type **Articles → Category Blog** or **Articles → Category List**
- A module or module position assigned to the relevant menu item
- Astroid Framework for the specific Astroid cleanup and column adjustment

### Installation

1. Install `plg_system_wml_category_blog_module_control_v2.0.0.zip` via **System → Install → Extensions**.
2. Open **System → Plugins** and enable **WML Category Blog Module Control**.
3. Add a rule and specify either a module ID or a module position.
4. Select the relevant Category Blog or Category List menu item.
5. Configure article exceptions as required.
6. Clear the cache and test the category overview and corresponding individual article pages.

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

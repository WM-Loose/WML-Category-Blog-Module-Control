WML Category Blog Module Control 1.1.0

Joomla System Plugin

New in 1.1.0:
- Rules can target individual Joomla modules by module ID or all modules in a selected module position.
- The module-position setting is a native dropdown. It starts with “Keine” and lists positions declared in installed frontend template manifests, supplemented by positions already used by frontend modules in the Joomla database.
- On related individual article pages, configured modules and positions are suppressed.
- Empty Astroid module-position wrappers are removed. An Astroid column is removed only when it has no remaining content; remaining columns expand proportionally on desktop layouts.
- The existing category-blog display and module-ID rules are retained.

Installation:
Install this ZIP via System -> Install -> Extensions. The existing plugin can be updated directly; its plugin element name remains wmmodulecontrol.

For each rule, enter a module ID or select a module position, then select the related category blog menu item. “Keine” means that no module position is selected.

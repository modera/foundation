# UPGRADE GUIDE, 6.x

## 6.0.0 (not released yet, in development)

* Follow `UPGRADE` instructions from https://github.com/symfony/symfony/tree/6.4
* Icons of menu items and sections:
  * A class of your own implementing `MjrIntegrationBundle\Menu\MenuItemInterface`,
    `BackendToolsBundle\Section\SectionInterface`, `BackendToolsSettingsBundle\Section\SectionInterface` or
    `BackendSecurityBundle\Section\SectionInterface` must implement `getIcon(): ?string`, the icon as
    `<prefix>:<name>` (e.g. `Icon\Glyph::icon($icon)`, or null).
  * The constructor argument holding the icon is now `$icon` (was `$glyph` in `MenuItem`, `Tools Section`,
    `StandardSection`, `GroupSection`, `$glyphIcon` in the Security `Section`); it matters only when passed by
    name.
  * A bare name given as an icon (`<name>`: no prefix, no `@`) is no icon by default. Write it explicitly
    (`fa:<name>`, `fas:<name>` …) or, until all are, let the project read bare names as FontAwesome's:
    ```yaml
    modera_mjr_integration:
        icons:
            prefix_of_bare_names: fa
    ```
    With that setting a bare name is turned into the FontAwesome glyph on the server; clients that resolved it
    themselves (Settings' `HostPanel.js`) get the ready glyph and keep working.
  * The icons of a bundle's sections and menu items belong in the bundle's configuration, so that a project can
    replace them: an `icons:` node with one key per place, `<prefix>:<name>` by default, handed to the provider:
    ```php
    ->arrayNode('icons')
        ->addDefaultsIfNotSet()
        ->children()
            ->scalarNode('settings_section')->defaultValue('fas:cog')->end()
        ->end()
    ->end()
    ```
    ```yaml
    # the project
    modera_dynamically_configurable_mjr:
        icons:
            settings_section: 'mui:SettingsOutlined'
    ```
    `FontAwesome::resolve('<name>', '<style>')` given to a section keeps working (a ready glyph).

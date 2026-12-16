# CHANGELOG, 6.x

## 6.0.0 (not released yet, in development)

* Symfony >=6.4,<=7.4
* Icons by name (MjrIntegrationBundle): a menu item's or a section's icon is given explicitly, in one of two forms
  told apart by the string itself — a ready ExtJS glyph `<code>@<font>` or an icon font's `<prefix>:<name>`
  (FontAwesome: `{fa,fas,far,fal,fab}:<name>`). A bare `<name>` is read only when the project names the prefix it
  stands for, `modera_mjr_integration.icons.prefix_of_bare_names` (default null: no icon).
  * A bundle that shows an icon takes it from its own configuration, `<bundle>.icons.<place>`, `<prefix>:<name>` by
    default; a project replaces it there. Foundation's: `modera_backend_tools.icons.menu_item` (`fas:wrench`),
    `modera_dynamically_configurable_mjr.icons.settings_section` (`fas:cog`),
    `modera_backend_languages.icons.settings_section` (`fas:language`).
  * `Icon\Glyph::resolve()` turns any form into the ExtJS glyph, `Icon\Glyph::icon()` into `<prefix>:<name>`;
    `Icon\Glyph::register()` adds an icon font (`Icon\IconFontInterface`) under its prefixes, FontAwesome
    (`Icon\FontAwesomeIconFont`) is built in.
  * `Model\FontAwesome::prefixedName()`: the reverse of `resolve()`, a glyph as `<style>:<name>`.
  * `MenuItem`, `BackendToolsBundle\Section\Section`, `BackendToolsSettingsBundle\Section\StandardSection` (and
    `GroupSection`), `BackendSecurityBundle\Section\Section` take the icon in any form (constructor argument
    `$icon`); `getGlyph()` / `getGlyphIcon()` return the glyph made of it, the new `getIcon()` the
    `<prefix>:<name>`, which their interfaces now declare.
  * The client config of menu items, Tools sections, Settings sections and Security sections has `icon`
    (`<prefix>:<name>`) next to `glyph`.

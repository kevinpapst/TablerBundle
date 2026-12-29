# Changelog

## 2.6

### Updated Tabler from 1.4 to 1.8

The bundled assets are now based on `@tabler/core` 1.8. Templates that extend the bundle keep working, but your pages will look different.
The official upgrade guides list all details: [1.5](https://docs.tabler.io/ui/getting-started/upgrade/1-5), [1.6](https://docs.tabler.io/ui/getting-started/upgrade/1-6), [1.7](https://docs.tabler.io/ui/getting-started/upgrade/1-7) and [1.8](https://docs.tabler.io/ui/getting-started/upgrade/1-8).

**Browser support**: the minimum versions are now Chrome/Edge 123, Firefox 128 and Safari 17.5.

**Visual changes** you should check in your application:

- Avatars are round by default
- The system font of the device is used, Inter is no longer part of the default font stack
- The colors `azure`, `pink`, `red`, `orange`, `lime`, `green`, `teal`, `cyan`, `success`, `warning` and `danger` are darker
- `<pre>` has a light background in light mode
- Text badges in navbar links are shown next to the title, instead of floating above it

To get some of the previous defaults back, add this to a stylesheet that is loaded after `tabler.css`:

```css
:root {
    --tblr-font-sans-serif: "Inter Var", Inter, -apple-system, BlinkMacSystemFont, sans-serif;
    --tblr-green: #2fb344;
    --tblr-success: #2fb344;
    --tblr-warning: #f59f00;
}

.avatar {
    --tblr-avatar-border-radius: var(--tblr-border-radius);
}
```

**New option value**: `theme_base` supports `mist`, a gray with a slight green-blue tint.

**Layout**: [templates/layout_vertical.html.twig](templates/layout_vertical.html.twig) adds `data-bs-navbar-position="combined"` to the `<html>` tag if `navbar_condensed` is `false`.
If you copied that template, you have to add the attribute as well, otherwise the sidebar is hidden.

**Custom CSS and Sass**:

- The variables `--tblr-link-color-rgb` and `--tblr-link-hover-color-rgb` were removed. All other `--tblr-*-rgb` variables are deprecated, use `color-mix()` instead
- If you compile Tabler from its Sass sources, you need `@use ... with ()` and an additional PostCSS step, see [customize](docs/customize.md)
- If you load ApexCharts in your application, update it to version 7

### Fixes

- [templates/fullpage.html.twig](templates/fullpage.html.twig) can be used without defining the block `title` or `page_title`

## 2.5

### Security forms allow saved credentials

Browsers and password managers can now fill in saved credentials on the login and password-reset pages:

- Removed `autocomplete="off"` from the forms in [templates/security.html.twig](templates/security.html.twig) and [templates/security/password_reset.html.twig](templates/security/password_reset.html.twig)
- Changed the login password field from `autocomplete="new-password"` to `autocomplete="current-password"`

If your application needs to keep browsers from saving or filling credentials, override the blocks `login_form` or `login_password` and set the attributes yourself.

## 2.1

### Dropdown

In macro `dropdown()`:
- Deprecated the options `menuArrowEnd`, replaced by `menuAlignmentEnd`

## 2.0

### Removed "tabler_asset_version"

- Removed twig function `tabler_asset_version()` 
- Removed `ContextHelper::setAssetVersion()`/`ContextHelper::getAssetVersion()` 
- Removed the options `tabler.options.asset_version`

### Added `url` as `href` replacement for a unified API

The old parameter name 'url' is not deprecated; the recommended parameter name is now 'href'.
Due to the potential scale of usage, we have made this an opt-in feature.

- Added in [templates/components/button.html.twig](templates/components/button.html.twig)
- Added in [templates/components/buttons.html.twig](templates/components/buttons.html.twig)
- Added in [templates/embeds/card_nav_header.html.twig](templates/embeds/card_nav_header.html.twig)
- Added in [templates/embeds/card_vertical_navigation.html.twig](templates/embeds/card_vertical_navigation.html.twig)

### File name convention

Deprecates all legacy **kebab-case** Twig template names. Please use their **snake_case** equivalents:

- Layout horizontal: `layout-horizontal.html.twig` → `layout_horizontal.html.twig`
- Layout vertical: `layout-vertical.html.twig` → `layout_vertical.html.twig`
- Security cover: `security-cover.html.twig` → `security_cover.html.twig`
- Form theme: `layout/form-theme.html.twig` → `layout/form_theme.html.twig`
- Form theme vertical: `layout/form-theme-vertical.html.twig` → `layout/form_theme_vertical.html.twig`
- Form theme horizontal: `layout/form-theme-horizontal.html.twig` → `layout/form_theme_horizontal.html.twig`
- Card vertical navigation : `embeds/card-vertical-navigation.html.twig` → `embeds/card_vertical_navigation.html.twig`

### Progress bar

In macro `progress_bar()`:

- Item value `current` deprecated, replaced by `value`
- Item value `color` should not be "bootstrap classes" value, but it's color directly like `red`, `blue`, ...
- Deprecated the options `backgroundColor` (will be used as extraClass if still defined)
- Deprecated the options `progressSize`  (will be used as extraClass if still defined)

### Progress bars

In macro `progress_bars()`:

- Deprecated the options `backgroundColor` (will be used as extraClass if still defined)

### Avatar

- Deprecated the old macro signature `{% macro avatar(user, size) %}` in favor of `{% macro avatar(options) %}`

### Changed HTML structure 

See https://github.com/kevinpapst/TablerBundle/pull/214

Removed two central HTML container from the layouts
- `<div class="row row-cards">` (this one was a mistake, introduced by us in 1.0) 
- `<section id="{% block page_content_id %}{% endblock %}" class="{% block page_content_class %}content{% endblock %}">`

The `<section>` container is not part of Tabler itself, so we decided to remove it from the layouts.
If you relied on it, you can add this simple workaround:

```twig
{% block page_content_before %}
    <section class="content {% block page_class %}{% endblock %}">
{% endblock %}
{% block page_content_after %}
    </section>
{% endblock %}
```

### New theme options

New config options available, also as getter/setter in ContextHelper:

```yaml
tabler:
    options:
        # if "true" uses javascript to detect the OS mode and ignores dark_mode
        theme_auto: false
        # slate, gray, zinc, neutral, stone
        theme_base: "gray"
        # 0, 0.5, 1, 1.5, 2 | radius in pixels * 4
        theme_radius: 1
        # blue, azure, indigo, purple, pink, red, orange, yellow, lime, green, teal, cyan
        theme_primary: "blue"
```

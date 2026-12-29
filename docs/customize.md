# Customize

There are two ways to change the look of Tabler: overriding CSS variables or compiling Tabler from its Sass sources.

## CSS variables

This is the recommended way, it works with the assets that are shipped with this bundle and does not need a build step.
Everything that Tabler derives from a color (e.g. hover states) follows the new value.

```css
/* public/theme.css */
@import url("https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap");

:root {
    --tblr-primary: #34495e;
    --tblr-success: #2ecc71;
    --tblr-font-sans-serif: Ubuntu, sans-serif;
}
```

Load the file after the bundle styles:

```twig
{# templates/base.html.twig #}
{% extends '@Tabler/layout_vertical.html.twig' %}

{% block stylesheets %}
    {{ parent() }}
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
{% endblock %}
```

Read more in the [Tabler documentation](https://docs.tabler.io/ui/getting-started/customize).

## Sass

If you need to change Sass variables, you have to compile Tabler on your own. This example uses Webpack Encore:

```bash
yarn add --dev @tabler/core@~1.8.7 sass sass-loader@^12 postcss postcss-loader@^6 postcss-prefix-custom-properties
```

Tabler uses the Sass module system, so variables have to be passed with `@use ... with ()`:

```scss
// assets/styles/theme.scss
// All variables available here: https://github.com/tabler/tabler/blob/main/core/scss/_variables.scss
@use '@tabler/core/scss/tabler' with (
    $primary: #34495e,
    $success: #2ecc71,
    $h1-font-size: 2rem,
    $font-family-sans-serif: (Ubuntu, sans-serif),
    $nav-link-color: #a0c0bc
);
```

Then, import it in the first position into your `app.scss` file:

```scss
// assets/styles/app.scss
@use './theme';

// [...]
```

The Sass sources contain variables without the `--tblr-` prefix, which needs to be added by PostCSS:

```js
// postcss.config.js
const prefixCustomProperties = require('postcss-prefix-custom-properties');

module.exports = {
    plugins: [
        (prefixCustomProperties.default ?? prefixCustomProperties)({
            prefix: 'tblr-',
            // these variables belong to other libraries and must not be prefixed
            ignore: [/^--tblr-/, /^--apx-/, /^--bs-/, /^--fc-/, /^--gl-/, /^--litepicker-/, /^--plyr-/, /^--ts-/, '--section-bg'],
        }),
    ],
};
```

Activate both loaders and add the entry in your `webpack.config.js`:

```js
Encore
    // [...]
    .addStyleEntry('app', './assets/styles/app.scss')
    .enableSassLoader()
    .enablePostCssLoader()
;
```

Finally, do not forget to add your `app` entry link in your `base.html.twig`:

```twig
{# templates/base.html.twig #}
{% extends '@Tabler/layout_vertical.html.twig' %}

{% block stylesheets %}
    {{ encore_entry_link_tags('app') }}
{% endblock %}
```

## Next steps

Please go back to the [Tabler bundle documentation](index.md) to find out more about using the theme.

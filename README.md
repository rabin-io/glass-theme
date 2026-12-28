# Glass Theme

Liquid Glass UI component library for Laravel Blade — 54 frosted-glass components with light & dark themes and Alpine.js interactivity.

## Requirements

- PHP 8.2+
- Laravel 11+
- [Alpine.js](https://alpinejs.dev/) (ships automatically with [Livewire](https://livewire.laravel.com/))
- [Tailwind CSS](https://tailwindcss.com/) v4

## Installation

```bash
composer require rabin-io/glass-theme
php artisan glass:install
npm run build
```

The `glass:install` command adds the required `@source` and `@import` directives to your `resources/css/app.css`.

## Usage

All components use the `glass` prefix and automatically adapt to `.glass-theme-dark` (default) and `.glass-theme-light`:

```blade
<x-glass.card>
    <x-glass.button variant="primary">Click me</x-glass.button>
</x-glass.card>
```

```blade
<x-glass.stat-card
    title="Revenue"
    value="$12,345"
    :trend="8.2"
    color="emerald"
/>
```

```blade
<x-glass.dialog title="Confirm Action">
    <x-slot:trigger>
        <x-glass.button>Open Dialog</x-glass.button>
    </x-slot:trigger>
    <p>Are you sure you want to proceed?</p>
</x-glass.dialog>
```

## Available Components (54)

| Component | Component | Component |
|-----------|-----------|-----------|
| `<x-glass.accordion>` | `<x-glass.activity-item>` | `<x-glass.alert>` |
| `<x-glass.alert-dialog>` | `<x-glass.avatar>` | `<x-glass.badge>` |
| `<x-glass.bar-chart>` | `<x-glass.breadcrumb>` | `<x-glass.button>` |
| `<x-glass.card>` | `<x-glass.carousel>` | `<x-glass.checkbox>` |
| `<x-glass.chip>` | `<x-glass.color-picker>` | `<x-glass.command>` |
| `<x-glass.dialog>` | `<x-glass.dock>` | `<x-glass.dropdown>` |
| `<x-glass.empty-state>` | `<x-glass.file-upload>` | `<x-glass.gauge>` |
| `<x-glass.input>` | `<x-glass.morph-card>` | `<x-glass.navbar>` |
| `<x-glass.notification>` | `<x-glass.pagination>` | `<x-glass.popover>` |
| `<x-glass.progress>` | `<x-glass.quick-action>` | `<x-glass.radio>` |
| `<x-glass.rating>` | `<x-glass.ripple>` | `<x-glass.scroll-area>` |
| `<x-glass.segmented-control>` | `<x-glass.select>` | `<x-glass.separator>` |
| `<x-glass.sheet>` | `<x-glass.skeleton>` | `<x-glass.slider>` |
| `<x-glass.sparkline>` | `<x-glass.stat-card>` | `<x-glass.status-badge>` |
| `<x-glass.stepper>` | `<x-glass.switch>` | `<x-glass.table>` |
| `<x-glass.tabs>` | `<x-glass.textarea>` | `<x-glass.timeline>` |
| `<x-glass.tooltip>` | `<x-glass.trend-badge>` | `<x-glass.widget-calendar>` |
| `<x-glass.widget-clock>` | `<x-glass.widget-stocks>` | `<x-glass.widget-weather>` |

## Component Preview & Snippets Generator

Generate embeddable light & dark HTML snippets for every component along with a self-contained interactive preview page:

```bash
composer preview
# or with a custom output directory:
php scripts/generate-preview.php --out=preview
```

This generates:

- `preview/index.html` — interactive preview page showing all 54 components in side-by-side **Light + Dark** mode with live blur/saturation controls, category filters, and copyable Blade code
- `preview/snippets/{component}.dark.html` & `{component}.light.html` — standalone rendered HTML snippets ready to include in any preview or documentation page
- `preview/snippets/{component}.blade.php` — copy-ready Blade usage snippet per component
- `preview/manifest.json` — machine-readable catalog indexing every component and snippet path

## Customization

### CSS Variables

The theme is driven by CSS custom properties in `glass.css`. Override them in your own CSS:

```css
:root {
    --glass-page-bg: #0a0a0f;
    --glass-blur: 20px;
    --glass-saturation: 1.8;
    --glass-border: rgba(255, 255, 255, 0.16);
}
```

### View Overrides

To customize a specific component, publish it to your project:

```bash
mkdir -p resources/views/components/glass
cp vendor/rabin-io/glass-theme/resources/views/components/glass/button.blade.php resources/views/components/glass/button.blade.php
```

Components in `resources/views/components/glass/` take priority over the package versions.

## Uninstall

```bash
php artisan glass:uninstall
composer remove rabin-io/glass-theme
npm run build
```

## License

MIT

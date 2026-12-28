#!/usr/bin/env php
<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Orchestra\Testbench\Foundation\Application;
use RabinIo\GlassTheme\GlassThemeServiceProvider;

$rootDir = dirname(__DIR__);
require $rootDir.'/vendor/autoload.php';

// Parse CLI flags (--out=path)
$outDir = $rootDir.'/preview';
foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--out=')) {
        $outDir = substr($arg, 6);
        if (! str_starts_with($outDir, '/')) {
            $outDir = $rootDir.'/'.$outDir;
        }
    }
}

// Boot Laravel + Blade with GlassThemeServiceProvider
Application::create(
    options: [
        'extra' => [
            'providers' => [GlassThemeServiceProvider::class],
        ],
    ]
);

/**
 * Showcase catalog for every <x-glass.*> component.
 * Keys must match resources/views/components/glass/{slug}.blade.php 1:1.
 * Use {{MODE}} in IDs/names that must be unique when dark & light render side-by-side.
 */
$catalog = [
    // ── Surfaces & Layout ──────────────────────────────────────────
    'card' => [
        'title' => 'Card',
        'category' => 'Surfaces & Layout',
        'blade' => <<<'BLADE'
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full">
    <x-glass.card class="p-4" :glow="true" color="cyan">
        <p class="text-sm font-semibold" style="color: var(--glass-text);">Default Glass Card</p>
        <p class="text-xs mt-1" style="color: var(--glass-text-muted);">Directional liquid sheen with top specular edge.</p>
    </x-glass.card>
    <x-glass.card variant="strong" class="p-4">
        <p class="text-sm font-semibold" style="color: var(--glass-text);">Strong Surface</p>
        <p class="text-xs mt-1" style="color: var(--glass-text-muted);">Higher opacity and deeper blur for emphasis.</p>
    </x-glass.card>
</div>
BLADE,
    ],
    'morph-card' => [
        'title' => 'Morph Card',
        'category' => 'Surfaces & Layout',
        'blade' => <<<'BLADE'
<x-glass.morph-card color="purple" class="w-full max-w-xs">
    <div class="p-5">
        <p class="text-sm font-semibold" style="color: var(--glass-text);">Hover to Refract</p>
        <p class="text-xs mt-1" style="color: var(--glass-text-muted);">Move pointer across the card to track the fluid glow.</p>
    </div>
</x-glass.morph-card>
BLADE,
    ],
    'accordion' => [
        'title' => 'Accordion',
        'category' => 'Surfaces & Layout',
        'blade' => <<<'BLADE'
<x-glass.accordion
    class="w-full"
    :exclusive="true"
    name="faq-{{MODE}}"
    :items="[
        ['title' => 'What is Liquid Glass?', 'content' => 'Layered translucent surfaces with directional sheen, specular highlights, and dynamic backdrop blur.', 'open' => true],
        ['title' => 'Does it support light mode?', 'content' => 'Yes — every token adapts seamlessly between frosted dark obsidian and luminous white light mode.'],
    ]"
/>
BLADE,
    ],
    'carousel' => [
        'title' => 'Carousel',
        'category' => 'Surfaces & Layout',
        'blade' => <<<'BLADE'
<x-glass.carousel
    class="w-full"
    :slides="[
        ['badge' => 'Optical', 'color' => 'cyan', 'title' => 'Refractive Surfaces', 'description' => 'Crisp top specular rims with subtle bottom depth shading.'],
        ['badge' => 'Adaptive', 'color' => 'purple', 'title' => 'Light & Dark Parity', 'description' => 'Tuned contrast ratios and luminous frosted glass in both themes.'],
        ['badge' => 'Interactive', 'color' => 'emerald', 'title' => 'Alpine.js Powered', 'description' => 'Lightweight transitions without heavy runtime bundles.'],
    ]"
/>
BLADE,
    ],
    'scroll-area' => [
        'title' => 'Scroll Area',
        'category' => 'Surfaces & Layout',
        'blade' => <<<'BLADE'
<x-glass.scroll-area maxHeight="120px" class="w-full glass-surface-subtle rounded-xl p-3 space-y-2">
    @foreach(['System initialized', 'Cache warmed (14 ms)', 'Cluster synced', 'Snapshot archived', 'Health checks green', 'Metrics flushed'] as $line)
        <div class="text-xs px-2.5 py-1.5 rounded-lg glass-surface-subtle" style="color: var(--glass-text-muted);">{{ $line }}</div>
    @endforeach
</x-glass.scroll-area>
BLADE,
    ],
    'separator' => [
        'title' => 'Separator',
        'category' => 'Surfaces & Layout',
        'blade' => <<<'BLADE'
<div class="w-full space-y-3">
    <p class="text-xs" style="color: var(--glass-text-muted);">Horizontal gradient divider</p>
    <x-glass.separator />
    <div class="flex items-center gap-3 h-6 text-xs" style="color: var(--glass-text-muted);">
        <span>Overview</span>
        <x-glass.separator orientation="vertical" />
        <span>Metrics</span>
        <x-glass.separator orientation="vertical" />
        <span>Settings</span>
    </div>
</div>
BLADE,
    ],
    'empty-state' => [
        'title' => 'Empty State',
        'category' => 'Surfaces & Layout',
        'blade' => <<<'BLADE'
<x-glass.empty-state
    class="w-full"
    variant="inbox"
    title="No deployments yet"
    description="Connect a repository to trigger your first automated rollout."
>
    <x-slot:action>
        <x-glass.button variant="primary" size="sm" :glow="true">New Deployment</x-glass.button>
    </x-slot:action>
</x-glass.empty-state>
BLADE,
    ],

    // ── Buttons & Actions ──────────────────────────────────────────
    'button' => [
        'title' => 'Button',
        'category' => 'Buttons & Actions',
        'blade' => <<<'BLADE'
<div class="flex flex-wrap items-center gap-2">
    <x-glass.button variant="primary" :glow="true">Primary</x-glass.button>
    <x-glass.button>Default</x-glass.button>
    <x-glass.button variant="secondary">Secondary</x-glass.button>
    <x-glass.button variant="outline">Outline</x-glass.button>
    <x-glass.button variant="ghost">Ghost</x-glass.button>
    <x-glass.button variant="success" :pill="true">Success</x-glass.button>
    <x-glass.button variant="destructive">Delete</x-glass.button>
    <x-glass.button :loading="true" size="sm">Saving</x-glass.button>
</div>
BLADE,
    ],
    'segmented-control' => [
        'title' => 'Segmented Control',
        'category' => 'Buttons & Actions',
        'blade' => <<<'BLADE'
<x-glass.segmented-control
    active="recent"
    :options="[
        ['value' => 'all', 'label' => 'All'],
        ['value' => 'recent', 'label' => 'Recent'],
        ['value' => 'favorites', 'label' => 'Favorites'],
    ]"
/>
BLADE,
    ],
    'chip' => [
        'title' => 'Chip',
        'category' => 'Buttons & Actions',
        'blade' => <<<'BLADE'
<div class="flex flex-wrap items-center gap-2">
    <x-glass.chip :active="true">All</x-glass.chip>
    <x-glass.chip color="cyan" :active="true">Liquid Glass</x-glass.chip>
    <x-glass.chip color="emerald">Production</x-glass.chip>
    <x-glass.chip color="purple" :removable="true">Removable</x-glass.chip>
    <x-glass.chip color="amber" size="sm">Beta</x-glass.chip>
</div>
BLADE,
    ],
    'dropdown' => [
        'title' => 'Dropdown',
        'category' => 'Buttons & Actions',
        'blade' => <<<'BLADE'
<x-glass.dropdown
    :items="[
        ['label' => 'Edit Profile', 'shortcut' => '⌘E'],
        ['label' => 'Preferences', 'shortcut' => '⌘,'],
        ['separator' => true],
        ['label' => 'Sign Out', 'danger' => true],
    ]"
>
    <x-slot:trigger>
        <x-glass.button>Account Menu ▾</x-glass.button>
    </x-slot:trigger>
</x-glass.dropdown>
BLADE,
    ],
    'quick-action' => [
        'title' => 'Quick Action',
        'category' => 'Buttons & Actions',
        'blade' => <<<'BLADE'
<div class="grid grid-cols-3 gap-2.5 w-full max-w-xs">
    <x-glass.quick-action label="Deploy" color="cyan">
        <x-slot:icon><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58" /></svg></x-slot:icon>
    </x-glass.quick-action>
    <x-glass.quick-action label="Logs" color="purple">
        <x-slot:icon><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg></x-slot:icon>
    </x-glass.quick-action>
    <x-glass.quick-action label="Scale" color="emerald">
        <x-slot:icon><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" /></svg></x-slot:icon>
    </x-glass.quick-action>
</div>
BLADE,
    ],
    'ripple' => [
        'title' => 'Ripple',
        'category' => 'Buttons & Actions',
        'blade' => <<<'BLADE'
<x-glass.ripple color="cyan" class="glass-surface glass-highlight rounded-2xl px-6 py-4 cursor-pointer select-none">
    <p class="text-sm font-medium" style="color: var(--glass-text);">Click anywhere for liquid ripple</p>
</x-glass.ripple>
BLADE,
    ],

    // ── Forms & Inputs ─────────────────────────────────────────────
    'input' => [
        'title' => 'Input',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<div class="w-full max-w-xs space-y-3">
    <x-glass.input label="Email address" type="email" placeholder="you@example.com" />
    <x-glass.input label="API Key" placeholder="sk_live_..." error="Key must be at least 16 characters." />
</div>
BLADE,
    ],
    'textarea' => [
        'title' => 'Textarea',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<x-glass.textarea class="w-full max-w-xs" label="Release Notes" placeholder="Describe what changed..." :maxlength="240" :rows="3" />
BLADE,
    ],
    'select' => [
        'title' => 'Select',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<x-glass.select
    class="w-full max-w-xs"
    label="Region"
    value="us-east"
    :options="[
        ['value' => 'us-east', 'label' => 'US East (Virginia)'],
        ['value' => 'eu-west', 'label' => 'EU West (Frankfurt)'],
        ['value' => 'ap-south', 'label' => 'AP South (Tokyo)'],
    ]"
/>
BLADE,
    ],
    'checkbox' => [
        'title' => 'Checkbox',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<div class="space-y-2.5">
    <x-glass.checkbox label="Enable telemetry" :checked="true" color="cyan" />
    <x-glass.checkbox label="Auto-update previews" :checked="false" color="purple" />
</div>
BLADE,
    ],
    'radio' => [
        'title' => 'Radio',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<div class="space-y-2.5">
    <x-glass.radio name="plan-{{MODE}}" value="personal" label="Personal Workspace" :checked="true" color="cyan" />
    <x-glass.radio name="plan-{{MODE}}" value="team" label="Team Cluster" color="cyan" />
</div>
BLADE,
    ],
    'switch' => [
        'title' => 'Switch',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<div class="space-y-3">
    <x-glass.switch :checked="true" label="Specular highlights" description="Adds subtle top-rim light refraction" color="cyan" />
    <x-glass.switch :checked="false" label="Compact density" color="emerald" />
</div>
BLADE,
    ],
    'slider' => [
        'title' => 'Slider',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<div class="w-full max-w-xs space-y-3">
    <x-glass.slider :value="68" label="Glass Blur" :showValue="true" color="cyan" />
    <x-glass.slider :value="42" label="Tint Intensity" :showValue="true" color="purple" />
</div>
BLADE,
    ],
    'rating' => [
        'title' => 'Rating',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<div class="space-y-2">
    <x-glass.rating :value="4" :showValue="true" color="amber" />
    <x-glass.rating :value="5" :readonly="true" size="sm" color="cyan" />
</div>
BLADE,
    ],
    'color-picker' => [
        'title' => 'Color Picker',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<x-glass.color-picker class="w-full max-w-xs" label="Accent Tint" value="#06b6d4" />
BLADE,
    ],
    'file-upload' => [
        'title' => 'File Upload',
        'category' => 'Forms & Inputs',
        'blade' => <<<'BLADE'
<x-glass.file-upload class="w-full max-w-sm" label="Drop assets or click to browse" hint="SVG, PNG, WEBP up to 10 MB" :multiple="true" />
BLADE,
    ],

    // ── Navigation ─────────────────────────────────────────────────
    'navbar' => [
        'title' => 'Navbar',
        'category' => 'Navigation',
        'blade' => <<<'BLADE'
<x-glass.navbar class="w-full">
    <x-slot:brand>
        <span class="size-2.5 rounded-full" style="background: var(--glass-cyan-text); box-shadow: 0 0 8px var(--glass-cyan-glow);"></span>
        <span class="text-sm font-semibold">GlassUI</span>
    </x-slot:brand>
    <x-slot:links>
        <a href="#navbar" class="px-2.5 py-1 rounded-lg text-xs font-medium glass-surface-subtle" style="color: var(--glass-text);">Overview</a>
        <a href="#navbar" class="px-2.5 py-1 rounded-lg text-xs font-medium glass-hover" style="color: var(--glass-text-muted);">Components</a>
        <a href="#navbar" class="px-2.5 py-1 rounded-lg text-xs font-medium glass-hover" style="color: var(--glass-text-muted);">Tokens</a>
    </x-slot:links>
    <x-slot:actions>
        <x-glass.button size="sm" variant="primary">Install</x-glass.button>
    </x-slot:actions>
</x-glass.navbar>
BLADE,
    ],
    'breadcrumb' => [
        'title' => 'Breadcrumb',
        'category' => 'Navigation',
        'blade' => <<<'BLADE'
<x-glass.breadcrumb
    :items="[
        ['label' => 'Dashboard', 'href' => '#breadcrumb'],
        ['label' => 'Clusters', 'href' => '#breadcrumb'],
        ['label' => 'prod-eu-01'],
    ]"
/>
BLADE,
    ],
    'tabs' => [
        'title' => 'Tabs',
        'category' => 'Navigation',
        'blade' => <<<'BLADE'
<x-glass.tabs
    class="w-full"
    :tabs="[
        ['id' => 'general', 'label' => 'General'],
        ['id' => 'appearance', 'label' => 'Appearance'],
        ['id' => 'security', 'label' => 'Security'],
    ]"
>
    <x-slot:general>
        <p class="text-xs glass-surface-subtle rounded-xl p-3" style="color: var(--glass-text-muted);">Workspace name, default timezone, and billing contact.</p>
    </x-slot:general>
    <x-slot:appearance>
        <p class="text-xs glass-surface-subtle rounded-xl p-3" style="color: var(--glass-text-muted);">Customize blur radius, saturation, and light/dark scheme.</p>
    </x-slot:appearance>
    <x-slot:security>
        <p class="text-xs glass-surface-subtle rounded-xl p-3" style="color: var(--glass-text-muted);">Passkeys, SSO enforcement, and API token scopes.</p>
    </x-slot:security>
</x-glass.tabs>
BLADE,
    ],
    'pagination' => [
        'title' => 'Pagination',
        'category' => 'Navigation',
        'blade' => <<<'BLADE'
<x-glass.pagination :currentPage="4" :lastPage="12" baseUrl="#page-" />
BLADE,
    ],
    'stepper' => [
        'title' => 'Stepper',
        'category' => 'Navigation',
        'blade' => <<<'BLADE'
<x-glass.stepper
    class="w-full"
    :current="1"
    color="cyan"
    :steps="[
        ['label' => 'Account', 'description' => 'Identity'],
        ['label' => 'Cluster', 'description' => 'Region & sizing'],
        ['label' => 'Deploy', 'description' => 'Launch'],
    ]"
/>
BLADE,
    ],
    'dock' => [
        'title' => 'Dock',
        'category' => 'Navigation',
        'blade' => <<<'BLADE'
<x-glass.dock>
    @foreach([['H', 'cyan'], ['S', 'purple'], ['M', 'blue'], ['N', 'emerald'], ['P', 'amber']] as [$letter, $c])
        <button type="button" class="glass-dock-item size-10 rounded-xl flex items-center justify-center text-xs font-semibold" style="background: var(--glass-{{ $c }}-bg); color: var(--glass-{{ $c }}-text);">{{ $letter }}</button>
    @endforeach
</x-glass.dock>
BLADE,
    ],

    // ── Overlays & Modals ──────────────────────────────────────────
    'dialog' => [
        'title' => 'Dialog',
        'category' => 'Overlays & Modals',
        'blade' => <<<'BLADE'
<x-glass.dialog title="Deploy Release v2.4" description="This will roll out the new Liquid Glass tokens to production.">
    <x-slot:trigger>
        <x-glass.button variant="primary">Open Dialog</x-glass.button>
    </x-slot:trigger>
    <p class="text-sm" style="color: var(--glass-text-muted);">All 54 components passed smoke checks in both dark and light mode.</p>
</x-glass.dialog>
BLADE,
    ],
    'alert-dialog' => [
        'title' => 'Alert Dialog',
        'category' => 'Overlays & Modals',
        'blade' => <<<'BLADE'
<x-glass.alert-dialog
    title="Delete Snapshot?"
    description="This action cannot be undone and permanently removes backup #482."
    confirmLabel="Delete"
    :destructive="true"
>
    <x-glass.button variant="destructive">Delete Snapshot</x-glass.button>
</x-glass.alert-dialog>
BLADE,
    ],
    'sheet' => [
        'title' => 'Sheet',
        'category' => 'Overlays & Modals',
        'blade' => <<<'BLADE'
<x-glass.sheet title="Inspector Panel" position="right">
    <x-slot:trigger>
        <x-glass.button>Open Slide Sheet</x-glass.button>
    </x-slot:trigger>
    <p class="text-sm" style="color: var(--glass-text-muted);">Slide-over glass panel supporting left, right, top, and bottom edges.</p>
</x-glass.sheet>
BLADE,
    ],
    'popover' => [
        'title' => 'Popover',
        'category' => 'Overlays & Modals',
        'blade' => <<<'BLADE'
<x-glass.popover align="center" position="bottom">
    <x-slot:trigger>
        <x-glass.button>Toggle Popover</x-glass.button>
    </x-slot:trigger>
    <div class="space-y-1 w-48">
        <p class="text-xs font-semibold" style="color: var(--glass-text);">Surface Optics</p>
        <p class="text-xs" style="color: var(--glass-text-muted);">Blur 20px · Saturation 180%</p>
    </div>
</x-glass.popover>
BLADE,
    ],
    'tooltip' => [
        'title' => 'Tooltip',
        'category' => 'Overlays & Modals',
        'blade' => <<<'BLADE'
<x-glass.tooltip content="Press ⌘K to open command palette" position="top">
    <x-glass.button size="sm">Hover for Tooltip</x-glass.button>
</x-glass.tooltip>
BLADE,
    ],
    'command' => [
        'title' => 'Command Palette',
        'category' => 'Overlays & Modals',
        'blade' => <<<'BLADE'
<x-glass.command placeholder="Search components or commands..." />
BLADE,
    ],

    // ── Feedback & Status ──────────────────────────────────────────
    'alert' => [
        'title' => 'Alert',
        'category' => 'Feedback & Status',
        'blade' => <<<'BLADE'
<div class="w-full space-y-2.5">
    <x-glass.alert variant="info" title="System Update" :dismissible="true">
        Liquid Glass v2 design tokens are now active across all views.
    </x-glass.alert>
    <x-glass.alert variant="success" title="Deployment Healthy">
        All 12 replicas passed readiness probes.
    </x-glass.alert>
    <x-glass.alert variant="warning" title="Quota Approaching">
        Storage usage reached 84% of allocated capacity.
    </x-glass.alert>
</div>
BLADE,
    ],
    'notification' => [
        'title' => 'Notification',
        'category' => 'Feedback & Status',
        'blade' => <<<'BLADE'
<x-glass.notification
    type="success"
    title="Build Published"
    message="Release v2.4.0 is live on edge nodes."
    :autoDismiss="false"
/>
BLADE,
    ],
    'badge' => [
        'title' => 'Badge',
        'category' => 'Feedback & Status',
        'blade' => <<<'BLADE'
<div class="flex flex-wrap items-center gap-2">
    <x-glass.badge color="cyan">Cyan</x-glass.badge>
    <x-glass.badge color="purple">Purple</x-glass.badge>
    <x-glass.badge color="blue">Blue</x-glass.badge>
    <x-glass.badge color="emerald">Emerald</x-glass.badge>
    <x-glass.badge color="amber">Amber</x-glass.badge>
    <x-glass.badge color="rose">Rose</x-glass.badge>
</div>
BLADE,
    ],
    'status-badge' => [
        'title' => 'Status Badge',
        'category' => 'Feedback & Status',
        'blade' => <<<'BLADE'
<div class="flex flex-wrap items-center gap-2">
    <x-glass.status-badge status="Operational" color="emerald" />
    <x-glass.status-badge status="Degraded" color="amber" />
    <x-glass.status-badge status="Incident" color="rose" />
</div>
BLADE,
    ],
    'trend-badge' => [
        'title' => 'Trend Badge',
        'category' => 'Feedback & Status',
        'blade' => <<<'BLADE'
<div class="flex items-center gap-2">
    <x-glass.trend-badge value="+14.2%" direction="up" />
    <x-glass.trend-badge value="-3.8%" direction="down" />
</div>
BLADE,
    ],
    'progress' => [
        'title' => 'Progress',
        'category' => 'Feedback & Status',
        'blade' => <<<'BLADE'
<div class="w-full space-y-3">
    <x-glass.progress :percent="74" color="cyan" label="Storage Usage" current="74 GB" goal="100 GB" />
    <x-glass.progress :percent="48" color="emerald" label="Migration" />
</div>
BLADE,
    ],
    'skeleton' => [
        'title' => 'Skeleton',
        'category' => 'Feedback & Status',
        'blade' => <<<'BLADE'
<div class="w-full max-w-xs flex items-center gap-3">
    <x-glass.skeleton shape="circle" width="44px" height="44px" />
    <div class="flex-1 space-y-2">
        <x-glass.skeleton shape="line" width="75%" />
        <x-glass.skeleton shape="line" width="50%" />
    </div>
</div>
BLADE,
    ],

    // ── Data Display ───────────────────────────────────────────────
    'stat-card' => [
        'title' => 'Stat Card',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<x-glass.stat-card
    title="Monthly Revenue"
    value="$48,920"
    trend="+12.4%"
    trendDirection="up"
    color="emerald"
    :sparkline="[22, 28, 25, 34, 39, 44, 52]"
    sparklineId="stat-spark-{{MODE}}"
>
    <x-slot:icon>
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22" /></svg>
    </x-slot:icon>
</x-glass.stat-card>
BLADE,
    ],
    'table' => [
        'title' => 'Table',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<x-glass.table class="w-full" :columns="['Node', 'Region', 'Status']">
    <tr class="glass-table-row text-xs">
        <td class="px-4 py-2.5 font-medium" style="color: var(--glass-text);">edge-01</td>
        <td class="px-4 py-2.5" style="color: var(--glass-text-muted);">eu-central</td>
        <td class="px-4 py-2.5"><x-glass.status-badge status="Online" color="emerald" /></td>
    </tr>
    <tr class="glass-table-row text-xs">
        <td class="px-4 py-2.5 font-medium" style="color: var(--glass-text);">edge-02</td>
        <td class="px-4 py-2.5" style="color: var(--glass-text-muted);">us-east</td>
        <td class="px-4 py-2.5"><x-glass.status-badge status="Syncing" color="amber" /></td>
    </tr>
</x-glass.table>
BLADE,
    ],
    'bar-chart' => [
        'title' => 'Bar Chart',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<x-glass.bar-chart
    title="Weekly Throughput"
    subtitle="Requests (k)"
    :labels="['Mon', 'Tue', 'Wed', 'Thu', 'Fri']"
    :values="[42, 68, 54, 86, 73]"
/>
BLADE,
    ],
    'gauge' => [
        'title' => 'Gauge',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<div class="flex items-center gap-6">
    <x-glass.gauge :value="78" label="CPU" size="sm" color="cyan" />
    <x-glass.gauge :value="92" label="Uptime" size="sm" color="emerald" />
</div>
BLADE,
    ],
    'sparkline' => [
        'title' => 'Sparkline',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<div class="w-full max-w-xs glass-surface-subtle rounded-xl p-3">
    <x-glass.sparkline :data="[12, 18, 15, 24, 21, 31, 29, 38]" color="cyan" id="spark-preview-{{MODE}}" />
</div>
BLADE,
    ],
    'timeline' => [
        'title' => 'Timeline',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<x-glass.timeline
    class="w-full"
    :items="[
        ['title' => 'Build Started', 'description' => 'Compiled 54 Blade components', 'date' => '10:02', 'color' => 'cyan'],
        ['title' => 'Tests Passed', 'description' => 'All render assertions green', 'date' => '10:03', 'color' => 'emerald'],
    ]"
/>
BLADE,
    ],
    'activity-item' => [
        'title' => 'Activity Item',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<div class="w-full space-y-3">
    <x-glass.activity-item color="cyan" title="Theme Refreshed" detail="Updated dark & light glass tokens" time="2m ago">
        <x-slot:icon><svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" /></svg></x-slot:icon>
    </x-glass.activity-item>
</div>
BLADE,
    ],
    'avatar' => [
        'title' => 'Avatar',
        'category' => 'Data Display',
        'blade' => <<<'BLADE'
<div class="flex items-center gap-3">
    <x-glass.avatar initials="RY" size="sm" color="cyan" />
    <x-glass.avatar initials="LG" size="md" color="purple" />
    <x-glass.avatar initials="UI" size="lg" color="emerald" />
</div>
BLADE,
    ],

    // ── Widgets ────────────────────────────────────────────────────
    'widget-weather' => [
        'title' => 'Weather Widget',
        'category' => 'Widgets',
        'blade' => <<<'BLADE'
<x-glass.widget-weather :temperature="24" condition="Clear Sky" location="Tel Aviv" :high="27" :low="19" />
BLADE,
    ],
    'widget-clock' => [
        'title' => 'Clock Widget',
        'category' => 'Widgets',
        'blade' => <<<'BLADE'
<x-glass.widget-clock timezone="UTC" :format="24" class="w-full max-w-xs" />
BLADE,
    ],
    'widget-calendar' => [
        'title' => 'Calendar Widget',
        'category' => 'Widgets',
        'blade' => <<<'BLADE'
<x-glass.widget-calendar :month="12" :year="2026" :events="[['day' => 14], ['day' => 28]]" />
BLADE,
    ],
    'widget-stocks' => [
        'title' => 'Stocks Widget',
        'category' => 'Widgets',
        'blade' => <<<'BLADE'
<x-glass.widget-stocks symbol="AAPL" price="248.40" change="+4.15" changePercent="+1.70%" :sparkline="[236, 239, 241, 240, 244, 246, 248]" />
BLADE,
    ],
];

// Verify 100% component coverage against resources/views/components/glass/*.blade.php
$componentFiles = glob($rootDir.'/resources/views/components/glass/*.blade.php') ?: [];
$diskSlugs = array_map(
    static fn (string $path): string => basename($path, '.blade.php'),
    $componentFiles
);
sort($diskSlugs);

$catalogSlugs = array_keys($catalog);
$missing = array_diff($diskSlugs, $catalogSlugs);
$extra = array_diff($catalogSlugs, $diskSlugs);

if ($missing !== [] || $extra !== []) {
    if ($missing !== []) {
        fwrite(STDERR, "ERROR: Missing preview definitions for components: ".implode(', ', $missing)."\n");
    }
    if ($extra !== []) {
        fwrite(STDERR, "ERROR: Preview catalog contains unknown components: ".implode(', ', $extra)."\n");
    }
    exit(1);
}

$snippetsDir = $outDir.'/snippets';
if (! is_dir($snippetsDir) && ! mkdir($snippetsDir, 0775, true) && ! is_dir($snippetsDir)) {
    fwrite(STDERR, "ERROR: Unable to create directory {$snippetsDir}\n");
    exit(1);
}

$wrapStage = static function (string $slug, string $mode, string $renderedHtml): string {
    $themeClass = $mode === 'light' ? 'glass-theme-light' : 'glass-theme-dark';
    $label = $mode === 'light' ? 'Light' : 'Dark';

    return <<<HTML
<section class="glass-preview-stage {$themeClass} glass-gradient-mesh relative rounded-2xl p-6 min-h-[168px] flex flex-col justify-between overflow-visible border" data-component="{$slug}" data-theme="{$mode}" style="border-color: var(--glass-border);">
    <span class="self-end text-[10px] font-semibold uppercase tracking-widest px-2 py-0.5 rounded-full glass-surface-subtle mb-3 select-none" style="color: var(--glass-text-faint);">{$label}</span>
    <div class="flex-1 flex items-center justify-center w-full">
        {$renderedHtml}
    </div>
</section>
HTML;
};

$manifestComponents = [];
$categories = [];
$renderedCards = [];

foreach ($catalog as $slug => $meta) {
    $bladeDisplay = str_replace('-{{MODE}}', '', trim($meta['blade']));
    $darkRendered = trim(Blade::render(str_replace('{{MODE}}', 'dark', $meta['blade'])));
    $lightRendered = trim(Blade::render(str_replace('{{MODE}}', 'light', $meta['blade'])));

    $darkSnippet = $wrapStage($slug, 'dark', $darkRendered);
    $lightSnippet = $wrapStage($slug, 'light', $lightRendered);

    file_put_contents("{$snippetsDir}/{$slug}.dark.html", $darkSnippet."\n");
    file_put_contents("{$snippetsDir}/{$slug}.light.html", $lightSnippet."\n");
    file_put_contents("{$snippetsDir}/{$slug}.blade.php", $bladeDisplay."\n");

    $category = $meta['category'];
    if (! in_array($category, $categories, true)) {
        $categories[] = $category;
    }

    $manifestComponents[] = [
        'slug' => $slug,
        'tag' => "<x-glass.{$slug}>",
        'title' => $meta['title'],
        'category' => $category,
        'dark_snippet' => "snippets/{$slug}.dark.html",
        'light_snippet' => "snippets/{$slug}.light.html",
        'blade_snippet' => "snippets/{$slug}.blade.php",
    ];

    $escapedCode = htmlspecialchars($bladeDisplay, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $escapedTitle = htmlspecialchars($meta['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $escapedCategory = htmlspecialchars($category, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $searchKey = strtolower($slug.' '.$meta['title'].' '.$category);

    $renderedCards[] = <<<HTML
        <article
            id="{$slug}"
            class="component-card rounded-3xl p-5 border transition-all"
            data-category="{$escapedCategory}"
            data-search="{$searchKey}"
            x-data="{ showCode: false, copied: false }"
            x-show="(selectedCategory === 'All' || selectedCategory === '{$escapedCategory}') && ('{$searchKey}'.includes(query.toLowerCase().trim()))"
            style="background: var(--shell-card-bg); border-color: var(--shell-border);"
        >
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base font-semibold tracking-tight">{$escapedTitle}</h2>
                    <code class="text-xs px-2 py-0.5 rounded-md font-mono" style="background: var(--shell-pill-bg); color: var(--shell-muted);">&lt;x-glass.{$slug}&gt;</code>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] px-2 py-0.5 rounded-full" style="background: var(--shell-pill-bg); color: var(--shell-muted);">{$escapedCategory}</span>
                    <button
                        type="button"
                        @click="showCode = !showCode"
                        class="text-xs px-2.5 py-1 rounded-lg border cursor-pointer transition-colors"
                        style="border-color: var(--shell-border); color: var(--shell-muted);"
                        x-text="showCode ? 'Hide Blade' : 'Blade'"
                    >Blade</button>
                </div>
            </div>

            <div class="grid gap-4" :class="viewMode === 'both' ? 'grid-cols-1 lg:grid-cols-2' : 'grid-cols-1'">
                <div x-show="viewMode === 'both' || viewMode === 'dark'">
                    {$darkSnippet}
                </div>
                <div x-show="viewMode === 'both' || viewMode === 'light'">
                    {$lightSnippet}
                </div>
            </div>

            <div x-show="showCode" x-cloak class="mt-4 relative">
                <button
                    type="button"
                    @click="navigator.clipboard.writeText(\$refs.code.textContent); copied = true; setTimeout(() => copied = false, 1500)"
                    class="absolute top-2.5 right-2.5 text-[11px] px-2 py-1 rounded-md border cursor-pointer"
                    style="background: rgba(15,23,42,0.85); border-color: rgba(255,255,255,0.16); color: #e2e8f0;"
                    x-text="copied ? 'Copied' : 'Copy'"
                >Copy</button>
                <pre class="rounded-xl p-4 text-xs overflow-x-auto glass-scrollbar" style="background: #0d1117; color: #e2e8f0; border: 1px solid rgba(255,255,255,0.1);"><code x-ref="code">{$escapedCode}</code></pre>
            </div>
        </article>
HTML;
}

file_put_contents(
    $outDir.'/manifest.json',
    json_encode([
        'generated_at' => gmdate('c'),
        'count' => count($manifestComponents),
        'categories' => $categories,
        'components' => $manifestComponents,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n"
);

$glassCss = file_get_contents($rootDir.'/resources/css/glass.css');
$categoryButtons = '';
foreach (array_merge(['All'], $categories) as $cat) {
    $escapedCat = htmlspecialchars($cat, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $categoryButtons .= <<<HTML
                <button
                    type="button"
                    @click="selectedCategory = '{$escapedCat}'"
                    class="px-3 py-1.5 rounded-full text-xs font-medium transition-all cursor-pointer border"
                    :style="selectedCategory === '{$escapedCat}' ? 'background: rgba(6,182,212,0.18); border-color: rgba(34,211,238,0.5); color: #22d3ee;' : 'background: var(--shell-pill-bg); border-color: var(--shell-border); color: var(--shell-muted);'"
                >{$escapedCat}</button>

HTML;
}

$cardsHtml = implode("\n", $renderedCards);
$totalCount = count($manifestComponents);

$indexHtml = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>Glass Theme — {$totalCount} Liquid Glass Components Preview</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
{$glassCss}

        [x-cloak] { display: none !important; }

        :root {
            --shell-bg: #07080d;
            --shell-text: #f1f5f9;
            --shell-muted: #94a3b8;
            --shell-card-bg: rgba(255, 255, 255, 0.025);
            --shell-pill-bg: rgba(255, 255, 255, 0.06);
            --shell-border: rgba(255, 255, 255, 0.10);
        }

        body {
            background: var(--shell-bg);
            color: var(--shell-text);
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Inter', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body
    x-data="{
        viewMode: 'both',
        selectedCategory: 'All',
        query: '',
        blur: 20,
        saturation: 1.8,
        updateOptics() {
            document.documentElement.style.setProperty('--glass-blur', this.blur + 'px');
            document.documentElement.style.setProperty('--glass-saturation', this.saturation);
        }
    }"
    x-init="updateOptics()"
    class="min-h-screen"
>
    <header class="sticky top-0 z-40 backdrop-blur-xl border-b" style="background: rgba(7, 8, 13, 0.82); border-color: var(--shell-border);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-lg font-bold tracking-tight">Liquid Glass Theme <span class="text-xs font-normal px-2 py-0.5 rounded-full ml-1.5" style="background: rgba(6,182,212,0.16); color: #22d3ee;">{$totalCount} components</span></h1>
                    <p class="text-xs mt-0.5" style="color: var(--shell-muted);">Generated light &amp; dark Blade component snippets for previewing and embedding.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex rounded-full p-1 border" style="background: var(--shell-pill-bg); border-color: var(--shell-border);">
                        <button type="button" @click="viewMode = 'both'" class="px-3 py-1 rounded-full text-xs font-medium cursor-pointer transition-colors" :style="viewMode === 'both' ? 'background: rgba(255,255,255,0.14); color: #fff;' : 'color: var(--shell-muted);'">Light + Dark</button>
                        <button type="button" @click="viewMode = 'dark'" class="px-3 py-1 rounded-full text-xs font-medium cursor-pointer transition-colors" :style="viewMode === 'dark' ? 'background: rgba(255,255,255,0.14); color: #fff;' : 'color: var(--shell-muted);'">Dark</button>
                        <button type="button" @click="viewMode = 'light'" class="px-3 py-1 rounded-full text-xs font-medium cursor-pointer transition-colors" :style="viewMode === 'light' ? 'background: rgba(255,255,255,0.14); color: #fff;' : 'color: var(--shell-muted);'">Light</button>
                    </div>

                    <div class="flex items-center gap-2 text-xs" style="color: var(--shell-muted);">
                        <label class="flex items-center gap-1.5">
                            <span>Blur</span>
                            <input type="range" min="4" max="36" step="1" x-model="blur" @input="updateOptics()" class="w-20 accent-cyan-400" />
                            <span class="w-8 font-mono text-[11px]" x-text="blur + 'px'"></span>
                        </label>
                        <label class="flex items-center gap-1.5">
                            <span>Sat</span>
                            <input type="range" min="1" max="2.4" step="0.1" x-model="saturation" @input="updateOptics()" class="w-16 accent-cyan-400" />
                            <span class="w-8 font-mono text-[11px]" x-text="Number(saturation).toFixed(1)"></span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5">
{$categoryButtons}
                </div>
                <input
                    type="search"
                    x-model="query"
                    placeholder="Filter components..."
                    aria-label="Filter components"
                    class="rounded-full px-3.5 py-1.5 text-xs border w-56 outline-none"
                    style="background: var(--shell-pill-bg); border-color: var(--shell-border); color: var(--shell-text);"
                />
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
{$cardsHtml}
    </main>
</body>
</html>
HTML;

file_put_contents($outDir.'/index.html', $indexHtml."\n");

echo "Generated {$totalCount} component previews (dark + light snippets + Blade + manifest.json + index.html) in {$outDir}\n";

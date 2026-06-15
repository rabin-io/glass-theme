<?php

it('renders activity-item', function () {
    $html = $this->blade('<x-glass.activity-item title="Test" time="now"><x-slot:icon>I</x-slot:icon>Content</x-glass.activity-item>');
    $html->assertSee('Test');
});

it('renders alert-dialog', function () {
    $html = $this->blade('<x-glass.alert-dialog>Trigger</x-glass.alert-dialog>');
    $html->assertSee('Are you sure?');
});

it('renders avatar', function () {
    $html = $this->blade('<x-glass.avatar initials="AB" />');
    $html->assertSee('AB');
});

it('renders badge', function () {
    $html = $this->blade('<x-glass.badge>Info</x-glass.badge>');
    $html->assertSee('Info');
});

it('renders bar-chart', function () {
    $html = $this->blade('<x-glass.bar-chart :labels="[\'A\',\'B\']" :values="[10,20]" title="Chart" />');
    $html->assertSee('Chart');
});

it('renders button', function () {
    $html = $this->blade('<x-glass.button>Click</x-glass.button>');
    $html->assertSee('Click');
});

it('renders card', function () {
    $html = $this->blade('<x-glass.card>Content</x-glass.card>');
    $html->assertSee('Content');
});

it('renders checkbox', function () {
    $html = $this->blade('<x-glass.checkbox label="Accept" />');
    $html->assertSee('Accept');
});

it('renders command', function () {
    $html = $this->blade('<x-glass.command />');
    $html->assertSee('command');
});

it('renders dialog', function () {
    $html = $this->blade('<x-glass.dialog title="My Dialog"><x-slot:trigger>Open</x-slot:trigger>Body</x-glass.dialog>');
    $html->assertSee('My Dialog');
});

it('renders dock', function () {
    $html = $this->blade('<x-glass.dock>Items</x-glass.dock>');
    $html->assertSee('Items');
});

it('renders gauge', function () {
    $html = $this->blade('<x-glass.gauge :value="75" label="CPU" />');
    $html->assertSee('75');
});

it('renders input', function () {
    $html = $this->blade('<x-glass.input label="Name" placeholder="Enter name" />');
    $html->assertSee('Name');
});

it('renders morph-card', function () {
    $html = $this->blade('<x-glass.morph-card>Content</x-glass.morph-card>');
    $html->assertSee('Content');
});

it('renders notification', function () {
    $html = $this->blade('<x-glass.notification title="Alert" message="Something happened" />');
    $html->assertSee('Alert');
});

it('renders popover', function () {
    $html = $this->blade('<x-glass.popover><x-slot:trigger>Open</x-slot:trigger>Content</x-glass.popover>');
    $html->assertSee('Content');
});

it('renders progress', function () {
    $html = $this->blade('<x-glass.progress :percent="50" />');
    $html->assertSee('50');
});

it('renders quick-action', function () {
    $html = $this->blade('<x-glass.quick-action label="Run"><x-slot:icon>I</x-slot:icon></x-glass.quick-action>');
    $html->assertSee('Run');
});

it('renders radio', function () {
    $html = $this->blade('<x-glass.radio label="Option A" value="a" />');
    $html->assertSee('Option A');
});

it('renders ripple', function () {
    $html = $this->blade('<x-glass.ripple>Content</x-glass.ripple>');
    $html->assertSee('Content');
});

it('renders scroll-area', function () {
    $html = $this->blade('<x-glass.scroll-area>Scrollable</x-glass.scroll-area>');
    $html->assertSee('Scrollable');
});

it('renders select', function () {
    $html = $this->blade('<x-glass.select :options="[\'a\' => \'Alpha\']" />');
    $html->assertSee('Alpha');
});

it('renders separator', function () {
    $html = $this->blade('<x-glass.separator />');
    $html->assertDontSee('ERROR');
});

it('renders sheet', function () {
    $html = $this->blade('<x-glass.sheet title="Settings"><x-slot:trigger>Open</x-slot:trigger>Body</x-glass.sheet>');
    $html->assertSee('Settings');
});

it('renders skeleton', function () {
    $html = $this->blade('<x-glass.skeleton />');
    $html->assertDontSee('ERROR');
});

it('renders slider', function () {
    $html = $this->blade('<x-glass.slider :value="30" label="Volume" :showValue="true" />');
    $html->assertSee('Volume');
});

it('renders sparkline', function () {
    $html = $this->blade('<x-glass.sparkline :data="[1,2,3,4,5]" id="test-spark" />');
    $html->assertSee('test-spark');
});

it('renders stat-card', function () {
    $html = $this->blade('<x-glass.stat-card title="Revenue" value="$1,234" :trend="12"><x-slot:icon>I</x-slot:icon></x-glass.stat-card>');
    $html->assertSee('Revenue');
});

it('renders status-badge', function () {
    $html = $this->blade('<x-glass.status-badge status="Active" />');
    $html->assertSee('Active');
});

it('renders switch', function () {
    $html = $this->blade('<x-glass.switch label="Dark mode" />');
    $html->assertSee('Dark mode');
});

it('renders table', function () {
    $html = $this->blade('<x-glass.table :columns="[\'Name\', \'Age\']"><tr><td>Alice</td><td>30</td></tr></x-glass.table>');
    $html->assertSee('Name');
});

it('renders tabs', function () {
    $html = $this->blade('<x-glass.tabs :tabs="[[\'id\' => \'t1\', \'label\' => \'Tab1\'], [\'id\' => \'t2\', \'label\' => \'Tab2\']]">Content</x-glass.tabs>');
    $html->assertSee('Tab1');
});

it('renders textarea', function () {
    $html = $this->blade('<x-glass.textarea label="Notes" placeholder="Write here..." />');
    $html->assertSee('Notes');
});

it('renders timeline', function () {
    $html = $this->blade('<x-glass.timeline :items="[[\'title\' => \'Step 1\', \'description\' => \'First\']]" />');
    $html->assertSee('Step 1');
});

it('renders tooltip', function () {
    $html = $this->blade('<x-glass.tooltip content="Help text">Hover me</x-glass.tooltip>');
    $html->assertSee('Hover me');
});

it('renders trend-badge', function () {
    $html = $this->blade('<x-glass.trend-badge :value="5.2" />');
    $html->assertSee('5.2');
});

it('renders widget-calendar', function () {
    $html = $this->blade('<x-glass.widget-calendar />');
    $html->assertDontSee('ERROR');
});

it('renders widget-clock', function () {
    $html = $this->blade('<x-glass.widget-clock />');
    $html->assertDontSee('ERROR');
});

it('renders widget-stocks', function () {
    $html = $this->blade('<x-glass.widget-stocks />');
    $html->assertSee('AAPL');
});

it('renders widget-weather', function () {
    $html = $this->blade('<x-glass.widget-weather />');
    $html->assertSee('Tel Aviv');
});

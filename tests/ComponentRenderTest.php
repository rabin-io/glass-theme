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

it('renders accordion', function () {
    $html = $this->blade('<x-glass.accordion :exclusive="true" :items="[[\'title\' => \'FAQ 1\', \'content\' => \'Answer 1\', \'open\' => true]]" />');
    $html->assertSee('FAQ 1')->assertSee('Answer 1');
});

it('renders alert', function () {
    $html = $this->blade('<x-glass.alert variant="success" title="Saved" :dismissible="true">Changes stored.</x-glass.alert>');
    $html->assertSee('Saved')->assertSee('Changes stored.');
});

it('renders breadcrumb', function () {
    $html = $this->blade('<x-glass.breadcrumb :items="[[\'label\' => \'Home\', \'href\' => \'/\'], [\'label\' => \'Settings\']]" />');
    $html->assertSee('Home')->assertSee('Settings')->assertSee('aria-current="page"', false);
});

it('renders carousel', function () {
    $html = $this->blade('<x-glass.carousel :slides="[[\'title\' => \'Slide One\', \'description\' => \'First\'], [\'title\' => \'Slide Two\']]" />');
    $html->assertSee('Slide One')->assertSee('Slide Two');
});

it('renders chip', function () {
    $html = $this->blade('<x-glass.chip color="cyan" :active="true" :removable="true">Laravel</x-glass.chip>');
    $html->assertSee('Laravel');
});

it('renders color-picker', function () {
    $html = $this->blade('<x-glass.color-picker label="Accent" value="#06b6d4" name="accent" />');
    $html->assertSee('Accent')->assertSee('#06b6d4');
});

it('renders dropdown', function () {
    $html = $this->blade('<x-glass.dropdown :items="[[\'label\' => \'Profile\'], [\'separator\' => true], [\'label\' => \'Logout\', \'danger\' => true]]"><x-slot:trigger>Menu</x-slot:trigger></x-glass.dropdown>');
    $html->assertSee('Menu')->assertSee('Profile')->assertSee('Logout');
});

it('renders empty-state', function () {
    $html = $this->blade('<x-glass.empty-state variant="inbox" title="Nothing here" description="Check back later" />');
    $html->assertSee('Nothing here')->assertSee('Check back later');
});

it('renders file-upload', function () {
    $html = $this->blade('<x-glass.file-upload label="Upload files" name="docs" :multiple="true" />');
    $html->assertSee('Upload files');
});

it('renders navbar', function () {
    $html = $this->blade('<x-glass.navbar><x-slot:brand>GlassUI</x-slot:brand><x-slot:links><a href="/">Home</a></x-slot:links></x-glass.navbar>');
    $html->assertSee('GlassUI')->assertSee('Home');
});

it('renders pagination', function () {
    $html = $this->blade('<x-glass.pagination :currentPage="3" :lastPage="10" />');
    $html->assertSee('aria-current="page"', false)->assertSee('10');
});

it('renders rating', function () {
    $html = $this->blade('<x-glass.rating :value="4" :showValue="true" name="score" />');
    $html->assertSee('Rate 5 out of 5');
});

it('renders segmented-control', function () {
    $html = $this->blade('<x-glass.segmented-control active="a" :options="[[\'value\' => \'a\', \'label\' => \'Alpha\'], [\'value\' => \'b\', \'label\' => \'Beta\']]" />');
    $html->assertSee('Alpha')->assertSee('Beta')->assertSee('role="radiogroup"', false);
});

it('renders stepper', function () {
    $html = $this->blade('<x-glass.stepper :current="1" :steps="[[\'label\' => \'Setup\'], [\'label\' => \'Review\'], [\'label\' => \'Done\']]" />');
    $html->assertSee('Setup')->assertSee('Review')->assertSee('aria-current="step"', false);
});

it('uses theme variables instead of hardcoded text-white on primary button', function () {
    $html = (string) $this->blade('<x-glass.button variant="primary">Save</x-glass.button>');
    expect($html)->not->toContain('text-white');
    expect($html)->toContain('var(--glass-text)');
});

it('generates light and dark preview snippets for every component', function () {
    $tmpDir = sys_get_temp_dir().'/glass-theme-preview-'.uniqid();
    $script = dirname(__DIR__).'/scripts/generate-preview.php';

    exec('php '.escapeshellarg($script).' --out='.escapeshellarg($tmpDir).' 2>&1', $output, $exitCode);

    expect($exitCode)->toBe(0, implode("\n", $output));
    expect(is_file($tmpDir.'/index.html'))->toBeTrue();
    expect(is_file($tmpDir.'/manifest.json'))->toBeTrue();

    $manifest = json_decode(file_get_contents($tmpDir.'/manifest.json'), true);
    $componentFiles = glob(dirname(__DIR__).'/resources/views/components/glass/*.blade.php');

    expect($manifest['count'])->toBe(count($componentFiles));

    foreach ($manifest['components'] as $component) {
        expect(is_file($tmpDir.'/'.$component['dark_snippet']))->toBeTrue();
        expect(is_file($tmpDir.'/'.$component['light_snippet']))->toBeTrue();
        expect(file_get_contents($tmpDir.'/'.$component['dark_snippet']))->toContain('glass-theme-dark');
        expect(file_get_contents($tmpDir.'/'.$component['light_snippet']))->toContain('glass-theme-light');
    }

    // Cleanup temp output
    foreach (glob($tmpDir.'/snippets/*') ?: [] as $f) {
        unlink($f);
    }
    @rmdir($tmpDir.'/snippets');
    @unlink($tmpDir.'/index.html');
    @unlink($tmpDir.'/manifest.json');
    @rmdir($tmpDir);
});

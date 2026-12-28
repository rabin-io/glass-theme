@props([
    'label' => 'Drop files here or click to browse',
    'hint' => 'PNG, JPG, PDF up to 10 MB',
    'name' => null,
    'accept' => null,
    'multiple' => false,
])

<div
    {{ $attributes->class(['space-y-2.5']) }}
    x-data="{
        dragging: false,
        files: [],
        addFiles(fileList) {
            const incoming = Array.from(fileList).map(f => ({
                name: f.name,
                size: f.size < 1024 * 1024
                    ? Math.max(1, Math.round(f.size / 1024)) + ' KB'
                    : (f.size / (1024 * 1024)).toFixed(1) + ' MB'
            }));
            this.files = {{ $multiple ? 'true' : 'false' }} ? [...this.files, ...incoming] : incoming.slice(0, 1);
        },
        remove(index) {
            this.files.splice(index, 1);
        }
    }"
>
    <label
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="dragging = false; addFiles($event.dataTransfer.files)"
        class="glass-surface glass-highlight flex flex-col items-center justify-center rounded-2xl px-6 py-8 text-center cursor-pointer transition-all"
        :style="dragging ? 'border-style: dashed; border-color: var(--glass-cyan-text); background: var(--glass-cyan-bg);' : 'border-style: dashed;'"
    >
        <input
            type="file"
            class="sr-only"
            @if($name) name="{{ $name }}" @endif
            @if($accept) accept="{{ $accept }}" @endif
            @if($multiple) multiple @endif
            @change="addFiles($event.target.files)"
        />
        <div class="flex size-11 items-center justify-center rounded-xl glass-surface-subtle mb-3" style="color: var(--glass-cyan-text);">
            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
            </svg>
        </div>
        <p class="text-sm font-medium" style="color: var(--glass-text);">{{ $label }}</p>
        @if($hint)
            <p class="text-xs mt-1" style="color: var(--glass-text-faint);">{{ $hint }}</p>
        @endif
    </label>

    <template x-if="files.length > 0">
        <ul class="space-y-1.5">
            <template x-for="(file, idx) in files" :key="idx">
                <li class="glass-surface-subtle rounded-xl px-3.5 py-2 flex items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="truncate font-medium" style="color: var(--glass-text);" x-text="file.name"></span>
                        <span class="flex-shrink-0" style="color: var(--glass-text-faint);" x-text="file.size"></span>
                    </div>
                    <button type="button" aria-label="Remove file" @click="remove(idx)" class="p-1 rounded-md glass-hover" style="color: var(--glass-text-muted);">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </li>
            </template>
        </ul>
    </template>
</div>

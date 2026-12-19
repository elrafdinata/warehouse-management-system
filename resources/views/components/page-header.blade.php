@props(['title' => null, 'subtitle' => null, 'icon' => null])

@php
$actionsVar = $actions ?? null;
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-start gap-3 min-w-0">
        @if($icon)
            <span class="grid place-items-center w-11 h-11 rounded-2xl shrink-0"
                  style="background: linear-gradient(135deg, color-mix(in srgb, var(--color-brand-600) 16%, transparent), color-mix(in srgb, var(--color-brand-500) 8%, transparent)); color: var(--color-brand-600);">
                <x-icon :name="$icon" size="22" />
            </span>
        @endif
        <div class="min-w-0">
            @if($title) <h1 class="font-display text-2xl font-bold tracking-tight truncate">{{ $title }}</h1> @endif
            @if($subtitle) <p class="text-sm text-muted mt-1">{{ $subtitle }}</p> @endif
        </div>
    </div>
    @if($actionsVar)
        <div class="flex items-center gap-2 flex-wrap">{{ $actionsVar }}</div>
    @endif
</div>

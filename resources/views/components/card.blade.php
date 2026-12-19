@props(['title' => null, 'subtitle' => null, 'icon' => null, 'hover' => true, 'padding' => true])

<div {{ $attributes->merge(['class' => 'card ' . ($hover ? 'card-hover' : '')]) }}>
    @if($title || isset($header))
        <div class="card-header flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                @if($icon)
                    <span class="grid place-items-center w-8 h-8 rounded-lg shrink-0" style="background: var(--wms-surface-3); color: var(--wms-text-muted);">
                        <x-icon :name="$icon" size="16" />
                    </span>
                @endif
                <div class="min-w-0">
                    @if($title) <h3 class="font-semibold text-sm" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $title }}</h3> @endif
                    @if($subtitle) <p class="text-xs mt-0.5" style="color: var(--wms-text-muted);">{{ $subtitle }}</p> @endif
                </div>
            </div>
            @if(isset($actions)) <div class="flex items-center gap-2 shrink-0">{{ $actions }}</div> @endif
        </div>
    @endif
    <div class="{{ $padding ? 'card-body' : '' }}">{{ $slot }}</div>
</div>

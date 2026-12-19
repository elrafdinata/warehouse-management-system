@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-6']) }}>
    <span class="grid place-items-center w-16 h-16 rounded-2xl mb-4" style="background: var(--wms-surface-3); color: var(--wms-text-subtle);">
        <x-icon :name="$icon" size="30" />
    </span>
    <h3 class="font-semibold text-sm" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $title }}</h3>
    @if($description)<p class="text-xs mt-1 max-w-xs" style="color: var(--wms-text-muted);">{{ $description }}</p>@endif
    @if(isset($actions))<div class="mt-4">{{ $actions }}</div>@endif
</div>

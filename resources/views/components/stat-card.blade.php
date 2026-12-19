@props([
    'title' => null, 'value' => null, 'icon' => 'box',
    'trend' => null, 'trendDir' => 'up', 'trendLabel' => null,
    'color' => 'brand', 'href' => null,
])

@php
$colorMap = [
    'brand'   => ['bg' => 'var(--color-brand-50)',   'fg' => 'var(--color-brand-600)'],
    'success' => ['bg' => 'var(--color-success-50)', 'fg' => 'var(--color-success-600)'],
    'warning' => ['bg' => 'var(--color-warning-50)', 'fg' => 'var(--color-warning-600)'],
    'danger'  => ['bg' => 'var(--color-danger-50)',  'fg' => 'var(--color-danger-600)'],
    'info'    => ['bg' => 'var(--color-brand-50)',   'fg' => 'var(--color-brand-600)'],
    'violet'  => ['bg' => '#f3eeff',                 'fg' => 'var(--color-violet-600)'],
    'neutral' => ['bg' => 'var(--wms-surface-3)',    'fg' => 'var(--wms-text-muted)'],
];
$col = $colorMap[$color] ?? $colorMap['brand'];
$tag = $href ? 'a' : 'div';
$trendVal = is_numeric($trend) ? (float) $trend : 0;
$trendColor = $trendDir === 'up' ? 'var(--color-success-600)' : ($trendDir === 'down' ? 'var(--color-danger-600)' : 'var(--wms-text-muted)');
@endphp

<{{ $tag }} {{ $href ? 'href="'.$href.'"' : '' }} {{ $attributes->merge(['class' => 'kpi-card block']) }}>
    <div class="flex items-start justify-between mb-3">
        <div class="min-w-0">
            <p class="text-xs font-medium" style="color: var(--wms-text-muted);">{{ $title }}</p>
            <p class="text-2xl font-bold mt-1" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $value }}</p>
        </div>
        <span class="grid place-items-center w-10 h-10 rounded-xl shrink-0" style="background: {{ $col['bg'] }}; color: {{ $col['fg'] }};">
            <x-icon :name="$icon" size="20" />
        </span>
    </div>
    @if($trend !== null)
        <div class="flex items-center gap-1.5 text-xs">
            <span class="font-semibold" style="color: {{ $trendColor }};">{{ $trendDir === 'down' ? '' : '+' }}{{ $trendVal }}%</span>
            @if($trendLabel)<span style="color: var(--wms-text-subtle);">{{ $trendLabel }}</span>@endif
        </div>
    @endif
</{{ $tag }}>

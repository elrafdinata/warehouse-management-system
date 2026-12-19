@props(['items' => []])

<nav class="flex items-center gap-1.5 text-xs mb-4" aria-label="Breadcrumb">
    @foreach($items as $i => $item)
        @php
        $isLast = $i === array_key_last($items);
        $label = is_array($item) ? ($item['label'] ?? '') : $item;
        $url = is_array($item) ? ($item['url'] ?? null) : null;
        @endphp
        @if($i > 0)
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0" style="color: var(--wms-text-subtle);"><path d="m9 6 6 6-6 6"/></svg>
        @endif
        @if($url && !$isLast)
            <a href="{{ $url }}" style="color: var(--wms-text-muted);" class="hover:text-[var(--color-brand-600)] transition-colors">{{ $label }}</a>
        @else
            <span class="{{ $isLast ? 'font-semibold' : '' }}" style="color: {{ $isLast ? 'var(--wms-text)' : 'var(--wms-text-muted)' }};">{{ $label }}</span>
        @endif
    @endforeach
</nav>

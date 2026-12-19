@if ($paginator->hasPages())
<nav class="flex items-center justify-between gap-3">
    <p class="text-xs" style="color:var(--wms-text-muted)">{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} / {{ $paginator->total() }}</p>
    <div class="flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <button disabled class="btn btn-ghost btn-sm !px-2 opacity-40"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 6-6 6 6 6"/></svg></button>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-ghost btn-sm !px-2"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 6-6 6 6 6"/></svg></a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))<span class="px-2 text-xs" style="color:var(--wms-text-subtle)">...</span>@endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())<span class="btn btn-primary btn-sm !min-w-[32px]">{{ $page }}</span>
                    @else<a href="{{ $url }}" class="btn btn-ghost btn-sm !min-w-[32px]">{{ $page }}</a>@endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" class="btn btn-ghost btn-sm !px-2"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 6 6 6-6 6"/></svg></a>
        @else<button disabled class="btn btn-ghost btn-sm !px-2 opacity-40"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 6 6 6-6 6"/></svg></button>@endif
    </div>
</nav>
@endif

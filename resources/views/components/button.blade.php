@props(['variant' => 'primary', 'size' => 'md', 'icon' => null, 'iconRight' => null, 'as' => 'button', 'href' => null])

@php
$base = 'btn';
$variants = ['primary'=>'btn-primary','secondary'=>'btn-secondary','danger'=>'btn-danger','success'=>'btn-success','warning'=>'btn-warning','ghost'=>'btn-ghost','outline'=>'btn-outline'];
$sizes = ['sm'=>'btn-sm','lg'=>'btn-lg','md'=>''];
$classes = trim($base . ' ' . ($variants[$variant] ?? 'btn-primary') . ' ' . ($sizes[$size] ?? ''));
$tag = ($as === 'a' || $href) ? 'a' : 'button';
$attrs = $attributes->merge(['class' => $classes]);
if ($tag === 'a') $attrs = $attrs->merge(['href' => $href ?? '#']);
@endphp

<{{ $tag }} {{ $attrs }}>
    @if($icon)<x-icon :name="$icon" size="15" class="shrink-0" />@endif
    @if($slot->isNotEmpty() || !$icon)<span>{{ $slot }}</span>@endif
    @if($iconRight)<x-icon :name="$iconRight" size="15" class="shrink-0" />@endif
</{{ $tag }}>

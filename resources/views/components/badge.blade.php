@props(['color' => 'neutral', 'icon' => null, 'dot' => false, 'data' => null])

@php
if (is_array($data)) { $color = $data['color'] ?? $color; $label = $data['label'] ?? ''; } else { $label = null; }
$colors = ['success','warning','danger','info','violet','neutral'];
$c = in_array($color, $colors) ? $color : 'neutral';
@endphp

<span {{ $attributes->merge(['class' => 'badge badge-' . $c]) }}>
    @if($dot)<span class="w-1.5 h-1.5 rounded-full" style="background: currentColor;"></span>@endif
    {{ $label ?? $slot }}
</span>

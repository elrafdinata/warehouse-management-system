@foreach (['success'=>'success','warning'=>'warning','danger'=>'danger','info'=>'info','error'=>'danger'] as $type => $cls)
    @php $msg = session($type === 'error' ? 'error' : $type); @endphp
    @if ($msg)
        <div class="mb-4 p-3 rounded-lg flex items-center gap-3 fade-in" style="background: var(--color-{{ $cls }}-50); border: 1px solid var(--color-{{ $cls }}-200);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0" style="color: var(--color-{{ $cls }}-600);">
                @if($cls === 'success')<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>@elseif($cls === 'warning')<path d="M12 9v4M12 17h.01"/><path d="m10.3 3.9-8.1 14a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3l-8.1-14a2 2 0 0 0-3.4 0Z"/>@elseif($cls === 'danger')<circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/>@else<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>@endif
            </svg>
            <p class="text-sm">{{ $msg }}</p>
        </div>
    @endif
@endforeach

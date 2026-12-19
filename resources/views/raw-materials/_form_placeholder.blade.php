@php
/**
 * Shared "coming soon" placeholder untuk form create yang belum diimplementasikan penuh.
 * Tetap menampilkan halaman profesional (tidak 404).
 */
@endphp
<x-layouts.app :title="$title" :breadcrumbs="$breadcrumbs ?? []">
    <x-slot:actions><a href="{{ $backUrl ?? route('dashboard') }}" class="btn btn-secondary"><x-icon name="arrow-left" size="16" /> Kembali</a></x-slot:actions>

    <x-card :hover="false">
        <x-empty-state :icon="$icon ?? 'clipboard-check'" :title="$title . ' — Segera Hadir'" :description="($description ?? 'Form ini sedang dalam pengembangan. Sementara ini, Anda dapat melihat data melalui halaman daftar.') ?? ''">
            <x-slot:actions>
                <a href="{{ $backUrl ?? route('dashboard') }}" class="btn btn-primary"><x-icon name="arrow-left" size="16" /> Kembali ke Daftar</a>
            </x-slot:actions>
        </x-empty-state>
    </x-card>
</x-layouts.app>

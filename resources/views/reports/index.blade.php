<x-layouts.app :title="'Laporan'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Analitik'], ['label' => 'Laporan']]">
    @php $tabs = ['stock'=>'Stok','movement'=>'Pergerakan','purchase'=>'Pembelian','supplier'=>'Pemasok']; @endphp
    <div class="flex items-center gap-1.5 mb-4 overflow-x-auto no-scrollbar pb-1">
        @foreach($tabs as $k => $label)
            @php $tc = $tab === $k ? 'btn-primary' : 'btn-secondary'; @endphp
            <a href="{{ route('reports.index', ['tab' => $k]) }}" class="btn btn-sm {{ $tc }} whitespace-nowrap">{{ $label }}</a>
        @endforeach
    </div>
    @if($tab === 'stock')
        @include('reports._stock', ['materials' => $materials, 'totalSku' => $totalSku, 'totalValue' => $totalValue])
    @elseif($tab === 'movement')
        @include('reports._movement', ['movements' => $movements])
    @elseif($tab === 'purchase')
        @include('reports._purchase', ['pos' => $pos, 'prCount' => $prCount, 'poValue' => $poValue])
    @elseif($tab === 'supplier')
        @include('reports._supplier', ['suppliers' => $suppliers])
    @endif
</x-layouts.app>

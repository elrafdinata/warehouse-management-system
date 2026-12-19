<x-layouts.app :title="'Buat Permintaan Pembelian'" :breadcrumbs="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Permintaan Pembelian', 'url' => route('purchase-requests.index')], ['label' => 'Buat']]">
    <x-slot:actions><a href="{{ route('purchase-requests.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" size="16" /> Kembali</a></x-slot:actions>

    {{-- Wizard indicator --}}
    <div class="flex items-center justify-center mb-6">
        <div class="flex items-center gap-2">
            <div class="flex items-center gap-2"><span class="grid place-items-center w-8 h-8 rounded-full text-white text-xs font-bold" style="background: linear-gradient(135deg, var(--color-brand-600), var(--color-brand-500));">1</span><span class="text-sm font-medium">Informasi</span></div>
            <div class="w-12 h-px" style="background: var(--wms-border);"></div>
            <div class="flex items-center gap-2"><span class="grid place-items-center w-8 h-8 rounded-full text-xs font-bold" style="background: var(--wms-surface-2); color: var(--wms-text-muted);">2</span><span class="text-sm text-muted">Material</span></div>
            <div class="w-12 h-px" style="background: var(--wms-border);"></div>
            <div class="flex items-center gap-2"><span class="grid place-items-center w-8 h-8 rounded-full text-xs font-bold" style="background: var(--wms-surface-2); color: var(--wms-text-muted);">3</span><span class="text-sm text-muted">Konfirmasi</span></div>
        </div>
    </div>

    <form method="POST" action="{{ route('purchase-requests.store') }}" class="space-y-5" x-data="prForm(@json($materials))">
        @csrf
        <x-card title="Informasi Permintaan" icon="clipboard-check" :hover="false">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Tanggal Permintaan <span class="text-[color:var(--color-danger-500)]">*</span></label>
                    <input type="date" name="request_date" value="{{ old('request_date', date('Y-m-d')) }}" class="input" required />
                </div>
                <div>
                    <label class="label">Tanggal Dibutuhkan</label>
                    <input type="date" name="required_date" value="{{ old('required_date') }}" class="input" />
                </div>
                <div>
                    <label class="label">Gudang</label>
                    <select name="warehouse_id" class="select">
                        <option value="">- Pilih Gudang -</option>
                        @foreach($warehouses as $w)<option value="{{ $w->id }}" @selected(old('warehouse_id')==$w->id)>{{ $w->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Prioritas</label>
                    <select name="priority" class="select">
                        @php $oldPri = old('priority', 'sedang'); @endphp
                        <option value="rendah" @selected($oldPri==='rendah')>Rendah</option>
                        <option value="sedang" @selected($oldPri==='sedang')>Sedang</option>
                        <option value="tinggi" @selected($oldPri==='tinggi')>Tinggi</option>
                        <option value="urgent" @selected($oldPri==='urgent')>Mendesak</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="label">Keperluan</label>
                    <input name="purpose" value="{{ old('purpose') }}" class="input" placeholder="cth: Kebutuhan produksi mingguan" />
                </div>
                <div class="md:col-span-2">
                    <label class="label">Catatan</label>
                    <textarea name="notes" rows="2" class="textarea">{{ old('notes') }}</textarea>
                </div>
            </div>
        </x-card>

        <x-card :padding="false" :hover="false">
            <x-slot:header>
                <div class="flex items-center justify-between w-full">
                    <div>
                        <h3 class="font-display font-semibold text-[15px]">Item Material</h3>
                        <p class="text-xs text-muted mt-0.5">Pilih bahan baku yang diminta</p>
                    </div>
                    <button type="button" x-on:click="addItem()" class="btn btn-primary btn-sm">
                        <x-icon name="plus" size="14" /> Tambah Item
                    </button>
                </div>
            </x-slot:header>

            <template x-if="items.length === 0">
                <div class="p-8 text-center">
                    <span class="grid place-items-center w-16 h-16 rounded-2xl mx-auto mb-3" style="background: var(--wms-surface-2); color: var(--wms-text-subtle);">
                        <x-icon name="flask" size="30" />
                    </span>
                    <p class="text-sm font-medium">Belum ada item</p>
                    <p class="text-xs text-muted mt-1">Klik "Tambah Item" untuk memilih bahan baku</p>
                </div>
            </template>

            <div x-show="items.length > 0" class="overflow-x-auto">
                <table class="wms-table">
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th class="text-right" style="width:140px;">Jumlah</th>
                            <th class="text-right" style="width:160px;">Harga Satuan</th>
                            <th class="text-right" style="width:160px;">Subtotal</th>
                            <th style="width:50px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr>
                                <td>
                                    <select x-model="item.material_id" name="items[][material_id]" class="select"
                                            x-on:change="updatePrice(index)">
                                        <option value="">- Pilih Bahan -</option>
                                        <template x-for="m in materials" :key="m.id">
                                            <option :value="m.id" x-text="m.code + ' - ' + m.name"></option>
                                        </template>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" step="0.001" min="0" x-model="item.quantity" name="items[][quantity]"
                                           x-on:input="calcSubtotal(index)" class="input text-right" placeholder="0" />
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" x-model="item.unit_price" name="items[][unit_price]"
                                           x-on:input="calcSubtotal(index)" class="input text-right" placeholder="0" />
                                </td>
                                <td class="text-right font-mono font-semibold" x-text="formatRupiah(item.subtotal)"></td>
                                <td>
                                    <button type="button" x-on:click="removeItem(index)" class="btn btn-ghost btn-icon !p-1.5 text-[color:var(--color-danger-600)]">
                                        <x-icon name="trash" size="15" />
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right font-semibold">Total Estimasi</td>
                            <td class="text-right font-display font-bold text-base" x-text="formatRupiah(total())"></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </x-card>

        <div class="flex items-center justify-end gap-2 pb-4">
            <a href="{{ route('purchase-requests.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" size="16" /> Simpan Permintaan
            </button>
        </div>
    </form>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('prForm', (materials) => ({
                materials: materials,
                items: [],
                addItem() {
                    this.items.push({ material_id: '', quantity: 1, unit_price: 0, subtotal: 0 });
                },
                removeItem(index) {
                    this.items.splice(index, 1);
                },
                updatePrice(index) {
                    const id = this.items[index].material_id;
                    const m = this.materials.find(x => x.id == id);
                    if (m) {
                        this.items[index].unit_price = parseFloat(m.unit_price);
                    }
                    this.calcSubtotal(index);
                },
                calcSubtotal(index) {
                    const it = this.items[index];
                    it.subtotal = (parseFloat(it.quantity) || 0) * (parseFloat(it.unit_price) || 0);
                },
                total() {
                    return this.items.reduce((sum, it) => sum + (parseFloat(it.subtotal) || 0), 0);
                },
                formatRupiah(v) {
                    return 'Rp ' + (parseFloat(v) || 0).toLocaleString('id-ID');
                }
            }));
        });
    </script>
    @endpush
</x-layouts.app>

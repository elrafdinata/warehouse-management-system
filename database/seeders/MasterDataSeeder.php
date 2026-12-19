<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Rack;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\WarehouseZone;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // ===== UNITS =====
        $units = collect([
            ['code' => 'KG', 'name' => 'Kilogram'],
            ['code' => 'G', 'name' => 'Gram'],
            ['code' => 'L', 'name' => 'Liter'],
            ['code' => 'ML', 'name' => 'Mililiter'],
            ['code' => 'PCS', 'name' => 'Pieces'],
            ['code' => 'BOX', 'name' => 'Box'],
            ['code' => 'DRUM', 'name' => 'Drum'],
            ['code' => 'KARUNG', 'name' => 'Karung'],
        ])->map(fn ($u) => Unit::firstOrCreate(['code' => $u['code']], $u));

        // ===== CATEGORIES =====
        $categories = collect([
            ['code' => 'KIMIA', 'name' => 'Bahan Kimia'],
            ['code' => 'NABATI', 'name' => 'Bahan Nabati'],
            ['code' => 'AKTIF', 'name' => 'Bahan Aktif'],
            ['code' => 'KEMASAN', 'name' => 'Kemasan'],
            ['code' => 'ADITIF', 'name' => 'Aditif & Pewangi'],
            ['code' => 'PELARUT', 'name' => 'Pelarut'],
        ])->map(fn ($c) => Category::firstOrCreate(['code' => $c['code']], $c));

        // ===== WAREHOUSES =====
        $warehousesData = [
            ['code' => 'GDG-RAW', 'name' => 'Gudang Bahan Baku', 'type' => 'raw_material', 'manager' => 'Budi Santoso', 'capacity' => 5000],
            ['code' => 'GDG-QA', 'name' => 'Gudang Karantina', 'type' => 'quarantine', 'manager' => 'Siti Aminah', 'capacity' => 1000],
            ['code' => 'GDG-PRD', 'name' => 'Gudang Produksi', 'type' => 'production', 'manager' => 'Ahmad Fauzi', 'capacity' => 3000],
            ['code' => 'GDG-FG', 'name' => 'Gudang Barang Jadi', 'type' => 'finished_goods', 'manager' => 'Rina Wati', 'capacity' => 4000],
        ];
        $warehouses = collect();
        foreach ($warehousesData as $w) {
            $warehouses->push(Warehouse::firstOrCreate(['code' => $w['code']], $w));
        }

        // ===== ZONES & RACKS =====
        foreach ($warehouses as $wh) {
            foreach (['A' => 'Zona A - Penyimpanan Utama', 'B' => 'Zona B - Penyimpanan Sekunder'] as $zc => $zn) {
                $zone = WarehouseZone::firstOrCreate(
                    ['warehouse_id' => $wh->id, 'code' => "ZONE-$zc"],
                    ['name' => $zn, 'purpose' => 'Penyimpanan']
                );
                for ($r = 1; $r <= 5; $r++) {
                    $rcode = sprintf('%s-%s%02d', $wh->code, $zc, $r);
                    Rack::firstOrCreate(
                        ['code' => $rcode],
                        ['warehouse_id' => $wh->id, 'warehouse_zone_id' => $zone->id,
                         'name' => "Rak {$zc}{$r}", 'total_levels' => 4, 'capacity' => 200]
                    );
                }
            }
        }

        // ===== SUPPLIERS =====
        $suppliersData = [
            ['code' => 'SPL-001', 'name' => 'PT Kimia Nusantara', 'legal_name' => 'PT Kimia Nusantara Jaya', 'pic_name' => 'Hendra Wijaya', 'pic_phone' => '021-5551234', 'email' => 'sales@kimianusantara.co.id', 'city' => 'Jakarta', 'npwp' => '01.234.567.8-091.000', 'payment_terms' => 'Net 30', 'lead_time_days' => 7, 'rating' => 4.5, 'status' => 'aktif'],
            ['code' => 'SPL-002', 'name' => 'PT Aroma Indonesia', 'legal_name' => 'PT Aroma Indonesia Sejahtera', 'pic_name' => 'Maya Putri', 'pic_phone' => '022-7772345', 'email' => 'info@aromindonesia.com', 'city' => 'Bandung', 'npwp' => '02.345.678.9-012.000', 'payment_terms' => 'Net 45', 'lead_time_days' => 10, 'rating' => 4.2, 'status' => 'aktif'],
            ['code' => 'SPL-003', 'name' => 'PT Surya Chemical', 'legal_name' => 'PT Surya Chemical Industries', 'pic_name' => 'Rudi Hartono', 'pic_phone' => '031-8883456', 'email' => 'order@suryachemical.co.id', 'city' => 'Surabaya', 'npwp' => '03.456.789.0-123.000', 'payment_terms' => 'Net 30', 'lead_time_days' => 5, 'rating' => 4.7, 'status' => 'aktif'],
            ['code' => 'SPL-004', 'name' => 'PT Indo Packaging', 'legal_name' => 'PT Indo Packaging Solution', 'pic_name' => 'Lina Marlina', 'pic_phone' => '021-9994567', 'email' => 'cs@indopackaging.id', 'city' => 'Bekasi', 'npwp' => '04.567.890.1-234.000', 'payment_terms' => 'Net 60', 'lead_time_days' => 14, 'rating' => 3.9, 'status' => 'aktif'],
            ['code' => 'SPL-005', 'name' => 'CV Bumi Kosmetik', 'legal_name' => 'CV Bumi Kosmetik Mandiri', 'pic_name' => 'Dewi Sartika', 'pic_phone' => '024-1115678', 'email' => 'bumikosmetik@gmail.com', 'city' => 'Semarang', 'npwp' => '05.678.901.2-345.000', 'payment_terms' => 'Net 30', 'lead_time_days' => 8, 'rating' => 4.0, 'status' => 'pending'],
            ['code' => 'SPL-006', 'name' => 'PT Murni Sehat', 'legal_name' => 'PT Murni Sehat Farmasi', 'pic_name' => 'Joko Susilo', 'pic_phone' => '0274-2226789', 'email' => 'sales@murnisehat.com', 'city' => 'Yogyakarta', 'npwp' => '06.789.012.3-456.000', 'payment_terms' => 'Net 45', 'lead_time_days' => 12, 'rating' => 4.3, 'status' => 'aktif'],
            ['code' => 'SPL-007', 'name' => 'PT Global Ester', 'legal_name' => 'PT Global Ester Chemical', 'pic_name' => 'Andi Pratama', 'pic_phone' => '021-3337890', 'email' => 'info@globalester.co.id', 'city' => 'Tangerang', 'npwp' => '07.890.123.4-567.000', 'payment_terms' => 'Net 30', 'lead_time_days' => 6, 'rating' => 4.6, 'status' => 'aktif'],
            ['code' => 'SPL-008', 'name' => 'PT Botol Plastik Jaya', 'legal_name' => 'PT Botol Plastik Jaya Abadi', 'pic_name' => 'Farah Diba', 'pic_phone' => '021-4448901', 'email' => 'order@bpj.co.id', 'city' => 'Tangerang', 'npwp' => '08.901.234.5-678.000', 'payment_terms' => 'Net 30', 'lead_time_days' => 9, 'rating' => 3.8, 'status' => 'nonaktif'],
        ];
        $suppliers = collect();
        foreach ($suppliersData as $s) {
            $suppliers->push(Supplier::firstOrCreate(['code' => $s['code']], $s));
        }

        // ===== RAW MATERIALS (spesifik kosmetik filling) =====
        $materialsData = [
            ['code' => 'RM-00001', 'name' => 'Vitamin E Acetate', 'category' => 'AKTIF', 'supplier' => 'SPL-001', 'unit' => 'KG', 'reorder' => 50, 'price' => 285000, 'expiry' => true],
            ['code' => 'RM-00002', 'name' => 'Glycerin USP', 'category' => 'KIMIA', 'supplier' => 'SPL-003', 'unit' => 'KG', 'reorder' => 100, 'price' => 32000, 'expiry' => true],
            ['code' => 'RM-00003', 'name' => 'Stearic Acid', 'category' => 'KIMIA', 'supplier' => 'SPL-003', 'unit' => 'KG', 'reorder' => 80, 'price' => 45000, 'expiry' => true],
            ['code' => 'RM-00004', 'name' => 'Titanium Dioxide', 'category' => 'KIMIA', 'supplier' => 'SPL-001', 'unit' => 'KG', 'reorder' => 30, 'price' => 120000, 'expiry' => true],
            ['code' => 'RM-00005', 'name' => 'Aloe Vera Extract', 'category' => 'NABATI', 'supplier' => 'SPL-002', 'unit' => 'L', 'reorder' => 40, 'price' => 95000, 'expiry' => true],
            ['code' => 'RM-00006', 'name' => 'Fragrance Vanilla', 'category' => 'ADITIF', 'supplier' => 'SPL-002', 'unit' => 'L', 'reorder' => 25, 'price' => 110000, 'expiry' => true],
            ['code' => 'RM-00007', 'name' => 'Alkohol 96%', 'category' => 'PELARUT', 'supplier' => 'SPL-003', 'unit' => 'L', 'reorder' => 200, 'price' => 18000, 'expiry' => true],
            ['code' => 'RM-00008', 'name' => 'Cetyl Alcohol', 'category' => 'KIMIA', 'supplier' => 'SPL-007', 'unit' => 'KG', 'reorder' => 60, 'price' => 58000, 'expiry' => true],
            ['code' => 'RM-00009', 'name' => 'Minyak Jojoba', 'category' => 'NABATI', 'supplier' => 'SPL-005', 'unit' => 'L', 'reorder' => 20, 'price' => 320000, 'expiry' => true],
            ['code' => 'RM-00010', 'name' => 'Asam Sitrat', 'category' => 'KIMIA', 'supplier' => 'SPL-003', 'unit' => 'KG', 'reorder' => 35, 'price' => 28000, 'expiry' => true],
            ['code' => 'RM-00011', 'name' => 'Propylene Glycol', 'category' => 'KIMIA', 'supplier' => 'SPL-007', 'unit' => 'L', 'reorder' => 90, 'price' => 42000, 'expiry' => true],
            ['code' => 'RM-00012', 'name' => 'Botol PET 100ml', 'category' => 'KEMASAN', 'supplier' => 'SPL-004', 'unit' => 'PCS', 'reorder' => 5000, 'price' => 1500, 'expiry' => false],
            ['code' => 'RM-00013', 'name' => 'Tutup Pump 28mm', 'category' => 'KEMASAN', 'supplier' => 'SPL-008', 'unit' => 'PCS', 'reorder' => 4000, 'price' => 2200, 'expiry' => false],
            ['code' => 'RM-00014', 'name' => 'Label Stiker 5x8', 'category' => 'KEMASAN', 'supplier' => 'SPL-004', 'unit' => 'PCS', 'reorder' => 10000, 'price' => 350, 'expiry' => false],
            ['code' => 'RM-00015', 'name' => 'Karagenan', 'category' => 'NABATI', 'supplier' => 'SPL-006', 'unit' => 'KG', 'reorder' => 25, 'price' => 145000, 'expiry' => true],
            ['code' => 'RM-00016', 'name' => 'Niacinamide 99%', 'category' => 'AKTIF', 'supplier' => 'SPL-001', 'unit' => 'KG', 'reorder' => 15, 'price' => 480000, 'expiry' => true],
            ['code' => 'RM-00017', 'name' => 'Hyaluronic Acid', 'category' => 'AKTIF', 'supplier' => 'SPL-001', 'unit' => 'KG', 'reorder' => 8, 'price' => 1250000, 'expiry' => true],
            ['code' => 'RM-00018', 'name' => 'D-Panthenol', 'category' => 'AKTIF', 'supplier' => 'SPL-006', 'unit' => 'KG', 'reorder' => 18, 'price' => 380000, 'expiry' => true],
            ['code' => 'RM-00019', 'name' => 'Xanthan Gum', 'category' => 'ADITIF', 'supplier' => 'SPL-003', 'unit' => 'KG', 'reorder' => 22, 'price' => 78000, 'expiry' => true],
            ['code' => 'RM-00020', 'name' => 'Aquadest / Air Murni', 'category' => 'PELARUT', 'supplier' => 'SPL-003', 'unit' => 'L', 'reorder' => 500, 'price' => 2500, 'expiry' => true],
        ];

        $rawWarehouse = $warehouses->firstWhere('code', 'GDG-RAW');
        $racks = Rack::where('warehouse_id', $rawWarehouse->id)->get();

        foreach ($materialsData as $m) {
            $mat = RawMaterial::firstOrCreate(
                ['code' => $m['code']],
                [
                    'name' => $m['name'],
                    'barcode' => '899' . str_pad(rand(0, 999999999), 9, '0', STR_PAD_LEFT),
                    'category_id' => $categories->firstWhere('code', $m['category'])->id,
                    'default_supplier_id' => $suppliers->firstWhere('code', $m['supplier'])->id,
                    'unit_id' => $units->firstWhere('code', $m['unit'])->id,
                    'reorder_point' => $m['reorder'],
                    'safety_stock' => round($m['reorder'] * 0.5),
                    'unit_price' => $m['price'],
                    'has_expiry' => $m['expiry'],
                    'requires_qc' => true,
                    'storage_condition' => $m['expiry'] ? 'Sejuk & Kering' : 'Standar',
                    'status' => 'aktif',
                ]
            );

            // Buat 1-2 batch + inventory dengan variasi stok
            $batchCount = $m['expiry'] ? 2 : 1;
            for ($b = 1; $b <= $batchCount; $b++) {
                $expired = $m['expiry']
                    ? now()->addMonths(rand(-2, 18))->toDateString()
                    : null;
                $batch = Batch::firstOrCreate(
                    ['batch_number' => $m['code'] . '-B' . $b . '-' . date('y')],
                    [
                        'raw_material_id' => $mat->id,
                        'supplier_id' => $mat->default_supplier_id,
                        'reference_no' => 'INIT-' . $b,
                        'manufactured_at' => now()->subMonths(rand(1, 10)),
                        'expired_at' => $expired,
                        'status' => $expired && strtotime($expired) < time() ? 'expired' : 'aktif',
                    ]
                );

                // Variasi stok: beberapa menipis/habis
                $roll = rand(1, 100);
                if ($roll <= 10) {
                    $qty = 0; // habis
                } elseif ($roll <= 30) {
                    $qty = round($mat->reorder_point * rand(2, 9) / 10, 1); // menipis
                } else {
                    $qty = round($mat->reorder_point * rand(12, 40) / 10, 1); // aman
                }

                Inventory::firstOrCreate(
                    ['raw_material_id' => $mat->id, 'warehouse_id' => $rawWarehouse->id, 'batch_id' => $batch->id],
                    [
                        'rack_id' => $racks->isNotEmpty() ? $racks->random()->id : null,
                        'quantity' => $qty,
                        'reserved_quantity' => $qty > 0 ? round($qty * rand(0, 15) / 100, 1) : 0,
                        'unit_price' => $mat->unit_price,
                        'status' => $qty <= 0 ? 'available' : 'available',
                    ]
                );
            }
        }
    }
}

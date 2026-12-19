<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Approval;
use App\Models\AppNotification;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\GoodsIssue;
use App\Models\GoodsIssueItem;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\RawMaterial;
use App\Models\StockAdjustment;
use App\Models\StockOpname;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class DemoTransactionsSeeder extends Seeder
{
    public function run(): void
    {
        $rawWh = Warehouse::where('code', 'GDG-RAW')->first();
        $materials = RawMaterial::with('unit')->get();
        $suppliers = Supplier::where('status', 'aktif')->get();
        $purchaser = User::role('purchasing')->first();
        $operator = User::role('operator')->first();
        $adminWh = User::role('admin_warehouse')->first();
        $requester = $adminWh ?? $purchaser;

        $month = (int) now()->format('m');
        $year = now()->year;

        // ============ PURCHASE REQUESTS ============
        $prStatuses = ['approved', 'approved', 'approved', 'pending', 'approved', 'rejected', 'pending', 'approved', 'pending', 'approved'];
        for ($i = 1; $i <= 10; $i++) {
            $status = $prStatuses[$i - 1];
            $pr = PurchaseRequest::create([
                'pr_number' => sprintf('PR-%s%02d-%04d', $year, $month, $i),
                'request_date' => now()->subDays(rand(1, 25)),
                'required_date' => now()->addDays(rand(5, 30)),
                'warehouse_id' => $rawWh->id,
                'requester_id' => $requester->id,
                'priority' => collect(['rendah', 'sedang', 'tinggi', 'urgent'])->random(),
                'purpose' => collect(['Kebutuhan produksi mingguan', 'Restock bahan baku', 'Antisipasi lead time supplier', 'Kebutuhan kampan promo'])->random(),
                'notes' => 'Dibuat otomatis untuk demonstrasi.',
                'status' => $status,
            ]);

            $itemCount = rand(2, 5);
            $total = 0;
            foreach ($materials->random($itemCount) as $mat) {
                $qty = rand(10, 100);
                $price = (float) $mat->unit_price;
                PurchaseRequestItem::create([
                    'purchase_request_id' => $pr->id,
                    'raw_material_id' => $mat->id,
                    'unit_id' => $mat->unit_id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'note' => null,
                ]);
                $total += $qty * $price;
            }
            $pr->update(['total_value' => $total]);

            // Buat approval record untuk PR yang sudah pernah diajukan
            if (in_array($status, ['pending', 'approved', 'rejected'])) {
                $this->createApproval($pr, $status);
            }
        }

        // ============ PURCHASE ORDERS (dari PR approved) ============
        $approvedPRs = PurchaseRequest::where('status', 'approved')->get();
        $poStatuses = ['received', 'received', 'approved', 'sent', 'approved', 'partial', 'approved', 'received'];
        $poIdx = 1;
        foreach ($approvedPRs->take(8) as $pr) {
            $status = $poStatuses[$poIdx - 1] ?? 'approved';
            $supplier = $suppliers->random();
            $po = PurchaseOrder::create([
                'po_number' => sprintf('PO-%s%02d-%04d', $year, $month, $poIdx),
                'purchase_request_id' => $pr->id,
                'supplier_id' => $supplier->id,
                'purchaser_id' => $purchaser->id,
                'order_date' => now()->subDays(rand(1, 20)),
                'expected_delivery_date' => now()->addDays(rand(1, 14)),
                'tax_percent' => 11.00,
                'shipping_cost' => rand(0, 1) ? 250000 : 0,
                'payment_terms' => $supplier->payment_terms,
                'notes' => 'Mohon kirim sesuai jadwal.',
                'status' => $status,
            ]);
            $poIdx++;

            $sub = 0;
            foreach ($pr->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'raw_material_id' => $item->raw_material_id,
                    'unit_id' => $item->unit_id,
                    'quantity' => (float) $item->quantity,
                    'received_quantity' => in_array($status, ['received', 'partial']) ? (float) $item->quantity * (rand(5, 10) / 10) : 0,
                    'unit_price' => (float) $item->unit_price,
                ]);
                $sub += (float) $item->quantity * (float) $item->unit_price;
            }
            $po->update(['subtotal' => $sub, 'discount' => 0]);
            $po->recalculateTotals();
        }

        // ============ GOODS RECEIPTS ============
        $receivedPOs = PurchaseOrder::whereIn('status', ['received', 'partial'])->get();
        $grIdx = 1;
        foreach ($receivedPOs as $po) {
            $gr = GoodsReceipt::create([
                'gr_number' => sprintf('GR-%s%02d-%04d', $year, $month, $grIdx),
                'purchase_order_id' => $po->id,
                'supplier_id' => $po->supplier_id,
                'warehouse_id' => $rawWh->id,
                'received_by' => $operator->id,
                'received_date' => now()->subDays(rand(0, 10)),
                'delivery_note_no' => 'SJ-' . rand(1000, 9999),
                'vehicle_plate' => 'B ' . rand(1000, 9999) . ' ' . collect(['ABC', 'XYZ', 'KLM', 'DEF'])->random(),
                'qc_status' => 'approved',
                'qc_notes' => 'Memenuhi standar mutu.',
                'status' => 'finished',
            ]);
            $grIdx++;

            foreach ($po->items as $item) {
                if ($item->received_quantity > 0) {
                    GoodsReceiptItem::create([
                        'goods_receipt_id' => $gr->id,
                        'raw_material_id' => $item->raw_material_id,
                        'unit_id' => $item->unit_id,
                        'batch_number' => 'B' . rand(1000, 9999),
                        'expired_at' => now()->addMonths(rand(6, 24)),
                        'quantity' => (float) $item->received_quantity,
                        'unit_price' => (float) $item->unit_price,
                        'qc_status' => 'approved',
                    ]);

                    // Catat movement masuk
                    $this->recordMovement($item->raw_material_id, $rawWh->id, 'in', (float) $item->received_quantity, $gr);
                }
            }
        }

        // ============ GOODS ISSUES ============
        for ($i = 1; $i <= 6; $i++) {
            $status = collect(['released', 'approved', 'released', 'released', 'approved', 'pending'])->random();
            $gi = GoodsIssue::create([
                'gi_number' => sprintf('GI-%s%02d-%04d', $year, $month, $i),
                'warehouse_id' => $rawWh->id,
                'issued_by' => $adminWh->id ?? $operator->id,
                'purpose' => 'produksi',
                'destination' => 'Gudang Produksi — Line Filling 1',
                'reference_no' => 'WO-' . rand(100, 999),
                'issued_date' => now()->subDays(rand(0, 12)),
                'notes' => 'Pengeluaran untuk produksi batch hari ini.',
                'status' => $status,
            ]);

            foreach ($materials->random(rand(2, 4)) as $mat) {
                $qty = rand(5, 50);
                GoodsIssueItem::create([
                    'goods_issue_id' => $gi->id,
                    'raw_material_id' => $mat->id,
                    'unit_id' => $mat->unit_id,
                    'quantity' => $qty,
                    'unit_price' => (float) $mat->unit_price,
                ]);
                if ($status === 'released') {
                    $this->recordMovement($mat->id, $rawWh->id, 'out', $qty, $gi);
                }
            }
            if (in_array($status, ['pending', 'approved'])) {
                $this->createApproval($gi, $status === 'pending' ? 'pending' : 'approved');
            }
        }

        // ============ STOCK ADJUSTMENTS ============
        $saReasons = ['damage', 'lost', 'correction', 'expired', 'transfer', 'other'];
        for ($i = 1; $i <= 4; $i++) {
            StockAdjustment::create([
                'sa_number' => sprintf('SA-%s%02d-%04d', $year, $month, $i),
                'warehouse_id' => $rawWh->id,
                'requested_by' => $adminWh->id ?? $operator->id,
                'reason' => $saReasons[array_rand($saReasons)],
                'description' => 'Penyesuaian dari hasil kontrol stok berkala.',
                'status' => collect(['applied', 'approved', 'pending', 'applied'])->random(),
            ]);
        }

        // ============ STOCK OPNAMES ============
        StockOpname::create([
            'so_number' => sprintf('SO-%s%02d-%04d', $year, $month, 1),
            'warehouse_id' => $rawWh->id,
            'conducted_by' => $operator->id,
            'schedule_name' => 'Stock Opname Bulanan Juli',
            'start_date' => now()->subDays(5),
            'end_date' => now()->subDays(3),
            'total_items' => $materials->count(),
            'checked_items' => (int) ($materials->count() * 0.8),
            'status' => 'in_progress',
            'summary' => 'Opname berjalan, 80% item telah diperiksa.',
        ]);

        // ============ ACTIVITY LOGS ============
        $users = User::all();
        $actions = ['login', 'create', 'update', 'approve', 'reject', 'export', 'print'];
        for ($i = 0; $i < 40; $i++) {
            $u = $users->random();
            $action = $actions[array_rand($actions)];
            ActivityLog::create([
                'user_id' => $u->id,
                'user_name' => $u->name,
                'action' => $action,
                'subject_type' => collect(['App\Models\RawMaterial', 'App\Models\PurchaseRequest', 'App\Models\GoodsReceipt', 'App\Models\Supplier'])->random(),
                'subject_id' => rand(1, 20),
                'description' => match ($action) {
                    'login' => "{$u->name} masuk ke sistem",
                    'create' => "{$u->name} menambahkan data baru",
                    'update' => "{$u->name} memperbarui data",
                    'approve' => "{$u->name} menyetujui dokumen",
                    'reject' => "{$u->name} menolak dokumen",
                    'export' => "{$u->name} mengekspor laporan",
                    'print' => "{$u->name} mencetak dokumen",
                    default => "{$u->name} melakukan aktivitas",
                },
                'ip_address' => '192.168.1.' . rand(10, 200),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0)',
                'created_at' => now()->subMinutes(rand(1, 5000)),
            ]);
        }

        // ============ NOTIFICATIONS ============
        $notifTemplates = [
            ['type' => 'approval', 'category' => 'approval', 'title' => 'Persetujuan Menunggu', 'message' => 'Ada 3 dokumen Purchase Request menunggu persetujuan Anda.'],
            ['type' => 'stock', 'category' => 'stock', 'title' => 'Stok Menipis', 'message' => 'Stok Vitamin E Acetate berada di bawah titik pemesanan ulang.'],
            ['type' => 'warning', 'category' => 'gr', 'title' => 'Penerimaan Baru', 'message' => 'Goods Receipt GR-' . date('Y') . '001 membutuhkan inspeksi QC.'],
            ['type' => 'info', 'category' => 'system', 'title' => 'Pemeliharaan Terjadwal', 'message' => 'Sistem akan menjalani backup otomatis malam ini pukul 23:00.'],
            ['type' => 'danger', 'category' => 'stock', 'title' => 'Material Kedaluwarsa', 'message' => 'Ditemukan batch material yang akan kedaluwarsa dalam 30 hari.'],
        ];
        foreach (User::all() as $u) {
            foreach ($notifTemplates as $t) {
                AppNotification::create(array_merge($t, [
                    'user_id' => $u->id,
                    'is_read' => rand(0, 1) === 1,
                    'link' => '/dashboard',
                    'created_at' => now()->subHours(rand(1, 72)),
                ]));
            }
        }
    }

    private function createApproval($document, string $status): void
    {
        $flow = $document->getApprovalFlow();
        $currentStep = match ($status) {
            'approved' => count($flow),
            'rejected' => 1,
            'pending' => 1,
            default => 0,
        };

        $approval = Approval::create([
            'approvable_type' => get_class($document),
            'approvable_id' => $document->id,
            'document_no' => $document->getDocumentNumber(),
            'title' => $document->getApprovalTitle(),
            'priority' => $document->priority ?? 'sedang',
            'requested_by' => $document->{method_exists($document, 'getRequesterId') ? 'getRequesterId' : 'getRequesterId'}(),
            'current_step' => $currentStep,
            'total_steps' => count($flow),
            'status' => $status,
            'finalized_at' => in_array($status, ['approved', 'rejected']) ? now() : null,
        ]);

        foreach ($flow as $i => $step) {
            $action = $i < $currentStep ? 'approved' : ($i === $currentStep - 1 && $status === 'rejected' ? 'rejected' : 'pending');
            $approval->steps()->create([
                'step' => $i,
                'role_name' => $step['role'],
                'label' => $step['label'] ?? $step['role'],
                'action' => $action,
                'acted_at' => $i < $currentStep ? now()->subHours(rand(1, 48)) : null,
            ]);
        }
    }

    private function recordMovement(int $materialId, int $warehouseId, string $type, float $qty, $reference): void
    {
        $inv = Inventory::where('raw_material_id', $materialId)->latest()->first();
        InventoryMovement::create([
            'reference_type' => get_class($reference),
            'reference_id' => $reference->id,
            'movement_no' => 'MOV-' . strtoupper(substr(uniqid(), -8)),
            'raw_material_id' => $materialId,
            'warehouse_id' => $warehouseId,
            'batch_id' => $inv?->batch_id,
            'type' => $type,
            'quantity' => $type === 'out' ? -$qty : $qty,
            'quantity_before' => 0,
            'quantity_after' => 0,
            'user_id' => User::role('operator')->first()?->id,
            'moved_at' => now(),
        ]);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel transaksi inti WMS.
 * Setiap dokumen transaksi memiliki:
 *   - status (alur kerja approval)
 *   - document_number (nomor unik)
 *   - relasi ke requester & approver
 */
return new class extends Migration
{
    public function up(): void
    {
        // ====================== PURCHASE REQUEST ======================
        Schema::create('purchase_requests', function (Blueprint $table) {
            $table->id();
            $table->string('pr_number')->unique()->comment('PR-YYYYMM-0001');
            $table->date('request_date');
            $table->date('required_date')->nullable();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->string('priority')->default('sedang')->comment('rendah, sedang, tinggi, urgent');
            $table->string('purpose')->nullable()->comment('tujuan/keperluan');
            $table->text('notes')->nullable();
            $table->string('status')->default('draft')->index();
            $table->decimal('total_value', 18, 2)->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('purchase_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_request_id')->constrained('purchase_requests')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->decimal('quantity', 16, 3);
            $table->decimal('unit_price', 16, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // ====================== PURCHASE ORDER ======================
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique()->comment('PO-YYYYMM-0001');
            $table->foreignId('purchase_request_id')->nullable()->constrained('purchase_requests')->nullOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('purchaser_id')->constrained('users')->cascadeOnDelete();
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('discount', 18, 2)->default(0);
            $table->decimal('tax_percent', 5, 2)->default(11.00)->comment('PPN %');
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('shipping_cost', 18, 2)->default(0);
            $table->decimal('grand_total', 18, 2)->default(0);
            $table->string('payment_terms')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->decimal('quantity', 16, 3);
            $table->decimal('received_quantity', 16, 3)->default(0);
            $table->decimal('unit_price', 16, 2);
            $table->decimal('line_total', 18, 2)->default(0);
            $table->timestamps();
        });

        // ====================== GOODS RECEIPT (Penerimaan) ======================
        Schema::create('goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('gr_number')->unique()->comment('GR-YYYYMM-0001');
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('received_by')->constrained('users')->cascadeOnDelete();
            $table->date('received_date');
            $table->string('delivery_note_no')->nullable()->comment('nomor surat jalan');
            $table->string('vehicle_plate')->nullable();
            $table->enum('qc_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('qc_notes')->nullable();
            $table->string('status')->default('draft')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('goods_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goods_receipt_id')->constrained('goods_receipts')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->foreignId('rack_id')->nullable()->constrained('racks')->nullOnDelete();
            $table->string('batch_number')->nullable();
            $table->date('expired_at')->nullable();
            $table->decimal('quantity', 16, 3);
            $table->decimal('unit_price', 16, 2)->default(0);
            $table->enum('qc_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });

        // ====================== GOODS ISSUE (Pengeluaran) ======================
        Schema::create('goods_issues', function (Blueprint $table) {
            $table->id();
            $table->string('gi_number')->unique()->comment('GI-YYYYMM-0001');
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('issued_by')->constrained('users')->cascadeOnDelete();
            $table->string('purpose')->nullable()->comment('tujuan: produksi, transfer, retur, lainnya');
            $table->string('destination')->nullable()->comment('tujuan pengeluaran');
            $table->string('reference_no')->nullable()->comment('no produksi/wo');
            $table->date('issued_date');
            $table->text('notes')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('goods_issue_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goods_issue_id')->constrained('goods_issues')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->decimal('quantity', 16, 3);
            $table->decimal('unit_price', 16, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // ====================== STOCK ADJUSTMENT (Penyesuaian) ======================
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('sa_number')->unique()->comment('SA-YYYYMM-0001');
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->enum('reason', ['damage', 'lost', 'correction', 'expired', 'transfer', 'other']);
            $table->text('description')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('stock_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_adjustment_id')->constrained('stock_adjustments')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->decimal('quantity_before', 16, 3)->default(0);
            $table->decimal('quantity_after', 16, 3)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // ====================== STOCK OPNAME ======================
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('so_number')->unique()->comment('SO-YYYYMM-0001');
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('conducted_by')->constrained('users')->cascadeOnDelete();
            $table->string('schedule_name')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('total_items')->default(0);
            $table->integer('checked_items')->default(0);
            $table->string('status')->default('draft')->index();
            $table->text('summary')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained('stock_opnames')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->decimal('system_quantity', 16, 3)->default(0);
            $table->decimal('actual_quantity', 16, 3)->default(0);
            $table->decimal('variance', 16, 3)->default(0);
            $table->enum('check_status', ['pending', 'checked'])->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opname_items');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('stock_adjustment_items');
        Schema::dropIfExists('stock_adjustments');
        Schema::dropIfExists('goods_issue_items');
        Schema::dropIfExists('goods_issues');
        Schema::dropIfExists('goods_receipt_items');
        Schema::dropIfExists('goods_receipts');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('purchase_request_items');
        Schema::dropIfExists('purchase_requests');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // --- CATEGORIES (Kategori Material) ---
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // --- UNITS (Satuan) ---
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('mis. KG, LTR');
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // --- SUPPLIERS (Pemasok) ---
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('mis. SPL-001');
            $table->string('name');
            $table->string('legal_name')->nullable();
            $table->string('pic_name')->nullable()->comment('Person in charge');
            $table->string('pic_phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('npwp')->nullable();
            $table->string('payment_terms')->nullable()->comment('termin pembayaran');
            $table->decimal('lead_time_days', 5, 1)->default(7)->comment('waktu tunggu rata-rata');
            $table->decimal('rating', 3, 2)->default(3.00)->comment('rating 0-5');
            $table->string('status')->default('aktif')->comment('aktif, nonaktif, blacklist, pending');
            $table->softDeletes();
            $table->timestamps();
        });

        // --- RAW MATERIALS (Bahan Baku) ---
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('SKU, mis. RM-00001');
            $table->string('name');
            $table->string('barcode')->nullable()->unique();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('default_supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('type')->nullable()->comment('jenis bahan: kimia, nabati, kemasan, dll');
            $table->decimal('reorder_point', 14, 3)->default(0)->comment('stok minimum');
            $table->decimal('safety_stock', 14, 3)->default(0)->comment('stok pengaman');
            $table->decimal('unit_price', 16, 2)->default(0)->comment('harga per satuan');
            $table->boolean('has_expiry')->default(true)->comment('apakah punya expired date');
            $table->boolean('requires_qc')->default(true);
            $table->string('storage_condition')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('aktif')->comment('aktif, nonaktif');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['category_id', 'status']);
        });

        // --- BATCHES (Batch / Lot dengan expired) ---
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->string('batch_number')->unique()->comment('nomor batch/lot');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('reference_no')->nullable()->comment('referensi PO/GR');
            $table->date('manufactured_at')->nullable();
            $table->date('expired_at')->nullable();
            $table->string('status')->default('aktif')->comment('aktif, expired, quarantined, destroyed');
            $table->softDeletes();
            $table->timestamps();

            $table->index('expired_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
        Schema::dropIfExists('raw_materials');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('units');
        Schema::dropIfExists('categories');
    }
};

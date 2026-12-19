<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // --- INVENTORY (Stok per material x gudang x batch) ---
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('rack_id')->nullable()->constrained('racks')->nullOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->decimal('quantity', 16, 3)->default(0);
            $table->decimal('reserved_quantity', 16, 3)->default(0)->comment('stok yang direservasi');
            $table->decimal('unit_price', 16, 2)->default(0);
            $table->string('status')->default('available')->comment('available, reserved, blocked, expired');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['raw_material_id', 'warehouse_id', 'batch_id'], 'uniq_inv_mat_wh_batch');
            $table->index(['warehouse_id', 'status']);
        });

        // --- INVENTORY MOVEMENTS (Riwayat pergerakan stok) ---
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->string('reference_type')->nullable()->comment('model terkait: GoodsReceipt, GoodsIssue, dll');
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('movement_no')->unique()->comment('nomor: MOV-...');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->enum('type', ['in', 'out', 'transfer', 'adjustment', 'reservation', 'return', 'production', 'destroyed', 'expired']);
            $table->decimal('quantity', 16, 3)->comment('positif=in, negatif=out sesuai type');
            $table->decimal('quantity_before', 16, 3)->default(0);
            $table->decimal('quantity_after', 16, 3)->default(0);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason')->nullable();
            $table->timestamp('moved_at')->useCurrent();
            $table->timestamps();

            $table->index(['raw_material_id', 'moved_at']);
            $table->index(['warehouse_id', 'moved_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
        Schema::dropIfExists('inventories');
    }
};

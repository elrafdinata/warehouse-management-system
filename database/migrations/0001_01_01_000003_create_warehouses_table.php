<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // --- WAREHOUSES (Gudang) ---
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Kode gudang, mis. GDG-RAW');
            $table->string('name');
            $table->string('type')->default('raw_material')->comment('raw_material, quarantine, production, finished_goods');
            $table->string('manager')->nullable();
            $table->text('address')->nullable();
            $table->decimal('capacity', 12, 2)->default(0)->comment('Kapasitas total');
            $table->string('capacity_unit')->default('palet');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // Hubungkan FK users.warehouse_id
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->nullOnDelete();
        });

        // --- WAREHOUSE ZONES (Zona) ---
        Schema::create('warehouse_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('code')->comment('mis. ZONE-A');
            $table->string('name');
            $table->string('purpose')->nullable()->comment('tujuan zona');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // --- RACKS (Rak) ---
        Schema::create('racks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('warehouse_zone_id')->nullable()->constrained('warehouse_zones')->nullOnDelete();
            $table->string('code')->comment('mis. RACK-A01');
            $table->string('name');
            $table->integer('total_levels')->default(1)->comment('jumlah tingkat');
            $table->decimal('capacity', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
        });
        Schema::dropIfExists('racks');
        Schema::dropIfExists('warehouse_zones');
        Schema::dropIfExists('warehouses');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // --- APPROVALS (Workflow Approval bertingkat) ---
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->string('approvable_type')->comment('model: PurchaseRequest, PurchaseOrder, dll');
            $table->unsignedBigInteger('approvable_id');
            $table->string('document_no')->nullable()->comment('nomor dokumen untuk display');
            $table->string('title')->nullable();
            $table->string('priority')->default('sedang');
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->integer('current_step')->default(0)->comment('step persetujuan saat ini');
            $table->integer('total_steps')->default(3);
            $table->string('status')->default('pending')->comment('pending, approved, rejected, revision');
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();

            $table->index(['approvable_type', 'approvable_id']);
        });

        Schema::create('approval_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approval_id')->constrained('approvals')->cascadeOnDelete();
            $table->integer('step')->comment('urutan step');
            $table->string('role_name')->comment('role yang harus approve pada step ini');
            $table->string('label')->nullable()->comment('mis. Supervisor Gudang');
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', ['pending', 'approved', 'rejected', 'revision'])->default('pending');
            $table->text('comment')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();
        });

        // --- ACTIVITY LOGS (Audit Trail) ---
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_name')->nullable();
            $table->string('action')->comment('create, update, delete, approve, reject, login, logout, export, dll');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description')->nullable();
            $table->json('properties')->nullable()->comment('old/new values');
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['action', 'created_at']);
            $table->index(['subject_type', 'subject_id']);
        });

        // --- APP NOTIFICATIONS (selain Laravel notifications bawaan) ---
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->comment('penerima; null = broadcast');
            $table->string('type')->comment('info, success, warning, danger, approval, stock');
            $table->string('category')->comment('approval, stock, pr, po, gr, gi, system');
            $table->string('title');
            $table->text('message');
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('approval_steps');
        Schema::dropIfExists('approvals');
    }
};

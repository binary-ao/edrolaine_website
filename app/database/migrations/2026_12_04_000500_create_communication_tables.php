<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('organization', 150)->nullable();
            $table->string('email', 150);
            $table->string('phone', 40)->nullable();
            $table->string('subject', 150);
            $table->text('message');
            $table->timestamp('read_at')->nullable()->index();
            $table->foreignId('read_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index('created_at');
        });

        Schema::create('quotation_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();      // ex.: PP-2026-0001
            $table->string('name', 120);
            $table->string('organization', 150);
            $table->string('email', 150);
            $table->string('phone', 40);
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('service_label')->nullable();    // nome do serviço no momento do pedido
            $table->text('description');
            $table->string('status', 20)->default('received');
            $table->timestamp('read_at')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['service_id', 'created_at']);
        });

        // Anexos guardados no disco privado (fora da pasta pública).
        Schema::create('quotation_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_request_id')->constrained('quotation_requests')->cascadeOnDelete();
            $table->string('disk', 30)->default('quotations');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });

        // Observações internas e histórico de estados.
        Schema::create('quotation_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_request_id')->constrained('quotation_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body')->nullable();
            $table->string('status_from', 20)->nullable();
            $table->string('status_to', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 30);
            $table->string('subject_type', 60)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description');
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('quotation_notes');
        Schema::dropIfExists('quotation_attachments');
        Schema::dropIfExists('quotation_requests');
        Schema::dropIfExists('contact_messages');
    }
};

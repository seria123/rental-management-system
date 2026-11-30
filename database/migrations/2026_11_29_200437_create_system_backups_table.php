<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_backups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('full'); // full, incremental, database_only, files_only
            $table->string('status')->default('pending'); // pending, in_progress, completed, failed, cancelled
            $table->string('storage_disk')->default('local'); // local, s3, etc.
            $table->string('file_path')->nullable();
            $table->unsignedBigInteger('file_size')->nullable(); // in bytes
            $table->string('checksum')->nullable(); // SHA256 or similar
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->json('metadata')->nullable(); // tables included, databases, etc.
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['status', 'type']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_backups');
    }
};
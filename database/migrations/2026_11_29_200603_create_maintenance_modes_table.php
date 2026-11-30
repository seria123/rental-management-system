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
        Schema::create('maintenance_modes', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(false);
            $table->string('title')->default('System Maintenance');
            $table->text('message')->nullable();
            $table->string('allowed_ips')->nullable(); // comma-separated IPs that can access during maintenance
            $table->string('secret')->nullable(); // secret token for bypass
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->foreignId('activated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('deactivated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Ensure only one active maintenance mode
            $table->unique('is_active', 'unique_active_maintenance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_modes');
    }
};
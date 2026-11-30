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
        Schema::table('failed_jobs', function (Blueprint $table) {
            $table->string('status')->default('failed')->after('failed_at'); // failed, retrying, resolved, ignored
            $table->unsignedInteger('retry_count')->default(0)->after('status');
            $table->text('resolution_notes')->nullable()->after('retry_count');
            $table->foreignId('resolved_by')->nullable()->constrained('users')->onDelete('set null')->after('resolution_notes');
            $table->timestamp('resolved_at')->nullable()->after('resolved_by');
            $table->string('exception_class')->nullable()->after('exception');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('failed_jobs', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'retry_count',
                'resolution_notes',
                'resolved_by',
                'resolved_at',
                'exception_class',
            ]);
        });
    }
};
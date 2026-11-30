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
        Schema::create('bugs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('severity')->default('medium'); // critical, high, medium, low
            $table->string('status')->default('open'); // open, in_progress, testing, resolved, closed, rejected
            $table->string('category')->nullable(); // ui, backend, api, database, security, performance, other
            $table->foreignId('reported_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->text('investigation_notes')->nullable();
            $table->text('fix_description')->nullable();
            $table->text('steps_to_reproduce')->nullable();
            $table->string('environment')->nullable(); // production, staging, development
            $table->string('version')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'severity']);
            $table->index(['assigned_to', 'status']);
            $table->index(['reported_by']);
            $table->index(['category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bugs');
    }
};
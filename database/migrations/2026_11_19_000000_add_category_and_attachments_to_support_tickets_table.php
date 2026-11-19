<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            if (! Schema::hasColumn('support_tickets', 'category')) {
                $table->string('category')->nullable()->after('category_id');
            }

            if (! Schema::hasColumn('support_tickets', 'attachments')) {
                $table->json('attachments')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('support_tickets', 'attachments')) {
                $table->dropColumn('attachments');
            }

            if (Schema::hasColumn('support_tickets', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};

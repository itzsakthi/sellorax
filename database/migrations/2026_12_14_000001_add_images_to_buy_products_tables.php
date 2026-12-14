<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('clearance_products') && !Schema::hasColumn('clearance_products', 'images')) {
            Schema::table('clearance_products', function (Blueprint $table) {
                $table->json('images')->nullable()->after('image');
            });
        }

        if (Schema::hasTable('second_hand_products') && !Schema::hasColumn('second_hand_products', 'images')) {
            Schema::table('second_hand_products', function (Blueprint $table) {
                $table->json('images')->nullable()->after('image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('clearance_products') && Schema::hasColumn('clearance_products', 'images')) {
            Schema::table('clearance_products', function (Blueprint $table) {
                $table->dropColumn('images');
            });
        }

        if (Schema::hasTable('second_hand_products') && Schema::hasColumn('second_hand_products', 'images')) {
            Schema::table('second_hand_products', function (Blueprint $table) {
                $table->dropColumn('images');
            });
        }
    }
};

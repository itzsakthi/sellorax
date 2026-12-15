<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['users', 'service_requests', 'scrap_requests', 'orders'];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'latitude')) {
                    $table->decimal('latitude', 10, 7)->nullable();
                }
                if (!Schema::hasColumn($tableName, 'longitude')) {
                    $table->decimal('longitude', 10, 7)->nullable();
                }
                if (!Schema::hasColumn($tableName, 'map_link')) {
                    $table->text('map_link')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        $tables = ['users', 'service_requests', 'scrap_requests', 'orders'];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $cols = array_values(array_filter([
                    Schema::hasColumn($tableName, 'latitude') ? 'latitude' : null,
                    Schema::hasColumn($tableName, 'longitude') ? 'longitude' : null,
                    Schema::hasColumn($tableName, 'map_link') ? 'map_link' : null,
                ]));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};

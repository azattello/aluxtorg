<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('warehouses')->where('is_active', true)->exists()) {
            return;
        }

        $mainWarehouse = DB::table('warehouses')->where('code', 'main')->first();

        if ($mainWarehouse) {
            DB::table('warehouses')
                ->where('id', $mainWarehouse->id)
                ->update(['is_active' => true, 'updated_at' => now()]);

            return;
        }

        DB::table('warehouses')->insert([
            'code' => 'main',
            'name' => 'Main warehouse',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Warehouse records are operational data and must be retained on rollback.
    }
};

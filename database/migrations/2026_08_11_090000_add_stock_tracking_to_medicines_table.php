<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->string('unit')->nullable()->after('stock_qty');
            $table->unsignedInteger('low_stock_threshold')->default(10)->after('unit');
        });
    }

    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn(['unit', 'low_stock_threshold']);
        });
    }
};

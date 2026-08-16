<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['ill_invoices', 'medicine_invoices', 'room_invoices'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('status')->default('pending')->after('total_usd');
            });
        }
    }

    public function down(): void
    {
        foreach (['ill_invoices', 'medicine_invoices', 'room_invoices'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};

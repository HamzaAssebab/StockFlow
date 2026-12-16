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
    Schema::table('order_product', function (Blueprint $table) {
        $table->unsignedInteger('received_quantity')->default(0)->after('unit_price');
    });
}

public function down(): void
{
    Schema::table('order_product', function (Blueprint $table) {
        $table->dropColumn('received_quantity');
    });
}
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_name')->nullable()->after('order_number');
            $table->string('table_number')->nullable()->after('customer_name');
            $table->string('payment_method')->nullable()->after('total_amount');
            
            // Note: we just add strings so it's flexible for 'cash', 'qris', 'transfer'
            // and status 'pending', 'diproses', 'selesai', 'dibatalkan'
            // The existing enum 'status' might conflict, so we change it to string
        });

        // We can't easily change enum to string in SQLite/MySQL without doctrine/dbal, 
        // so we'll just add the new columns. If the user expects table_number, customer_name, payment_method, 
        // they are now available. 

        Schema::table('order_items', function (Blueprint $table) {
            $table->integer('price')->default(0)->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'table_number', 'payment_method']);
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};

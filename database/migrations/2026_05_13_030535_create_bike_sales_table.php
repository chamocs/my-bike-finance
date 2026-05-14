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
        Schema::create('bike_sales', function (Blueprint $table) {
            $table->id();
            $table->string('bike_name');
            $table->string('model')->nullable();
            $table->string('number_plate')->nullable();
            $table->decimal('purchase_price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('parts_cost', 12, 2)->nullable()->default(0);
            $table->decimal('paint_cost', 12, 2)->nullable()->default(0);
            $table->decimal('service_charge', 12, 2)->nullable()->default(0);
            $table->decimal('broker_payment', 12, 2)->nullable()->default(0);
            $table->date('finance_date')->nullable();
            $table->string('finance_company')->nullable();
            $table->decimal('finance_installment', 12, 2)->nullable()->default(0);
            $table->string('status')->default('Available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bike_sales');
    }
};

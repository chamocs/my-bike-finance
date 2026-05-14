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
        Schema::create('online_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('service_type');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('cash_paid', 12, 2)->nullable()->default(0);
            $table->decimal('transfer_amount', 12, 2)->nullable()->default(0);
            $table->decimal('pending_balance', 12, 2)->nullable()->default(0);
            $table->date('transfer_date');
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('online_transfers');
    }
};

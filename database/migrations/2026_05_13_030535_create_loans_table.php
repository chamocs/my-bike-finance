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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('person_name');
            $table->decimal('amount', 12, 2);
            $table->decimal('interest_rate', 5, 2)->nullable();
            $table->date('borrow_date');
            $table->date('return_date')->nullable();
            $table->decimal('paid_amount', 12, 2)->nullable()->default(0);
            $table->decimal('remaining_balance', 12, 2)->nullable()->default(0);
            $table->string('status')->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};

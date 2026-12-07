<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Loan Information
            $table->decimal('loan_amount', 15, 2);
            $table->integer('duration');
            $table->string('duration_type', 10);
            $table->integer('duration_months');

            // Interest Information
            $table->decimal('annual_interest_rate', 8, 4);

            // Loan Start Date
            $table->date('start_date');

            // Calculation Results
            $table->decimal('monthly_emi', 15, 2);
            $table->decimal('total_payment', 15, 2);
            $table->decimal('total_interest', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
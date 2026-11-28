<?php

declare(strict_types=1);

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
        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->decimal('min_amount', 15, 2);
            $table->decimal('max_amount', 15, 2);
            $table->unsignedInteger('min_tenor_months');
            $table->unsignedInteger('max_tenor_months');
            $table->decimal('interest_rate_monthly', 5, 2); // monthly %
            $table->enum('interest_method', ['flat', 'effective', 'annuity']);
            $table->decimal('admin_fee_percent', 5, 2)->default(0.00);
            $table->decimal('late_penalty_daily_percent', 5, 4)->default(0.0010); // ex: 0.1% per day
            $table->foreignId('coa_receivable_id')->constrained('chart_of_accounts')->onDelete('restrict');
            $table->foreignId('coa_interest_income_id')->constrained('chart_of_accounts')->onDelete('restrict');
            $table->foreignId('coa_penalty_income_id')->constrained('chart_of_accounts')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_products');
    }
};

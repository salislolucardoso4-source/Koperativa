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
        Schema::create('shu_distributions', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('fiscal_year');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('restrict');
            $table->decimal('total_net_profit', 15, 2);
            $table->decimal('member_saving_pool_percent', 5, 2);
            $table->decimal('member_loan_pool_percent', 5, 2);
            $table->decimal('reserve_fund_percent', 5, 2);
            $table->enum('status', ['draft', 'distributed'])->default('draft');
            $table->dateTime('distributed_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();

            $table->index(['fiscal_year', 'branch_id']);
        });

        Schema::create('shu_member_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shu_distribution_id')->constrained('shu_distributions')->onDelete('cascade');
            $table->foreignId('member_id')->constrained('members')->onDelete('restrict');
            $table->decimal('saving_average_balance', 15, 2)->default(0.00);
            $table->decimal('saving_shu_amount', 15, 2)->default(0.00);
            $table->decimal('loan_interest_paid', 15, 2)->default(0.00);
            $table->decimal('loan_shu_amount', 15, 2)->default(0.00);
            $table->decimal('total_shu', 15, 2)->default(0.00);
            $table->boolean('is_paid')->default(false);
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();

            $table->index(['shu_distribution_id', 'member_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shu_member_allocations');
        Schema::dropIfExists('shu_distributions');
    }
};

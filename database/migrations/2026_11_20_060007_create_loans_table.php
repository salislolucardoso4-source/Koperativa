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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignId('member_id')->constrained('members')->onDelete('restrict');
            $table->foreignId('loan_product_id')->constrained('loan_products')->onDelete('restrict');
            $table->string('loan_number')->unique();
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_rate', 5, 2); // monthly %
            $table->enum('interest_method', ['flat', 'effective', 'annuity']);
            $table->unsignedInteger('tenor_months');
            $table->decimal('admin_fee_amount', 15, 2)->default(0.00);
            $table->decimal('total_interest', 15, 2)->default(0.00);
            $table->decimal('total_payable', 15, 2)->default(0.00);
            $table->decimal('remaining_principal', 15, 2)->default(0.00);
            $table->text('purpose');
            $table->enum('status', ['submitted', 'surveyed', 'approved', 'rejected', 'disbursed', 'paid_off'])->default('submitted');
            $table->enum('collectibility', ['lancar', 'kurang_lancar', 'diragukan', 'macet'])->default('lancar');
            $table->foreignId('surveyed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('disbursed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('disbursed_at')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'status']);
            $table->index(['branch_id', 'collectibility']);
            $table->index(['member_id', 'status']);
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

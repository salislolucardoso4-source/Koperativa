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
        Schema::create('loan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignId('loan_id')->constrained('loans')->onDelete('restrict');
            $table->foreignId('loan_installment_id')->nullable()->constrained('loan_installments')->onDelete('set null');
            $table->string('payment_number')->unique();
            $table->date('payment_date');
            $table->decimal('amount_paid', 18, 2)->default(0.00);
            $table->decimal('principal_portion', 18, 2)->default(0.00);
            $table->decimal('interest_portion', 18, 2)->default(0.00);
            $table->decimal('penalty_portion', 18, 2)->default(0.00);
            $table->string('payment_method')->default('cash'); // cash, bank_transfer, savings_deduct
            $table->text('notes')->nullable();
            $table->foreignId('received_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();

            $table->index(['branch_id', 'payment_date']);
            $table->index('loan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_payments');
    }
};

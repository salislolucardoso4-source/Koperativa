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
        Schema::create('saving_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignId('member_saving_id')->constrained('member_savings')->onDelete('restrict');
            $table->string('transaction_code')->unique();
            $table->enum('type', ['deposit', 'withdrawal', 'transfer_in', 'transfer_out', 'interest']);
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->text('reference_note')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->dateTime('transaction_date');
            $table->timestamps();

            $table->index(['branch_id', 'transaction_date']);
            $table->index(['member_saving_id', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saving_transactions');
    }
};

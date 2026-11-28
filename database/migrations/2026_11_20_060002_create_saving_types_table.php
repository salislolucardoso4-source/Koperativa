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
        Schema::create('saving_types', function (Blueprint $table) {
            $table->id();
            $table->enum('code', ['POKOK', 'WAJIB', 'SUKARELA', 'BERJANGKA'])->unique();
            $table->string('name');
            $table->decimal('min_deposit', 15, 2)->default(0.00);
            $table->decimal('annual_interest_rate', 5, 2)->default(0.00);
            $table->boolean('is_withdrawable')->default(true);
            $table->foreignId('coa_account_id')->constrained('chart_of_accounts')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saving_types');
    }
};

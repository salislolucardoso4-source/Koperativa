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
        Schema::create('cooperative_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->string('asset_code')->unique();
            $table->string('name');
            $table->string('category')->default('Peralatan'); // Veíkulu, Edifísiu, Máquina, Sound System, etc.
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 18, 2)->default(0.00);
            $table->decimal('rental_rate_daily', 18, 2)->default(0.00);
            $table->decimal('rental_rate_hourly', 18, 2)->default(0.00);
            $table->string('status')->default('available'); // available, rented, maintenance, damaged, disposed
            $table->string('condition')->default('Di\'ak'); // Di'ak, Razoavel, Presiza Hadi'a
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'status']);
        });

        Schema::create('rental_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignId('asset_id')->constrained('cooperative_assets')->onDelete('restrict');
            $table->foreignId('member_id')->nullable()->constrained('members')->onDelete('set null');
            $table->string('invoice_number')->unique();
            $table->enum('renter_type', ['member', 'non_member'])->default('member');
            $table->string('renter_name');
            $table->string('renter_phone');
            $table->string('renter_identity_number')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->decimal('duration_units', 10, 2)->default(1.00);
            $table->string('rate_type')->default('daily'); // daily, hourly
            $table->decimal('rate_per_unit', 18, 2)->default(0.00);
            $table->decimal('rental_fee', 18, 2)->default(0.00);
            $table->decimal('deposit_amount', 18, 2)->default(0.00); // Guaranția / Endapan jaminan
            $table->decimal('discount_amount', 18, 2)->default(0.00);
            $table->decimal('total_amount', 18, 2)->default(0.00);
            $table->decimal('paid_amount', 18, 2)->default(0.00);
            $table->string('payment_status')->default('unpaid'); // unpaid, partially_paid, paid, refunded
            $table->string('rental_status')->default('booked'); // booked, active, completed, cancelled
            $table->string('payment_method')->default('cash'); // cash, bank_transfer
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();

            $table->index(['branch_id', 'rental_status']);
            $table->index(['asset_id', 'start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_transactions');
        Schema::dropIfExists('cooperative_assets');
    }
};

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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cif_number')->unique(); // [BRANCH_CODE]-[YYYY]-[00001]
            $table->string('full_name');
            $table->enum('id_card_type', ['BI', 'Kartaun Eleitorál', 'Pasaporte']);
            $table->string('id_card_number')->unique();
            $table->enum('gender', ['M', 'F']);
            $table->date('birth_date');
            $table->string('phone');
            $table->string('occupation');
            $table->decimal('monthly_income', 15, 2)->default(0.00);
            $table->string('municipality');
            $table->string('administrative_post');
            $table->string('suco');
            $table->string('aldeia');
            $table->text('address_detail');
            $table->string('photo_path')->nullable();
            $table->string('id_document_path')->nullable();
            $table->uuid('qr_token')->unique();
            $table->enum('status', ['pending', 'active', 'inactive', 'resigned'])->default('pending');
            $table->date('joined_at')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'status']);
            $table->index('cif_number');
            $table->index('id_card_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cdas', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('municipality', 100);
            $table->string('administrative_post', 100);
            $table->string('suco', 100);
            $table->string('aldeia', 100)->nullable();
            $table->unsignedSmallInteger('year')->default(2024);
            $table->unsignedInteger('members_female')->default(0);
            $table->unsignedInteger('members_male')->default(0);
            $table->unsignedInteger('members_youth')->default(0);
            $table->decimal('direct_fund_received', 14, 2)->default(0);
            $table->decimal('reinvest_percent', 5, 2)->default(20.00);
            $table->decimal('member_share_percent', 5, 2)->default(60.00);
            $table->decimal('pp_amount', 10, 2)->default(15.00);
            $table->decimal('po_amount', 10, 2)->default(5.00);
            $table->decimal('adn_amount', 10, 2)->default(10.00);
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cda_officers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cda_id')->constrained('cdas')->cascadeOnDelete();
            $table->string('role_title', 150);
            $table->string('full_name', 150)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('extra_note', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cda_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cda_id')->constrained('cdas')->cascadeOnDelete();
            $table->foreignId('group_id')->nullable()->constrained('groups')->nullOnDelete();
            $table->string('name', 150);
            $table->string('activity_type', 150);
            $table->string('activity_detail', 100)->nullable();
            $table->unsignedInteger('members_female')->default(0);
            $table->unsignedInteger('members_male')->default(0);
            $table->unsignedInteger('members_youth')->default(0);
            $table->unsignedInteger('members_female_alt')->nullable();
            $table->decimal('fund_received', 14, 2)->default(0);
            $table->decimal('return_amount', 14, 2)->default(0);
            $table->decimal('reinvest_target', 14, 2)->default(0);
            $table->decimal('reinvest_actual', 14, 2)->default(0);
            $table->decimal('balance_difference', 14, 2)->default(0);
            $table->string('status', 20)->default('deve');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cda_groups');
        Schema::dropIfExists('cda_officers');
        Schema::dropIfExists('cdas');
    }
};

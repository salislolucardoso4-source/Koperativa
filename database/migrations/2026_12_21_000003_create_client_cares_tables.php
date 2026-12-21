<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_cares', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('department', 100)->nullable();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('whatsapp_number', 40);
            $table->string('email', 150)->nullable();
            $table->text('default_message')->nullable();
            $table->string('operating_hours', 150)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('client_care_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_care_id')->nullable()->constrained('client_cares')->nullOnDelete();
            $table->string('full_name', 150);
            $table->string('phone', 40);
            $table->string('email', 150)->nullable();
            $table->string('subject', 200);
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_care_messages');
        Schema::dropIfExists('client_cares');
    }
};

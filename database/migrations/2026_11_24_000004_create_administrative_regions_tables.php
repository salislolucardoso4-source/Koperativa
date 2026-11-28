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
        // 1. Munisípiu (Municipalities)
        Schema::create('municipalities', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->timestamps();
        });

        // 2. Posto Administrativu (Administrative Posts)
        Schema::create('administrative_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipality_id')->constrained('municipalities')->onDelete('cascade');
            $table->string('code', 30)->nullable();
            $table->string('name', 100);
            $table->timestamps();

            $table->index('municipality_id');
        });

        // 3. Suku (Sucos)
        Schema::create('sucos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('administrative_post_id')->constrained('administrative_posts')->onDelete('cascade');
            $table->string('code', 40)->nullable();
            $table->string('name', 100);
            $table->timestamps();

            $table->index('administrative_post_id');
        });

        // 4. Aldeia
        Schema::create('aldeias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suco_id')->constrained('sucos')->onDelete('cascade');
            $table->string('code', 50)->nullable();
            $table->string('name', 100);
            $table->timestamps();

            $table->index('suco_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aldeias');
        Schema::dropIfExists('sucos');
        Schema::dropIfExists('administrative_posts');
        Schema::dropIfExists('municipalities');
    }
};

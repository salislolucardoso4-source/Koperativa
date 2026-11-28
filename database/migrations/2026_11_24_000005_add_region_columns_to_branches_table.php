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
        Schema::table('branches', function (Blueprint $table) {
            $table->string('administrative_post', 100)->nullable()->after('municipality');
            $table->string('suco', 100)->nullable()->after('administrative_post');
            $table->string('aldeia', 100)->nullable()->after('suco');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn(['administrative_post', 'suco', 'aldeia']);
        });
    }
};

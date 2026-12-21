<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cda_groups', function (Blueprint $table) {
            if (!Schema::hasColumn('cda_groups', 'return_note')) {
                $table->string('return_note', 100)->nullable()->after('return_amount');
            }
            if (!Schema::hasColumn('cda_groups', 'is_retired')) {
                $table->boolean('is_retired')->default(false)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cda_groups', function (Blueprint $table) {
            if (Schema::hasColumn('cda_groups', 'return_note')) {
                $table->dropColumn('return_note');
            }
            if (Schema::hasColumn('cda_groups', 'is_retired')) {
                $table->dropColumn('is_retired');
            }
        });
    }
};

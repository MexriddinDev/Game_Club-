<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kassa_closures', function (Blueprint $table) {
            $table->boolean('is_initial')
                ->default(false)
                ->after('closed_by_id');

            $table->index('is_initial');
        });
    }

    public function down(): void
    {
        Schema::table('kassa_closures', function (Blueprint $table) {
            $table->dropIndex(['is_initial']);
            $table->dropColumn('is_initial');
        });
    }
};

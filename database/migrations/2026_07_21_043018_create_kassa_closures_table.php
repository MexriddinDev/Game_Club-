<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Har bir yozuv — superadmin bosgan bitta "kassa yopish" hodisasining
     * suratidir (snapshot). period_start / period_end shu yopish qamrab olgan
     * vaqt oralig'ini bildiradi. Keyingi davr shu yozuvning period_end'idan
     * boshlanadi (KassaClosure::currentPeriodStart() shu bilan ishlaydi).
     */
    public function up(): void
    {
        Schema::create('kassa_closures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('closed_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('period_start');
            $table->timestamp('period_end');
            $table->unsignedInteger('computers_count')->default(0);
            $table->unsignedInteger('sessions_count')->default(0);
            $table->decimal('computer_time_total', 12, 2)->default(0);
            $table->decimal('bar_sales_total', 12, 2)->default(0);
            $table->decimal('bar_sales_profit', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('profit', 12, 2)->default(0);
            $table->timestamps();

            $table->index('period_end');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kassa_closures');
    }
};

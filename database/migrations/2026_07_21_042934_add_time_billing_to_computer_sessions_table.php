<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `total` ustuni hozirgacha FAQAT mahsulot savdosini saqlagan.
     * Kompyuter ochiq turgan vaqt narxi (hourly_rate * davomiylik) hech qachon
     * hisoblanmagan va saqlanmagan edi — shu bugning ildizi shu.
     *
     * Endi:
     *   - product_total  = faqat mahsulot savdosi summasi (eski "total" mantig'i)
     *   - computer_charge = kompyuter ochiq turgan vaqt uchun ijaraviy narx
     *   - total           = product_total + computer_charge (yakuniy summa,
     *                        eski kod bilan mos bo'lishi uchun saqlanadi)
     */
    public function up(): void
    {
        Schema::table('computer_sessions', function (Blueprint $table) {
            $table->decimal('product_total', 12, 2)->default(0)->after('closed_at');
            $table->decimal('computer_charge', 12, 2)->default(0)->after('product_total');
        });

        // Mavjud yozuvlar uchun: hozirgi 'total' aslida product_total edi.
        DB::table('computer_sessions')->update([
            'product_total' => DB::raw('total'),
        ]);
    }

    public function down(): void
    {
        Schema::table('computer_sessions', function (Blueprint $table) {
            $table->dropColumn(['product_total', 'computer_charge']);
        });
    }
};

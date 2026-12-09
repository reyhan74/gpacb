<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('kta_header_bg', 30)->default('#f97316')->after('supervisor_name');
            $table->string('kta_title_1')->default('KARTU TANDA ANGGOTA')->after('kta_header_bg');
            $table->string('kta_title_2')->default('GENERASI PECINTA ALAM SMK CANDA BHIRAWA')->after('kta_title_1');
            $table->string('kta_title_3')->default('Jl. Mayjen Mas Isman Tulungrejo - Pare - Kediri website : https://smkcbpare.sch.id')->after('kta_title_2');
            $table->string('kta_title_4')->default('PARE - KEDIRI')->after('kta_title_3');
            $table->string('kta_title_4_color', 30)->default('#990000')->after('kta_title_4');
            $table->string('kta_logo_left_path')->nullable()->after('kta_title_4_color');
            $table->string('kta_logo_right_path')->nullable()->after('kta_logo_left_path');
            $table->string('kta_watermark_path')->nullable()->after('kta_logo_right_path');
            $table->decimal('kta_watermark_opacity', 3, 2)->default(0.09)->after('kta_watermark_path');
            $table->string('kta_sign_city', 100)->default('Pare')->after('kta_watermark_opacity');
            $table->string('kta_sign_role', 100)->default('Pembina GPA SMK CB')->after('kta_sign_city');
            $table->string('kta_sign_name', 100)->default('RICKY HIDAYAT, S.Pd')->after('kta_sign_role');
            $table->string('kta_signature_path')->nullable()->after('kta_sign_name');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'kta_header_bg',
                'kta_title_1',
                'kta_title_2',
                'kta_title_3',
                'kta_title_4',
                'kta_title_4_color',
                'kta_logo_left_path',
                'kta_logo_right_path',
                'kta_watermark_path',
                'kta_watermark_opacity',
                'kta_sign_city',
                'kta_sign_role',
                'kta_sign_name',
                'kta_signature_path',
            ]);
        });
    }
};

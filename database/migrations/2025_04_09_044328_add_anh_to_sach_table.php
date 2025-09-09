<?php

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
        Schema::table('sach', function (Blueprint $table) {
            $table->string('anh')->nullable()->after('ten_sach'); // Thêm cột 'anh'
        });
    }

    public function down(): void
    {
        Schema::table('sach', function (Blueprint $table) {
            $table->dropColumn('anh');
        });
    }
};

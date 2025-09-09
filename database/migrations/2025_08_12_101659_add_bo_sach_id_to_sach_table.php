<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sach', function (Blueprint $table) {
            $table->uuid('bo_sach_id')->nullable()->after('id');

            $table->foreign('bo_sach_id')
                  ->references('id')
                  ->on('bo_sach')
                  ->onDelete('set null'); 
        });
    }

    public function down(): void
    {
        Schema::table('sach', function (Blueprint $table) {
            $table->dropForeign(['bo_sach_id']);
            $table->dropColumn('bo_sach_id');
        });
    }
};

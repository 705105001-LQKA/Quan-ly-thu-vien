<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bo_sach', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('(UUID())'));
            $table->string('ten_bo_sach'); // Tên bộ sách
            $table->string('anh')->nullable(); // Thêm ảnh
            $table->text('mo_ta')->nullable(); // Mô tả bộ sách
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bo_sach');
    }
};

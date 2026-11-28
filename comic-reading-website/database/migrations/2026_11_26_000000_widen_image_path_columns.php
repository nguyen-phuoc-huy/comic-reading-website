<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Đường dẫn ảnh (comics/ten-truyen/chap-1/ten-file.jpg) có thể dài hơn 191/255 ký tự
        Schema::table('chapter_images', function (Blueprint $table) {
            $table->string('image_path', 500)->change();
        });

        Schema::table('comics', function (Blueprint $table) {
            $table->string('cover', 500)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Không thu hẹp lại cột để tránh làm cắt mất dữ liệu đã lưu
    }
};

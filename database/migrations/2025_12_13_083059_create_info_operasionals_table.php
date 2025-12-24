<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('info_operasionals', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_info', ['jam_operasional', 'alamat', 'kontak', 'sosial_media', 'tentang_kami', 'lainnya']);
            $table->string('judul', 100);
            $table->text('konten');
            $table->string('icon')->nullable();
            $table->integer('urutan')->default(0);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('info_operasionals');
    }
};


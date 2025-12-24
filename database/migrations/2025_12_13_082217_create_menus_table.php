<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu', 100);
            $table->text('deskripsi')->nullable();
            $table->enum('kategori', ['makanan', 'minuman', 'snack', 'paket']);
            $table->decimal('harga', 10, 2);
            $table->string('foto')->nullable();
            $table->enum('status', ['tersedia', 'habis', 'tidak_aktif'])->default('tersedia');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};


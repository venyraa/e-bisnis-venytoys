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
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        
        $table->string('nama_produk', 150);
        $table->string('slug', 150)->unique(); // ✅ taruh di sini, hapus ->after()
        $table->text('deskripsi')->nullable();

        $table->integer('harga');
        $table->string('ukuran', 50)->nullable();

        $table->string('gambar');

        $table->boolean('status')->default(true);
        $table->boolean('is_featured')->default(false);

        $table->foreignId('kategori_id')
            ->constrained('kategori')
            ->cascadeOnDelete();

        $table->timestamps();
        $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {        
        Schema::dropIfExists('products');
    }
};

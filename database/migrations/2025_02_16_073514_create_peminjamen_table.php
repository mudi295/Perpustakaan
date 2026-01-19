<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeminjamenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id();

            // Relasi ke users & bukus
            $table->foreignId('user_id')
                  ->constrained()
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            $table->foreignId('buku_id')
                  ->constrained()
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Tanggal & durasi
            $table->date('tanggal_peminjaman');          // tanggal mulai pinjam
            $table->integer('durasi');                   // lama pinjam (hari)

            // Tanggal jatuh tempo (rencana kembali = tanggal_peminjaman + durasi)
            $table->date('tanggal_jatuh_tempo');

            // Tanggal pengembalian real (saat admin konfirmasi pengembalian)
            $table->date('tanggal_pengembalian')->nullable(); // null kalau belum dikembalikan
            $table->integer('hari_telat')->default(0);
            $table->integer('denda')->default(0);
            $table->boolean('denda_lunas')->default(false);

            // Status peminjaman
            $table->enum('status', [
                    'Menunggu_Konfirmasi',  // user sudah klik "kembalikan buku", nunggu admin
                    'Dipinjam',             // buku masih di user
                    'Dikembalikan',         // admin sudah konfirmasi pengembalian
                    'Ditolak',               // kalau suatu saat kamu mau fitur tolak pengajuan
                    'Menunggu_Pembayaran'
                ])->default('Dipinjam');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peminjamen');
    }
}

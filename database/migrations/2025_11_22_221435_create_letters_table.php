<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();

            // user yang membuat / mengelola surat
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // nomor arsip otomatis (misal: 02/AS/2025)
            $table->string('archive_number')->nullable()->unique();

            // jenis surat (masuk atau keluar)
            $table->enum('type', ['masuk', 'keluar']);

            /**
             * ============================
             *   FIELD UNTUK SURAT MASUK
             * ============================
             */
            $table->string('sender')->nullable();         // pengirim surat masuk
            $table->date('received_date')->nullable();    // tanggal diterima

            $table->enum('priority', ['rendah', 'sedang', 'tinggi'])
                ->default('rendah');                     // prioritas

            $table->enum('process_status', [
                'belum_diproses',
                'diproses',
                'selesai'
            ])->default('belum_diproses');               // status proses surat

            $table->boolean('is_read')->default(false);   // apakah dibaca
            $table->string('attachment')->nullable();     // file lampiran masuk


            /**
             * ============================
             *   FIELD UNTUK SURAT KELUAR
             * ============================
             */
            $table->string('letter_type')->nullable();   // tugas / undangan / rekomendasi / dst
            $table->string('subject')->nullable();        // perihal surat keluar
            $table->text('content')->nullable();          // isi surat keluar
            $table->date('letter_date')->nullable();      // tanggal surat keluar

            $table->string('destination')->nullable();    // tujuan surat keluar

            // file PDF hasil generate
            $table->string('pdf_path')->nullable();
            $table->string('file_size')->nullable();      // ukuran PDF


            /**
             * ============================
             *   STATUS UMUM SURAT
             * ============================
             */
            $table->string('status')->default('draft'); // draft / final

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};

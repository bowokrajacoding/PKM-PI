<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_activities', function (Blueprint $table) {
            $table->id();

            // FK ke surat
            $table->unsignedBigInteger('letter_id');
            $table->foreign('letter_id')
                ->references('id')
                ->on('letters')
                ->onDelete('cascade');

            // FK ke user
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            /**
             * HARUS ADA (sesuai controller)
             */
            $table->string('action');   // created / viewed / edited / deleted
            $table->string('notes')->nullable(); // keterangan aktivitas

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_activities');
    }
};

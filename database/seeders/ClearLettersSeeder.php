<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\LetterActivity;
use Illuminate\Support\Facades\Schema;

class ClearLettersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        LetterActivity::truncate(); // Hapus juga data dari letter_activities
        Letter::truncate();
        Schema::enableForeignKeyConstraints();
        echo "All letters have been deleted.\n";
    }
}

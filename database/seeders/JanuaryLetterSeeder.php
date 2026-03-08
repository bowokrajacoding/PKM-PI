<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\User;
use Faker\Factory as Faker;

class JanuaryLetterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $userId = User::first()->id ?? User::factory()->create()->id; // Ensure a user exists

        $letterTypes = ['pengantar', 'undangan', 'tugas'];
        $priorities = ['rendah', 'sedang', 'tinggi'];

        // Create a single letter for January
        Letter::create([
            'user_id' => $userId,
            'type' => 'keluar',
            'letter_type' => $faker->randomElement($letterTypes),
            'subject' => 'Surat Contoh Januari',
            'content' => $faker->paragraph(5),
            'letter_date' => '2025-01-01',
            'destination' => $faker->company,
            'priority' => $faker->randomElement($priorities),
            'status' => 'arsip',
            'file_size' => rand(100, 5000),
        ]);
    }
}

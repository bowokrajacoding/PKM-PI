<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\User;
use Faker\Factory as Faker;

class SuratKeluarSeeder extends Seeder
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

        // Seed data for the last 12 months
        for ($i = 0; $i < 12; $i++) {
            $date = now()->subMonths($i);

            for ($j = 0; $j < rand(1, 6); $j++) { // 1-6 letters per month
                $letterType = $faker->randomElement($letterTypes);
                $subject = $faker->sentence(rand(3, 7));
                $content = $faker->paragraph(rand(5, 10));
                $destination = $faker->company;
                $priority = $faker->randomElement($priorities);

                Letter::create([
                    'user_id' => $userId,
                    'type' => 'keluar',
                    'letter_type' => $letterType,
                    'subject' => $subject,
                    'content' => $content,
                    'letter_date' => $date->format('Y-m-d'),
                    'destination' => $destination,
                    'priority' => $priority,
                    'status' => 'arsip', // Assuming 'arsip' as a common status for seeded data
                    'file_size' => rand(100, 5000), // Dummy file size
                    // 'pdf_path' => 'dummy/path/to/pdf.pdf', // Optional: if you want to seed PDF paths
                    // 'attachment' => 'dummy/path/to/attachment.jpg', // Optional: if you want to seed attachments
                ]);
            }
        }
    }
}

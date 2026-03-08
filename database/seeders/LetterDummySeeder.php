<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\User;
use Carbon\Carbon;

class LetterDummySeeder extends Seeder
{
    public function run()
    {
        $userId = User::first()->id ?? User::factory()->create()->id;

        for ($i = 0; $i < 12; $i++) {
            $date = Carbon::now()->subMonths($i);

            // Jumlah surat masuk & keluar untuk bulan ini
            $inCount = rand(1, 3);
            $outCount = rand(1, 3);

            // Surat Masuk
            for ($j = 0; $j < $inCount; $j++) {
                Letter::create([
                    'type' => 'masuk',
                    'subject' => 'Surat Masuk Dummy ' . $date->format('F') . ' ' . ($j + 1),
                    'user_id' => $userId,
                    'created_at' => $date->copy()->addDays(rand(1, 28)),
                    'updated_at' => now(),
                ]);
            }

            // Surat Keluar
            for ($j = 0; $j < $outCount; $j++) {
                Letter::create([
                    'type' => 'keluar',
                    'subject' => 'Surat Keluar Dummy ' . $date->format('F') . ' ' . ($j + 1),
                    'user_id' => $userId,
                    'created_at' => $date->copy()->addDays(rand(1, 28)),
                    'updated_at' => now(),
                ]);
            }
        }

        echo "Dummy data 12 bulan berhasil ditambahkan.\n";
    }
}

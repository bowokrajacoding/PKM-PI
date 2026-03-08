<?php

use App\Models\User;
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
        $user = User::where('email', 'muherli@example.com')->first();
        if ($user) {
            $user->email = 'satriowibowo2862006@gmail.com';
            $user->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $user = User::where('email', 'satriowibowo2862006@gmail.com')->first();
        if ($user) {
            $user->email = 'muherli@example.com';
            $user->save();
        }
    }
};

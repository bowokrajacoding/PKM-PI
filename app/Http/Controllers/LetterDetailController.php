<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LetterDetailController extends Controller
{
    public function show(Letter $letter)
    {
        // Update last viewed untuk fitur Recently Viewed
        $letter->update([
            'last_viewed_at' => now(),
        ]);

        // Simpan aktivitas ketika surat dibuka
        LetterActivity::create([
            'letter_id'   => $letter->id,
            'user_id'     => Auth::id(),
            'action'      => 'open',
            'description' => 'Surat dibuka'
        ]);

        // Ambil semua riwayat aktivitas surat
        $activities = LetterActivity::where('letter_id', $letter->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Role user (admin / pimpinan)
        $role = Auth::user()->role;

        return view('arsip.detail', compact('letter', 'activities', 'role'));
    }
}

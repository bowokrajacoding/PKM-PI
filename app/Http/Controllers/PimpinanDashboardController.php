<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\OutgoingLetter;

class PimpinanDashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data untuk pimpinan
        $totalIncoming = Letter::count();
        $totalOutgoing = OutgoingLetter::count();
        $totalArchive = $totalIncoming + $totalOutgoing;

        // 10 surat terbaru gabungan
        $recent = collect()
            ->merge(Letter::latest()->take(10)->get())
            ->merge(OutgoingLetter::latest()->take(10)->get())
            ->sortByDesc('created_at')
            ->take(10);

        return view('dashboard.pimpinan', compact(
            'totalIncoming',
            'totalOutgoing',
            'totalArchive',
            'recent'
        ));
    }
}

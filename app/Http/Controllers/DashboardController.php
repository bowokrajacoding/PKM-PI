<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Statistik umum
        $totalIncoming = Letter::where('type', 'masuk')->count();
        $totalOutgoing = Letter::where('type', 'keluar')->count();
        $totalArchives = Letter::count();

        $recent = Letter::latest()->take(11)->get();

        // Statistik 12 bulan terakhir
        $start = Carbon::now()->subMonths(11)->startOfMonth();
        $end   = Carbon::now()->endOfMonth();

        // Incoming letter stats
        $incomingStats = Letter::select(
                DB::raw("DATE_FORMAT(received_date, '%Y-%m') as ym"),
                DB::raw("COUNT(*) as count")
            )
            ->where('type', 'masuk')
            ->whereBetween('received_date', [$start, $end])
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        // Outgoing letter stats
        $outgoingStats = Letter::select(
                DB::raw("DATE_FORMAT(letter_date, '%Y-%m') as ym"),
                DB::raw("COUNT(*) as count")
            )
            ->where('type', 'keluar')
            ->whereBetween('letter_date', [$start, $end])
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $monthlyStats = collect();
        for ($i = 0; $i < 12; $i++) {
            $date = Carbon::now()->subMonths(11 - $i);
            $ym = $date->format('Y-m');

            $monthlyStats->push([
                'month'  => $date->format('M'),
                'masuk'  => $incomingStats[$ym]->count ?? 0,
                'keluar' => $outgoingStats[$ym]->count ?? 0,
            ]);
        }

        // Hitung bulanan
        $thisMonthIncoming = Letter::where('type', 'masuk')
            ->whereMonth('letter_date', now()->month)
            ->whereYear('letter_date', now()->year)
            ->count();

        $thisMonthOutgoing = Letter::where('type', 'keluar')
            ->whereMonth('letter_date', now()->month)
            ->whereYear('letter_date', now()->year)
            ->count();

        // 🟦 Dashboard Admin
        if ($user->hasRole('admin')) {

            $todayIncoming = Letter::where('type', 'masuk')
                ->whereDate('received_date', today())
                ->count();

            $todayOutgoing = Letter::where('type', 'keluar')
                ->whereDate('letter_date', today())
                ->count();

            return view('dashboard.admin', compact(
                'todayIncoming',
                'todayOutgoing',
                'thisMonthIncoming',
                'thisMonthOutgoing',
                'totalIncoming',
                'totalOutgoing',
                'totalArchives',
                'recent',
                'monthlyStats'
            ));
        }

        // 🟩 Dashboard Pimpinan
        if ($user->hasRole('pimpinan')) {
            $todayIncoming = Letter::where('type', 'masuk')
                ->whereDate('received_date', today())
                ->count();

            $todayOutgoing = Letter::where('type', 'keluar')
                ->whereDate('letter_date', today())
                ->count();

            return view('dashboard.pimpinan', compact(
                'todayIncoming',
                'todayOutgoing',
                'totalIncoming',
                'totalOutgoing',
                'totalArchives',
                'recent',
                'monthlyStats',
                'thisMonthIncoming',
                'thisMonthOutgoing'
            ));
        }

        return abort(403);
    }
}

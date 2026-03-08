<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter dari URL
        $month  = $request->month;
        $year   = $request->year;
        $search = $request->search;

        /*
        |--------------------------------------------------------------------------
        | Recently Viewed
        |--------------------------------------------------------------------------
        */
        $recentlyViewed = Letter::whereNotNull('last_viewed_at')
            ->orderBy('last_viewed_at', 'desc')
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | QUERY SEMUA SURAT (masuk & keluar ada di tabel letters)
        |--------------------------------------------------------------------------
        */
        $letters = Letter::query()
            ->when($search, function ($q) use ($search) {
                $searchLower = strtolower($search);
                $q->where(function ($query) use ($search, $searchLower) {
                    // Nomor Arsip (case insensitive)
                    $query->whereRaw("LOWER(archive_number) LIKE ?", ["%$searchLower%"])
                        // Nama Pegawai (sender untuk surat masuk, destination untuk surat keluar) - case insensitive
                        ->orWhereRaw("LOWER(sender) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(destination) LIKE ?", ["%$searchLower%"])
                        // Jenis Surat (type dan letter_type) - case insensitive
                        ->orWhereRaw("LOWER(type) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(letter_type) LIKE ?", ["%$searchLower%"])
                        // Cari dengan format yang lebih readable - case insensitive
                        ->orWhereRaw("LOWER(CASE 
                            WHEN type = 'masuk' THEN 'surat masuk'
                            WHEN type = 'keluar' THEN 'surat keluar'
                            ELSE type
                        END) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(CASE 
                            WHEN letter_type = 'pengantar' THEN 'pengantar'
                            WHEN letter_type = 'undangan' THEN 'undangan'
                            WHEN letter_type = 'tugas' THEN 'tugas'
                            ELSE letter_type
                        END) LIKE ?", ["%$searchLower%"])
                        // Tanggal (format tanggal dalam berbagai format) - case insensitive
                        ->orWhereRaw("LOWER(DATE_FORMAT(letter_date, '%d/%m/%Y')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(letter_date, '%d-%m-%Y')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(letter_date, '%Y-%m-%d')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(letter_date, '%d %M %Y')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(letter_date, '%d %B %Y')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(received_date, '%d/%m/%Y')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(received_date, '%d-%m-%Y')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(received_date, '%Y-%m-%d')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(received_date, '%d %M %Y')) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(DATE_FORMAT(received_date, '%d %B %Y')) LIKE ?", ["%$searchLower%"])
                        // Status (process_status untuk surat masuk, status untuk umum) - case insensitive
                        ->orWhereRaw("LOWER(process_status) LIKE ?", ["%$searchLower%"])
                        ->orWhereRaw("LOWER(status) LIKE ?", ["%$searchLower%"])
                        // Cari status dengan format yang lebih readable (tanpa underscore) - case insensitive
                        ->orWhereRaw("LOWER(REPLACE(process_status, '_', ' ')) LIKE ?", ["%$searchLower%"]);
                });
            })
            ->when($month, function ($q) use ($month) {
                $q->where(function ($query) use ($month) {
                    $query->whereMonth('letter_date', $month)
                          ->orWhereMonth('received_date', $month);
                });
            })
            ->when($year, function ($q) use ($year) {
                $q->where(function ($query) use ($year) {
                    $query->whereYear('letter_date', $year)
                          ->orWhereYear('received_date', $year);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */
        return view('arsip.index', [
            'letters'        => $letters,
            'recentlyViewed' => $recentlyViewed,
            'month'          => $month,
            'year'           => $year,
            'search'         => $search,
        ]);
    }

    public function show($id)
    {
        $letter = Letter::findOrFail($id);
        
        // Load relationships
        $letter->load(['activities.user', 'user']);

        // Update last_viewed_at
        $letter->update(['last_viewed_at' => now()]);

        return view('arsip.detail', compact('letter'));
    }

    public function uploadScan(Request $request, Letter $letter)
    {
        $request->validate([
            'scanned_file' => 'required|file|mimes:pdf|max:2048', // Max 2MB
        ]);

        if ($request->hasFile('scanned_file')) {
            // Hapus file lama jika ada
            if ($letter->scanned_file_path) {
                Storage::disk('public')->delete($letter->scanned_file_path);
            }

            $path = $request->file('scanned_file')->store('scanned_letters', 'public');
            $letter->update(['scanned_file_path' => $path]);

            return back()->with('success', 'File scan berhasil diunggah.');
        }

        return back()->with('error', 'Gagal mengunggah file scan.');
    }

    public function deleteScan(Letter $letter)
    {
        if ($letter->scanned_file_path) {
            Storage::disk('public')->delete($letter->scanned_file_path);
            $letter->update(['scanned_file_path' => null]);
            return back()->with('success', 'File scan berhasil dihapus.');
        }
        return back()->with('error', 'Tidak ada file scan untuk dihapus.');
    }
}

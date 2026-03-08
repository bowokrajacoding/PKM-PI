<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class LetterController extends Controller
{
    /**
     * LIST SURAT MASUK
     */
    public function index(Request $request)
    {
        $query = Letter::where('type', 'masuk')->latest();

        // Handle search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('sender', 'like', "%{$search}%")
                  ->orWhere('archive_number', 'like', "%{$search}%");
            });
        }

        // Handle status filter
        if ($request->status === 'belum-dibaca') {
            $query->where('is_read', false);
        } elseif ($request->status === 'sudah-dibaca') {
            $query->where('is_read', true);
        }

        // Handle priority filter
        if ($request->priority === 'tinggi') {
            $query->where('priority', 'tinggi');
        }

        $letters = $query->paginate(20)->withQueryString();

        // Summary counts
        $total = Letter::where('type', 'masuk')->count();
        $unread = Letter::where('type', 'masuk')->where('is_read', false)->count();
        $read = Letter::where('type', 'masuk')->where('is_read', true)->count();
        $priority = Letter::where('type', 'masuk')->where('priority', 'tinggi')->count();

        return view('letters.index', compact('letters', 'total', 'unread', 'read', 'priority'));
    }

    public function create()
    {
        return view('letters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'number'         => 'nullable|string',
            'subject'        => 'required|string',
            'content'        => 'nullable|string',
            'sender'         => 'required|string',
            'received_date'  => 'required|date',
            'priority'       => 'required|in:rendah,sedang,tinggi',
            'process_status' => 'required|in:belum_diproses,diproses,selesai',
            'attachment'     => 'nullable|file|max:20480',
        ]);

        $data = $request->only([
            'subject', 'content', 'sender',
            'received_date', 'priority', 'process_status'
        ]);

        $data['type']    = 'masuk';
        $data['status']  = 'draft';
        $data['is_read'] = false;
        $data['user_id'] = Auth::id();

        // Generate nomor surat otomatis dengan retry mechanism untuk menghindari duplicate
        // Format: SM/001/XI/2025 (SM = Surat Masuk, urut/bulan romawi/tahun)
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
        $bulan = $bulanRomawi[now()->month - 1];
        $tahun = now()->year;
        
        // Gunakan database transaction dengan lock untuk mencegah race condition
        $data['archive_number'] = DB::transaction(function () use ($bulan, $tahun) {
            $maxAttempts = 10;
            $attempt = 0;
            
            while ($attempt < $maxAttempts) {
                // Ambil nomor terakhir yang sudah ada untuk bulan ini
                $lastLetter = Letter::where('type', 'masuk')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->where('archive_number', 'like', 'SM/%/' . $bulan . '/' . $tahun)
                    ->orderBy('archive_number', 'desc')
                    ->lockForUpdate()
                    ->first();
                
                if ($lastLetter) {
                    // Extract nomor dari archive_number terakhir (contoh: SM/002/XI/2025 -> 002)
                    preg_match('/SM\/(\d+)\//', $lastLetter->archive_number, $matches);
                    $lastNumber = isset($matches[1]) ? (int)$matches[1] : 0;
                    $nextNumber = $lastNumber + 1;
                } else {
                    // Jika belum ada surat bulan ini, mulai dari 001
                    $nextNumber = 1;
                }
                
                $archiveNumber = 'SM/' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '/' . $bulan . '/' . $tahun;
                
                // Cek apakah nomor ini sudah ada (untuk memastikan tidak ada duplikasi)
                $exists = Letter::where('archive_number', $archiveNumber)->exists();
                
                if (!$exists) {
                    return $archiveNumber;
                }
                
                $attempt++;
            }
            
            // Jika masih gagal setelah beberapa attempt, gunakan timestamp sebagai fallback
            return 'SM/' . str_pad(time() % 1000, 3, '0', STR_PAD_LEFT) . '/' . $bulan . '/' . $tahun;
        });

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments/masuk', 'public');
        }

        $letter = Letter::create($data);

        $letter->activities()->create([
            'user_id' => Auth::id(),
            'action'  => 'created',
            'notes'   => 'Surat masuk dibuat'
        ]);

        return redirect()->route('letters.index')
            ->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    public function show(Letter $letter)
    {
        $letter->load(['activities.user']);

        if (!$letter->is_read) {
            $letter->update(['is_read' => true]);

            $letter->activities()->create([
                'user_id' => Auth::id(),
                'action'  => 'viewed',
                'notes'   => 'Surat telah dibaca'
            ]);
        }

        return view('letters.show', compact('letter'));
    }

    public function edit(Letter $letter)
    {
        return view('letters.edit', compact('letter'));
    }

    public function update(Request $request, Letter $letter)
    {
        $request->validate([
            'subject'        => 'required|string',
            'content'        => 'nullable|string',
            'sender'         => 'required|string',
            'received_date'  => 'required|date',
            'priority'       => 'required|in:rendah,sedang,tinggi',
            'process_status' => 'required|in:belum_diproses,diproses,selesai',
            'attachment'     => 'nullable|file|max:20480',
        ]);

        // Archive number tidak boleh diubah, hanya ambil field yang diizinkan
        $data = $request->only([
            'subject', 'content', 'sender',
            'received_date', 'priority', 'process_status'
        ]);

        if ($request->hasFile('attachment')) {
            if ($letter->attachment && Storage::disk('public')->exists($letter->attachment)) {
                Storage::disk('public')->delete($letter->attachment);
            }

            $data['attachment'] = $request->file('attachment')->store('attachments/masuk', 'public');
        }

        $letter->update($data);

        $letter->activities()->create([
            'user_id' => Auth::id(),
            'action'  => 'edited',
            'notes'   => 'Surat masuk diperbarui'
        ]);

        return redirect()->route('letters.show', $letter->id)
            ->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Letter $letter)
    {
        if ($letter->attachment && Storage::disk('public')->exists($letter->attachment)) {
            Storage::disk('public')->delete($letter->attachment);
        }

        $letter->activities()->create([
            'user_id' => Auth::id(),
            'action'  => 'deleted',
            'notes'   => 'Surat masuk berhasil dihapus'
        ]);

        $letter->delete();

        return back()->with('success', 'Surat berhasil dihapus.');
    }

    public function download(Letter $letter)
    {
        if (!$letter->attachment || !Storage::disk('public')->exists($letter->attachment)) {
            return back()->with('error', 'Lampiran tidak ditemukan.');
        }

        return Storage::disk('public')->download($letter->attachment);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class OutgoingLetterController extends Controller
{
    /**
     * HALAMAN PILIH JENIS SURAT
     */
    public function create()
    {
        return view('suratkeluar.form.choose-type');
    }

    /**
     * HALAMAN FORM BERDASARKAN JENIS SURAT
     */
    public function createByType($type)
    {
        $validTypes = ['pengantar', 'undangan', 'tugas'];
        
        if (!in_array($type, $validTypes)) {
            return redirect()->route('suratkeluar.create')
                ->with('error', 'Jenis surat tidak valid');
        }

        return view("suratkeluar.form.{$type}");
    }

    /**
     * LIST SURAT KELUAR
     */
    public function index(Request $request)
    {
        $query = Letter::where('type', 'keluar')->latest();

        // Handle search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhere('archive_number', 'like', "%{$search}%");
            });
        }

        // Handle filter
        if ($request->has('filter')) {
            $query->where('letter_type', $request->filter);
        }

        $letters = $query->paginate(20)->withQueryString();

        // Summary counts
        $total = Letter::where('type', 'keluar')->count();
        $pengantar = Letter::where('type', 'keluar')->where('letter_type', 'pengantar')->count();
        $undangan = Letter::where('type', 'keluar')->where('letter_type', 'undangan')->count();
        $tugas = Letter::where('type', 'keluar')->where('letter_type', 'tugas')->count();

        return view('suratkeluar.index', compact('letters', 'total', 'pengantar', 'undangan', 'tugas'));
    }


    /**
     * STORE SURAT KELUAR
     */
    public function store(Request $request)
    {
        $letterType = $request->letter_type;

        // Validasi NIP berdasarkan jenis surat
        $validationRules = [];
        switch($letterType) {
            case 'pengantar':
                $validationRules = [
                    'sender_nip' => 'nullable|regex:/^[0-9\s-]*$/|max:20',
                    'pegawai_nip.*' => 'nullable|regex:/^[0-9\s-]*$/|max:20'
                ];
                break;
            case 'undangan':
                $validationRules = [
                    'sender_nip' => 'nullable|regex:/^[0-9\s-]*$/|max:20'
                ];
                break;
            case 'tugas':
                $validationRules = [
                    'pemberi_nip' => 'nullable|regex:/^[0-9\s-]*$/|max:20',
                    'pegawai_nip.*' => 'nullable|regex:/^[0-9\s-]*$/|max:20'
                ];
                break;
        }

        if (!empty($validationRules)) {
            $request->validate($validationRules, [
                '*.regex' => 'NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)',
                '*.max' => 'Maksimal 20 karakter'
            ]);
        }

        // Generate nomor surat otomatis dengan retry mechanism untuk menghindari duplicate
        // Format: SK/001/XI/2025
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
        $bulan = $bulanRomawi[now()->month - 1];
        $tahun = now()->year;
        
        // Gunakan database transaction dengan lock untuk mencegah race condition
        $archiveNumber = DB::transaction(function () use ($bulan, $tahun) {
            $maxAttempts = 10;
            $attempt = 0;
            
            while ($attempt < $maxAttempts) {
                // Ambil nomor terakhir yang sudah ada untuk bulan ini
                $lastLetter = Letter::where('type', 'keluar')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->where('archive_number', 'like', 'SK/%/' . $bulan . '/' . $tahun)
                    ->orderBy('archive_number', 'desc')
                    ->lockForUpdate()
                    ->first();
                
                if ($lastLetter) {
                    // Extract nomor dari archive_number terakhir (contoh: SK/002/XI/2025 -> 002)
                    preg_match('/SK\/(\d+)\//', $lastLetter->archive_number, $matches);
                    $lastNumber = isset($matches[1]) ? (int)$matches[1] : 0;
                    $nextNumber = $lastNumber + 1;
                } else {
                    // Jika belum ada surat bulan ini, mulai dari 001
                    $nextNumber = 1;
                }
                
                $archiveNumber = 'SK/' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '/' . $bulan . '/' . $tahun;
                
                // Cek apakah nomor ini sudah ada (untuk memastikan tidak ada duplikasi)
                $exists = Letter::where('archive_number', $archiveNumber)->exists();
                
                if (!$exists) {
                    return $archiveNumber;
                }
                
                $attempt++;
            }
            
            // Jika masih gagal setelah beberapa attempt, gunakan timestamp sebagai fallback
            return 'SK/' . str_pad(time() % 1000, 3, '0', STR_PAD_LEFT) . '/' . $bulan . '/' . $tahun;
        });

        // Data dasar
        $data = [
            'type'           => 'keluar',
            'letter_type'    => $letterType,
            'archive_number' => $archiveNumber,
            'user_id'        => Auth::id(),
            'status'         => 'Final',
            'subject'        => $request->subject,
            'content'        => $request->content,
            'destination'    => $request->destination,
            'letter_date'    => $request->letter_date ? Carbon::parse($request->letter_date) : null,
        ];

        // Simpan data tambahan sebagai JSON di kolom content
        $extraData = [];

        if ($letterType === 'pengantar') {
            $extraData = [
                'destination_position' => $request->destination_position,
                'sender_name'          => $request->sender_name,
                'sender_nip'           => $request->sender_nip,
                'sender_rank'          => $request->sender_rank,
                'sender_position'      => $request->sender_position,
                'pegawai'              => [],
            ];
            
            // Kumpulkan data pegawai
            $names = $request->pegawai_nama ?? [];
            $nips = $request->pegawai_nip ?? [];
            $keterangans = $request->pegawai_keterangan ?? [];
            
            foreach ($names as $i => $name) {
                if (!empty($name)) {
                    $extraData['pegawai'][] = [
                        'nama'       => $name,
                        'nip'        => $nips[$i] ?? '',
                        'keterangan' => $keterangans[$i] ?? '',
                    ];
                }
            }
        } 
        elseif ($letterType === 'undangan') {
            $extraData = [
                'lampiran'        => $request->lampiran,
                'hari_kegiatan'   => $request->hari_kegiatan,
                'tanggal_kegiatan'=> $request->tanggal_kegiatan,
                'waktu_kegiatan'  => $request->waktu_kegiatan,
                'tempat_kegiatan' => $request->tempat_kegiatan,
                'catatan'         => $request->catatan,
                'sender_name'     => $request->sender_name,
                'sender_position' => $request->sender_position,
                'sender_nip'      => $request->sender_nip,
            ];
        } 
        elseif ($letterType === 'tugas') {
            $extraData = [
                'pemberi_nama'     => $request->pemberi_nama,
                'pemberi_nip'      => $request->pemberi_nip,
                'pemberi_pangkat'  => $request->pemberi_pangkat,
                'pemberi_jabatan'  => $request->pemberi_jabatan,
                'pemberi_unit'     => $request->pemberi_unit,
                'hari_kegiatan'    => $request->hari_kegiatan,
                'tanggal_kegiatan' => $request->tanggal_kegiatan,
                'tempat_ditetapkan'=> $request->tempat_ditetapkan,
                'pegawai'          => [],
            ];
            
            // Kumpulkan data pegawai yang ditugaskan
            $names = $request->pegawai_nama ?? [];
            $nips = $request->pegawai_nip ?? [];
            $pangkats = $request->pegawai_pangkat ?? [];
            $jabatans = $request->pegawai_jabatan ?? [];
            $units = $request->pegawai_unit ?? [];
            
            foreach ($names as $i => $name) {
                if (!empty($name)) {
                    $extraData['pegawai'][] = [
                        'nama'    => $name,
                        'nip'     => $nips[$i] ?? '',
                        'pangkat' => $pangkats[$i] ?? '',
                        'jabatan' => $jabatans[$i] ?? '',
                        'unit'    => $units[$i] ?? '',
                    ];
                }
            }
        }

        // Simpan extra data sebagai JSON
        $data['content'] = json_encode($extraData);

        $letter = Letter::create($data);

        // Tambahkan activity ke riwayat
        $letter->activities()->create([
            'user_id' => Auth::id(),
            'action'  => 'created',
            'notes'   => 'Surat keluar dibuat'
        ]);

        // Generate PDF
        $this->generatePdf($letter);

        return redirect()->route('suratkeluar.index')
            ->with('success', 'Surat keluar berhasil dibuat!');
    }

    /**
     * Generate PDF berdasarkan jenis surat
     */
    private function generatePdf(Letter $letter)
    {
        $extraData = json_decode($letter->content, true) ?? [];

        // Convert logo to base64
        $logoPath = public_path('images/Logo Ogan Komering Ilir.png');
            $logoBase64 = '';
            if (file_exists($logoPath)) {
                $type = pathinfo($logoPath, PATHINFO_EXTENSION);
                $data = file_get_contents($logoPath);
                $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }

            $logoSiPermataPath = public_path('images/Logo Si Permata.png');
            $logoSiPermataBase64 = '';
            if (file_exists($logoSiPermataPath)) {
                $type = pathinfo($logoSiPermataPath, PATHINFO_EXTENSION);
                $data = file_get_contents($logoSiPermataPath);
                $logoSiPermataBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
            
            $viewName = "pdf.surat-{$letter->letter_type}";
            
            $pdf = Pdf::loadView($viewName, [
                'letter'    => $letter,
                'extraData' => $extraData,
                'logoBase64' => $logoBase64,
                'logoSiPermataBase64' => $logoSiPermataBase64,
            ]);
        
        $pdf->setPaper('A4', 'portrait');
        
        $filename = "surat-keluar/{$letter->letter_type}-{$letter->id}.pdf";
        Storage::disk('public')->put($filename, $pdf->output());
        
        $letter->update([
            'pdf_path'  => $filename,
            'file_size' => Storage::disk('public')->size($filename),
        ]);
    }


    /**
     * SHOW
     */
    public function show($id)
    {
        $letter = Letter::findOrFail($id);
        $letter->load(['activities.user']);
        $extraData = json_decode($letter->content, true) ?? [];
        
        return view('suratkeluar.show', compact('letter', 'extraData'));
    }


    /**
     * EDIT
     */
    public function edit($id)
    {
        $letter = Letter::findOrFail($id);
        $extraData = json_decode($letter->content, true) ?? [];
        
        // Return view sesuai dengan jenis surat
        $letterType = $letter->letter_type;
        $validTypes = ['pengantar', 'undangan', 'tugas'];
        
        if (in_array($letterType, $validTypes)) {
            return view("suratkeluar.form.edit-{$letterType}", compact('letter', 'extraData'));
        }
        
        // Fallback ke view edit umum jika jenis tidak valid
        return view('suratkeluar.edit', compact('letter', 'extraData'));
    }


    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        $letter = Letter::findOrFail($id);
        $letterType = $letter->letter_type;

        // Validasi NIP berdasarkan jenis surat
        $validationRules = [];
        switch($letterType) {
            case 'pengantar':
                $validationRules = [
                    'sender_nip' => 'nullable|regex:/^[0-9\s-]*$/|max:20',
                    'pegawai_nip.*' => 'nullable|regex:/^[0-9\s-]*$/|max:20'
                ];
                break;
            case 'undangan':
                $validationRules = [
                    'sender_nip' => 'nullable|regex:/^[0-9\s-]*$/|max:20'
                ];
                break;
            case 'tugas':
                $validationRules = [
                    'pemberi_nip' => 'nullable|regex:/^[0-9\s-]*$/|max:20',
                    'pegawai_nip.*' => 'nullable|regex:/^[0-9\s-]*$/|max:20'
                ];
                break;
        }

        if (!empty($validationRules)) {
            $request->validate($validationRules, [
                '*.regex' => 'NIP hanya boleh mengandung angka, spasi, atau tanda hubung (-)',
                '*.max' => 'Maksimal 20 karakter'
            ]);
        }

        // Archive number tidak boleh diubah
        $data = [
            'subject'     => $request->subject,
            'destination' => $request->destination,
            'letter_date' => $request->letter_date ? Carbon::parse($request->letter_date) : null,
        ];

        // Update extra data
        $extraData = [];

        if ($letterType === 'pengantar') {
            $extraData = [
                'destination_position' => $request->destination_position,
                'sender_name'          => $request->sender_name,
                'sender_nip'           => $request->sender_nip,
                'sender_rank'          => $request->sender_rank,
                'sender_position'      => $request->sender_position,
                'pegawai'              => [],
            ];
            
            $names = $request->pegawai_nama ?? [];
            $nips = $request->pegawai_nip ?? [];
            $keterangans = $request->pegawai_keterangan ?? [];
            
            foreach ($names as $i => $name) {
                if (!empty($name)) {
                    $extraData['pegawai'][] = [
                        'nama'       => $name,
                        'nip'        => $nips[$i] ?? '',
                        'keterangan' => $keterangans[$i] ?? '',
                    ];
                }
            }
        } 
        elseif ($letterType === 'undangan') {
            $extraData = [
                'lampiran'        => $request->lampiran,
                'hari_kegiatan'   => $request->hari_kegiatan,
                'tanggal_kegiatan'=> $request->tanggal_kegiatan,
                'waktu_kegiatan'  => $request->waktu_kegiatan,
                'tempat_kegiatan' => $request->tempat_kegiatan,
                'catatan'         => $request->catatan,
                'sender_name'     => $request->sender_name,
                'sender_position' => $request->sender_position,
                'sender_nip'      => $request->sender_nip,
            ];
        } 
        elseif ($letterType === 'tugas') {
            $extraData = [
                'pemberi_nama'     => $request->pemberi_nama,
                'pemberi_nip'      => $request->pemberi_nip,
                'pemberi_pangkat'  => $request->pemberi_pangkat,
                'pemberi_jabatan'  => $request->pemberi_jabatan,
                'pemberi_unit'     => $request->pemberi_unit,
                'hari_kegiatan'    => $request->hari_kegiatan,
                'tanggal_kegiatan' => $request->tanggal_kegiatan,
                'tempat_ditetapkan'=> $request->tempat_ditetapkan,
                'pegawai'          => [],
            ];
            
            $names = $request->pegawai_nama ?? [];
            $nips = $request->pegawai_nip ?? [];
            $pangkats = $request->pegawai_pangkat ?? [];
            $jabatans = $request->pegawai_jabatan ?? [];
            $units = $request->pegawai_unit ?? [];
            
            foreach ($names as $i => $name) {
                if (!empty($name)) {
                    $extraData['pegawai'][] = [
                        'nama'    => $name,
                        'nip'     => $nips[$i] ?? '',
                        'pangkat' => $pangkats[$i] ?? '',
                        'jabatan' => $jabatans[$i] ?? '',
                        'unit'    => $units[$i] ?? '',
                    ];
                }
            }
        }

        $data['content'] = json_encode($extraData);
        $letter->update($data);

        // Tambahkan activity ke riwayat
        $letter->activities()->create([
            'user_id' => Auth::id(),
            'action'  => 'edited',
            'notes'   => 'Surat keluar diperbarui'
        ]);

        // Re-generate PDF
        $this->generatePdf($letter);

        return redirect()->route('suratkeluar.show', $letter->id)
            ->with('success', 'Surat berhasil diperbarui.');
    }


    /**
     * DELETE
     */
    public function destroy($id)
    {
        $letter = Letter::findOrFail($id);

        if ($letter->pdf_path && Storage::disk('public')->exists($letter->pdf_path)) {
            Storage::disk('public')->delete($letter->pdf_path);
        }

        $letter->delete();

        return back()->with('success', 'Surat keluar berhasil dihapus.');
    }


    /**
     * DOWNLOAD PDF
     */
    public function download($id)
    {
        $letter = Letter::findOrFail($id);

        if (!$letter->pdf_path || !Storage::disk('public')->exists($letter->pdf_path)) {
            return back()->with('error', 'PDF tidak ditemukan');
        }

        return Storage::disk('public')->download($letter->pdf_path);
    }
}

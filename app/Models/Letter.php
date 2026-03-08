<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',

        // nomor arsip otomatis
        'archive_number',

        // jenis surat (masuk/keluar)
        'type',

        // ============================
        // SURAT MASUK
        // ============================
        'sender',
        'received_date',
        'priority',
        'process_status',
        'is_read',
        'attachment',

        // ============================
        // SURAT KELUAR
        // ============================
        'letter_type',
        'subject',
        'content',
        'letter_date',
        'destination',
        'pdf_path',
        'file_size',

        // status umum (draft/final/arsip)
        'status',

        // untuk arsip digital
        'last_viewed_at',
        'scanned_file_path',
    ];

    /**
     * EVENT OTOMATIS — Generate archive_number
     * Format contoh: SM-20251123-XXXXXX atau SK-20251123-XXXXXX
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($letter) {

            // Generate archive_number jika belum diisi
            if (empty($letter->archive_number)) {
                $prefix = $letter->type === 'masuk' ? 'SM' : 'SK';

                $letter->archive_number =
                    $prefix . '-' .
                    now()->format('Ymd') . '-' .
                    strtoupper(uniqid());
            }
        });
    }

    /**
     * Cast attributes
     */
    protected $casts = [
        'received_date' => 'date',
        'letter_date' => 'date',
        'last_viewed_at' => 'datetime',
    ];

    /**
     * Relasi dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke aktivitas surat
     */
    public function activities()
    {
        return $this->hasMany(LetterActivity::class);
    }

    /**
     * Cek apakah prioritas tinggi
     */
    public function isHighPriority()
    {
        return $this->priority === 'tinggi';
    }

    /**
     * URL lampiran
     */
    public function attachmentUrl()
    {
        return $this->attachment ? asset('storage/' . $this->attachment) : null;
    }

    /**
     * URL PDF surat keluar
     */
    public function pdfUrl()
    {
        return $this->pdf_path ? asset('storage/' . $this->pdf_path) : null;
    }

    /**
     * URL file scan
     */
    public function scannedFileUrl()
    {
        return $this->scanned_file_path ? asset('storage/' . $this->scanned_file_path) : null;
    }
}

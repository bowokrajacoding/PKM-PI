<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nip',
        'phone',
        'address',
        'education',
        'job_title',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

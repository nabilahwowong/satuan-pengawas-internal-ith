<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Hapus baris use Illuminate\Database\Eloquent\SoftDeletes; jika tidak dipakai

class FindingResponse extends Model
{
    use HasFactory; // <-- Hapus SoftDeletes di sini

    protected $table = 'finding_responses';

    protected $fillable = [
        'finding_id',
        'user_id',
        'response',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function finding()
    {
        return $this->belongsTo(AuditFinding::class, 'finding_id');
    }
}

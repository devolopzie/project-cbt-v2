<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori',
        'ruangan',
        'lokasi',
        'masalah_asli',
        'masalah_baku',
        'prioritas',
        'foto',
        'status',
        'petugas',
        'assigned_to',
        'rangkuman_ai',
        'group_id',
    ];

    /**
     * Relasi ke user (pelapor)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke assignee (assigned_to)
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Relasi ke riwayat tiket
     */
    public function histories()
    {
        return $this->hasMany(TicketHistory::class);
    }
}

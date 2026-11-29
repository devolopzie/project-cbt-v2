<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketLostFoundDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'jenis_laporan',
        'nama_barang',
        'ciri_barang',
        'lokasi_kejadian',
        'claim_status',
        'claimed_by',
        'claimed_at',
    ];

    protected function casts(): array
    {
        return [
            'claimed_at' => 'datetime',
        ];
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}

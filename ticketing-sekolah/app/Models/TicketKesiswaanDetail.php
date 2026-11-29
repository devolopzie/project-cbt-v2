<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketKesiswaanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'jenis_kasus',
        'tingkat_kerahasiaan',
        'butuh_konseling',
        'pelapor_anonim',
        'catatan_bk',
    ];

    protected function casts(): array
    {
        return [
            'butuh_konseling' => 'boolean',
            'pelapor_anonim' => 'boolean',
        ];
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}

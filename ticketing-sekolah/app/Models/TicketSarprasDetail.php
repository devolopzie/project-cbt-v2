<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketSarprasDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'location_id',
        'school_asset_id',
        'nama_aset',
        'kode_aset',
        'tingkat_kerusakan',
        'estimasi_biaya',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function schoolAsset()
    {
        return $this->belongsTo(SchoolAsset::class);
    }
}

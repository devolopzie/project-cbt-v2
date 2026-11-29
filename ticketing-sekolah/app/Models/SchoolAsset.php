<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'asset_code',
        'name',
        'category',
        'condition',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function sarprasDetails()
    {
        return $this->hasMany(TicketSarprasDetail::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'code',
        'name',
        'type',
    ];

    public function parent()
    {
        return $this->belongsTo(Location::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Location::class, 'parent_id');
    }

    public function assets()
    {
        return $this->hasMany(SchoolAsset::class);
    }

    public function sarprasDetails()
    {
        return $this->hasMany(TicketSarprasDetail::class);
    }

    /**
     * Format hierarki lengkap: Gedung -> Lantai -> Ruangan
     */
    public function getFullPathAttribute(): string
    {
        $parts = [$this->name];
        $current = $this->parent;
        $depth = 0;

        while ($current && $depth < 5) {
            array_unshift($parts, $current->name);
            $current = $current->parent;
            $depth++;
        }

        return implode(' → ', $parts);
    }
}

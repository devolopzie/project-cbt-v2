<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'action_by',
        'action',
        'notes',
    ];

    /**
     * Relasi ke tiket
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    /**
     * Relasi ke user yang melakukan aksi (action_by)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'channel',
        'direction',
        'sender_identifier',
        'sender_name',
        'message_body',
        'ai_provider',
        'detected_department',
        'ai_response_json',
        'response_time_ms',
        'delivery_status',
    ];

    protected function casts(): array
    {
        return [
            'ai_response_json' => 'array',
            'response_time_ms' => 'integer',
        ];
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}

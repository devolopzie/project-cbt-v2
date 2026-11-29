<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warga extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nomor_induk',
        'nama_lengkap',
        'posisi',
        'phone_number',
        'telegram_chat_id',
    ];
}

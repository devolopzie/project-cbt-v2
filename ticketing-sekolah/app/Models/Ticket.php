<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'category_id',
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
        'source_channel',
        'is_confidential',
        'sla_due_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_confidential' => 'boolean',
            'sla_due_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * Scope RBAC: super_admin melihat seluruh divisi, admin_divisi hanya divisinya sendiri.
     */
    public function scopeForAdmin(Builder $query, ?User $user): Builder
    {
        if (!$user || $user->isSuperAdmin()) {
            return $query;
        }

        if ($user->department_id) {
            return $query->where('department_id', $user->department_id);
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Scope Publik: menyembunyikan tiket rahasia (is_confidential = true).
     */
    public function scopePublicVisible(Builder $query): Builder
    {
        return $query->where('is_confidential', false);
    }

    public function getKodeTiketAttribute(): string
    {
        return '#TK-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function histories()
    {
        return $this->hasMany(TicketHistory::class);
    }

    public function transfers()
    {
        return $this->hasMany(TicketTransfer::class);
    }

    public function sarprasDetail()
    {
        return $this->hasOne(TicketSarprasDetail::class);
    }

    public function lostFoundDetail()
    {
        return $this->hasOne(TicketLostFoundDetail::class);
    }

    public function kesiswaanDetail()
    {
        return $this->hasOne(TicketKesiswaanDetail::class);
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function feedback()
    {
        return $this->hasOne(TicketFeedback::class);
    }

    public function messageLogs()
    {
        return $this->hasMany(MessageLog::class);
    }
}

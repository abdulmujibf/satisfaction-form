<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'summary',
        'description',
        'priority',
        'status',
        'created_date',
        'updated_date',
        'closed_date',
        'category',
        'dampak',
        'dampak_gangguan',
        'sla_level',
        'ticket_status',
        'company',
        'location',
        'time_spent',
        'email_end_user',
        'email_assignee',
        'satisfaction_id',
    ];

    protected $casts = [
        'created_date' => 'datetime',
        'updated_date' => 'datetime',
        'closed_date' => 'datetime',
        'time_spent' => 'float',
    ];

    public function endUser()
    {
        return $this->belongsTo(Employee::class, 'email_end_user', 'email');
    }

    public function assignee()
    {
        return $this->belongsTo(Employee::class, 'email_assignee', 'email');
    }

    public function satisfaction()
    {
        return $this->belongsTo(Satisfaction::class);
    }

    /**
     * Tiket yang layak disurvei: status workflow ditutup, sudah ada tanggal tutup, belum ada jawaban kepuasan.
     */
    public function scopePendingSurvey($query)
    {
        return $query->where('status', 'closed')
            ->whereNotNull('closed_date')
            ->whereNull('satisfaction_id');
    }
}

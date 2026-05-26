<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailLog extends Model
{
    public const TYPE_SURVEY = 'survey_invitation';
    public const TYPE_TEST   = 'test';

    public const STATUS_SENT   = 'sent';
    public const STATUS_FAILED = 'failed';

    public const TRIGGERED_SCHEDULER = 'scheduler';
    public const TRIGGERED_TEST      = 'test';

    protected $fillable = [
        'employee_id',
        'recipient_email',
        'recipient_name',
        'type',
        'status',
        'error',
        'pending_ticket_count',
        'triggered_by',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}

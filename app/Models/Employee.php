<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'email',
        'feedback_token',
        'department_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (Employee $employee) {
            if ($employee->feedback_token === null || $employee->feedback_token === '') {
                $employee->feedback_token = (string) Str::uuid();
            }
        });
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function ticketsAsEndUser()
    {
        return $this->hasMany(Ticket::class, 'email_end_user', 'email');
    }

    public function satisfactions()
    {
        return $this->hasMany(Satisfaction::class);
    }
}

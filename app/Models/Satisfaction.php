<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satisfaction extends Model
{
    protected $fillable = [
        'collection_satisfaction_id',
        'ticket_id',
        'request_match_rating',
        'on_time_rating',
        'satisfaction_rating',
        'feedback',
    ];

    public function collectionSatisfaction()
    {
        return $this->belongsTo(CollectionSatisfaction::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function avgRating(): float
    {
        return ($this->request_match_rating + $this->on_time_rating + $this->satisfaction_rating) / 3;
    }
}

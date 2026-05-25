<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class CollectionSatisfaction extends Model
{
    protected $fillable = [
        'name',
        'description',
        'month',
        'year',
    ];

    public function satisfactions()
    {
        return $this->hasMany(Satisfaction::class);
    }

    public static function forDate(CarbonInterface $date): self
    {
        $month = (int) $date->month;
        $year = (int) $date->year;

        return static::firstOrCreate(
            ['month' => $month, 'year' => $year],
            [
                'name' => sprintf('Survei kepuasan %04d-%02d', $year, $month),
                'description' => 'Koleksi otomatis berdasarkan periode penutupan tiket.',
            ],
        );
    }
}

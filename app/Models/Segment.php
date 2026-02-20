<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Segment extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $casts = [
        'origin_coordinates' => 'array',
        'destination_coordinates' => 'array',
    ];

    protected $dates = [
        'start_date',
        'end_date',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function narrations()
    {
        return $this->morphMany(Narration::class, 'narratable');
    }

    public function route()
    {
        return $this->morphMany(Route::class, 'routable');
    }

    public function getTitleAttribute()
    {
        $trip = $this->trip;
        return "Trip $trip->origin - $trip->destination ($trip->id) - " . ($this->type === 'return' ? 'return' : 'go');
    }
}

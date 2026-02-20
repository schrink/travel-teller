<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'origin_coordinates' => 'array',
        'destination_coordinates' => 'array',
        'safety_alerts' => 'array',
        'weather_updates' => 'array',
        'trip_metadata' => 'array',
    ];

    protected $dates = [
        'start_date',
        'end_date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($trip) {
            // Check the type of trip
            if ($trip->type == 'two-way') {
                // Create 'go' segment
                Segment::create([
                    'trip_id' => $trip->id,
                    'type' => 'go',
                    'mode' => $trip->mode_of_travel,
                    'start_date' => $trip->start_date,
                    'end_date' => $trip->start_date,
                    'origin' => $trip->origin,
                    'destination' => $trip->destination,
                ]);

                // Create 'stay' segment
                Segment::create([
                    'trip_id' => $trip->id,
                    'type' => 'stay',
                    'start_date' => $trip->start_date,
                    'end_date' => $trip->end_date,
                    'origin' => $trip->destination,
                    'destination' => 'stay',
                ]);

                // Create 'return' segment
                Segment::create([
                    'trip_id' => $trip->id,
                    'type' => 'return',
                    'mode' => $trip->mode_of_travel,
                    'start_date' => $trip->end_date,
                    'end_date' => $trip->end_date,
                    'origin' => $trip->destination,
                    'destination' => $trip->origin,
                ]);
            } else if ($trip->type == 'one-way') {
                // Create a single segment for one-way trip
                Segment::create([
                    'trip_id' => $trip->id,
                    'type' => 'go',
                    'start_date' => $trip->start_date,
                    'end_date' => $trip->end_date,
                    'origin' => $trip->origin,
                    'destination' => $trip->destination,
                    'mode' => $trip->mode_of_travel,
                ]);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function narrationStyle()
    {
        return $this->belongsTo(NarrationStyle::class);
    }

    public function segments()
    {
        return $this->hasMany(Segment::class);
    }


    public function narrations()
    {
        return $this->morphMany(Narration::class, 'narratable');
    }

    public function preferences()
    {
        return $this->morphToMany(Preference::class, 'preferable');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}

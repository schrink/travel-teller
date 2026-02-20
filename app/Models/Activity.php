<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $dates = ['start_time', 'end_time'];

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function activityType()
    {
        return $this->belongsTo(ActivityType::class);
    }

    public function segment()
    {
        return $this->belongsTo(Segment::class);
    }

    public function poi()
    {
        return $this->belongsTo(Poi::class);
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

    public function route()
    {
        return $this->morphMany(Route::class, 'routable');
    }

    public function visits()
    {
        return $this->morphMany(VisitedHistory::class, 'visitable');
    }

    public function walkingTour()
    {
        return $this->hasOne(WalkingTour::class);
    }
}

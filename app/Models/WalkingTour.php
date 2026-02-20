<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalkingTour extends Model
{
    use HasFactory;

    protected $guarded = [];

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

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id');
    }
}

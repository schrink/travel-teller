<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preference extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false;

    public function trips()
    {
        return $this->morphedByMany(Trip::class, 'preferable');
    }

    public function users()
    {
        return $this->morphedByMany(User::class, 'preferable');
    }

    public function activities()
    {
        return $this->morphedByMany(Activity::class, 'preferable');
    }

     public function walkingTours()
    {
        return $this->morphedByMany(WalkingTour::class, 'preferable');
    }
}

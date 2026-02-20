<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class POI extends Model
{
    use HasFactory;

    protected $table = 'pois';

    protected $guarded = [];

    protected $casts = [
        'location' => 'array',
    ];

    public function narrations()
    {
        return $this->morphMany(Narration::class, 'narratable');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function visits()
    {
        return $this->morphMany(VisitedHistory::class, 'visitable');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitedHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'visited_history';

    protected $casts = [
        'weather_data' => 'array',
    ];

    protected $dates = [
        'visited_at',
        'planned_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visitable()
    {
        return $this->morphTo();
    }

    public function narration()
    {
        return $this->belongsTo(Narration::class);
    }
}

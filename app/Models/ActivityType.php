<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityType extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = false;

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NarrationStyle extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = false;

    public function narrations()
    {
        return $this->hasMany(Narration::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}

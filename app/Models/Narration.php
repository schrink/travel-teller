<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Narration extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function narratable()
    {
        return $this->morphTo();
    }

    public function narrationStyle()
    {
        return $this->belongsTo(NarrationStyle::class);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Geoname extends Model
{
    use HasFactory;

     protected $primaryKey = 'geonameid';
        public $incrementing = false;
        protected $dates = ['modification_date'];
}

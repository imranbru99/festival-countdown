<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FestivalWatch extends Model
{
    protected $table = 'festival_watches';

    protected $fillable = ['festival_name', 'expected_on', 'tithi_name', 'days_left', 'ready', 'city_name', 'prep'];

    protected $casts = ['expected_on' => 'date', 'ready' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicHour extends Model
{
    public $timestamps = false;

    protected $fillable = ['day_of_week', 'open_time', 'close_time'];
}

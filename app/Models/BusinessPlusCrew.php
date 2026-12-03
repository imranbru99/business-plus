<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessPlusCrew extends Model
{
    protected $table = 'b0992_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'hired_on', 'hours_week', 'review_on'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}

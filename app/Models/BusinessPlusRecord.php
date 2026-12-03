<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessPlusRecord extends Model
{
    protected $table = 'b0992_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'channel_name', 'location_name', 'source_name'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date'];
}

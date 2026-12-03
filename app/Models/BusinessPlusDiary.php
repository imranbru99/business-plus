<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessPlusDiary extends Model
{
    protected $table = 'b0992_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}

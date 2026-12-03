<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessPlusParty extends Model
{
    protected $table = 'b0992_party';

    protected $fillable = ['account_name', 'phone_no', 'open_balance', 'since_on', 'credit_ok', 'due_on'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date', 'credit_ok' => 'boolean', 'due_on' => 'date'];
}

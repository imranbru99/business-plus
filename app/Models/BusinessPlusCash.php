<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessPlusCash extends Model
{
    protected $table = 'b0992_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'tax_amount', 'receipt_sent', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}

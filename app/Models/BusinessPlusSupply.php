<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessPlusSupply extends Model
{
    protected $table = 'b0992_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LedgerLine extends Model
{
    protected $table = 'ledger_lines';

    protected $fillable = ['side', 'account', 'amount', 'on_date'];

    protected $casts = ['amount' => 'decimal:2', 'on_date' => 'date'];
}

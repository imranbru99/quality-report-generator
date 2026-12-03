<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityReportGeneratorCash extends Model
{
    protected $table = 'b0210_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'method_name', 'chase_on', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'approved_flag' => 'boolean'];
}

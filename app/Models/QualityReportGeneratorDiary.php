<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityReportGeneratorDiary extends Model
{
    protected $table = 'b0210_diary';

    protected $fillable = ['owner_name', 'minutes_spent', 'cost_impact', 'public_flag', 'next_step', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}

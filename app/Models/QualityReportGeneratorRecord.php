<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityReportGeneratorRecord extends Model
{
    protected $table = 'b0210_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'opened_on', 'location_name', 'quantity_count'];

    protected $casts = ['opened_on' => 'date'];
}

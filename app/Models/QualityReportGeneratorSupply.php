<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityReportGeneratorSupply extends Model
{
    protected $table = 'b0210_supply';

    protected $fillable = ['item_name', 'pack_qty', 'next_delivery', 'quality_ok', 'warehouse_name', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}

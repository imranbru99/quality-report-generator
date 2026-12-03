<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityReportGeneratorParty extends Model
{
    protected $table = 'b0210_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'due_on', 'location_name', 'source_name'];

    protected $casts = ['due_on' => 'date'];
}

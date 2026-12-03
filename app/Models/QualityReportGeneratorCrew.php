<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityReportGeneratorCrew extends Model
{
    protected $table = 'b0210_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'active_crew', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}

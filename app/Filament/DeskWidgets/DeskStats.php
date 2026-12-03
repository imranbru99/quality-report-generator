<?php

namespace App\Filament\DeskWidgets;

use App\Models\QualityReportGeneratorRecord;
use App\Models\QualityReportGeneratorParty;
use App\Models\QualityReportGeneratorCash;
use App\Models\QualityReportGeneratorCrew;
use App\Models\QualityReportGeneratorSupply;
use App\Models\QualityReportGeneratorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Quality Report Generator', (string) QualityReportGeneratorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Quality Report Generator', (string) QualityReportGeneratorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitforge', (string) QualityReportGeneratorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) QualityReportGeneratorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Quality Report Generator', (string) QualityReportGeneratorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitforge', (string) QualityReportGeneratorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}

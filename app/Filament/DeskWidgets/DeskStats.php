<?php

namespace App\Filament\DeskWidgets;

use App\Models\VehicleServiceTrackerRecord;
use App\Models\VehicleServiceTrackerParty;
use App\Models\VehicleServiceTrackerCash;
use App\Models\VehicleServiceTrackerCrew;
use App\Models\VehicleServiceTrackerSupply;
use App\Models\VehicleServiceTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Vehicle Service Tracker', (string) VehicleServiceTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Vehicle Service Tracker', (string) VehicleServiceTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Fableloft', (string) VehicleServiceTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) VehicleServiceTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Vehicle Service Tracker', (string) VehicleServiceTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fableloft', (string) VehicleServiceTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}

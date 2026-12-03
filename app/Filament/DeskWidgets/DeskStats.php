<?php

namespace App\Filament\DeskWidgets;

use App\Models\PhotographyBookingRecord;
use App\Models\PhotographyBookingParty;
use App\Models\PhotographyBookingCash;
use App\Models\PhotographyBookingCrew;
use App\Models\PhotographyBookingSupply;
use App\Models\PhotographyBookingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Photography Booking', (string) PhotographyBookingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Photography Booking', (string) PhotographyBookingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarrydock', (string) PhotographyBookingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) PhotographyBookingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Photography Booking', (string) PhotographyBookingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarrydock', (string) PhotographyBookingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}

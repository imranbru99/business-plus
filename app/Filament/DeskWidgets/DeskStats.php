<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessPlusRecord;
use App\Models\BusinessPlusParty;
use App\Models\BusinessPlusCash;
use App\Models\BusinessPlusCrew;
use App\Models\BusinessPlusSupply;
use App\Models\BusinessPlusDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Plus', (string) BusinessPlusRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Plus', (string) BusinessPlusParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Pebblewest', (string) BusinessPlusCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) BusinessPlusCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Plus', (string) BusinessPlusSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pebblewest', (string) BusinessPlusDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}

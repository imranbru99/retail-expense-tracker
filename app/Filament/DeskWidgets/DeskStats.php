<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailExpenseTrackerRecord;
use App\Models\RetailExpenseTrackerParty;
use App\Models\RetailExpenseTrackerCash;
use App\Models\RetailExpenseTrackerCrew;
use App\Models\RetailExpenseTrackerSupply;
use App\Models\RetailExpenseTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Expense Tracker', (string) RetailExpenseTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Expense Tracker', (string) RetailExpenseTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Stonelane', (string) RetailExpenseTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) RetailExpenseTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Expense Tracker', (string) RetailExpenseTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stonelane', (string) RetailExpenseTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}

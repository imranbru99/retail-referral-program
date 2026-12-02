<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailReferralProgramRecord;
use App\Models\RetailReferralProgramParty;
use App\Models\RetailReferralProgramCash;
use App\Models\RetailReferralProgramCrew;
use App\Models\RetailReferralProgramSupply;
use App\Models\RetailReferralProgramDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Referral Program', (string) RetailReferralProgramRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Referral Program', (string) RetailReferralProgramParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live party rows')->color('primary'),            Stat::make('Money · Oakworks', (string) RetailReferralProgramCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dubai', (string) RetailReferralProgramCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Referral Program', (string) RetailReferralProgramSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Oakworks', (string) RetailReferralProgramDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live diary rows')->color('primary'),
        ];
    }
}

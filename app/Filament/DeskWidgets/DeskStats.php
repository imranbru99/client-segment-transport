<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientSegmentTransportRecord;
use App\Models\ClientSegmentTransportParty;
use App\Models\ClientSegmentTransportCash;
use App\Models\ClientSegmentTransportCrew;
use App\Models\ClientSegmentTransportSupply;
use App\Models\ClientSegmentTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Segment Transport', (string) ClientSegmentTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Segment Transport', (string) ClientSegmentTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardline', (string) ClientSegmentTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) ClientSegmentTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Segment Transport', (string) ClientSegmentTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardline', (string) ClientSegmentTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}

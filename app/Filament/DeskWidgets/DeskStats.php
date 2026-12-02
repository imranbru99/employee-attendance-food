<?php

namespace App\Filament\DeskWidgets;

use App\Models\EmployeeAttendanceFoodRecord;
use App\Models\EmployeeAttendanceFoodParty;
use App\Models\EmployeeAttendanceFoodCash;
use App\Models\EmployeeAttendanceFoodCrew;
use App\Models\EmployeeAttendanceFoodSupply;
use App\Models\EmployeeAttendanceFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Employee Attendance Food', (string) EmployeeAttendanceFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Employee Attendance Food', (string) EmployeeAttendanceFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumendesk', (string) EmployeeAttendanceFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) EmployeeAttendanceFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Employee Attendance Food', (string) EmployeeAttendanceFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumendesk', (string) EmployeeAttendanceFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}

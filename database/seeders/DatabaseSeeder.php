<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EmployeeAttendanceFoodRecord;
use App\Models\EmployeeAttendanceFoodParty;
use App\Models\EmployeeAttendanceFoodCash;
use App\Models\EmployeeAttendanceFoodCrew;
use App\Models\EmployeeAttendanceFoodSupply;
use App\Models\EmployeeAttendanceFoodDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Lumendesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000104',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@employee-attendance-food.test'],
            [
                'name' => 'Mateo Santos Lumendesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000001041',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@employee-attendance-food.test'],
            [
                'name' => 'Sofia Oliveira Lumendesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000001042',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumendesk',
            'legal_name' => 'Lumendesk Employee Attendance Food',
            'tagline' => 'Employee Attendance Food in Santiago',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '204 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000104',
            'company_email' => 'hello@employee-attendance-food.test',
            'whatsapp' => '5600000104',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'LUME-0104',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EmployeeAttendanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Employee Attendance Food record 1 · Mateo Santos Lumendesk · Lumendesk'],
            [
                'ticket_no' => 'Employee Attendance Food record 1 · Mateo Santos Lumendesk · Lumendesk',
                'table_code' => 'Santiago Table 1',
                'cover_count' => 16,
                'priority_band' => 'low',
                'channel_name' => 'Mateo Santos Lumendesk',
                'renewal_on' => '2026-12-24'
            ]
        );
        EmployeeAttendanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Employee Attendance Food record 2 · Sofia Oliveira Lumendesk · Lumendesk'],
            [
                'ticket_no' => 'Employee Attendance Food record 2 · Sofia Oliveira Lumendesk · Lumendesk',
                'table_code' => 'Santiago Table 2',
                'cover_count' => 21,
                'priority_band' => 'normal',
                'channel_name' => 'Sofia Oliveira Lumendesk',
                'renewal_on' => '2026-12-25'
            ]
        );
        EmployeeAttendanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Employee Attendance Food record 3 · Camila Santos Lumendesk · Lumendesk'],
            [
                'ticket_no' => 'Employee Attendance Food record 3 · Camila Santos Lumendesk · Lumendesk',
                'table_code' => 'Santiago Table 3',
                'cover_count' => 26,
                'priority_band' => 'high',
                'channel_name' => 'Camila Santos Lumendesk',
                'renewal_on' => '2026-12-26'
            ]
        );
        EmployeeAttendanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Employee Attendance Food record 4 · Andre Oliveira Lumendesk · Lumendesk'],
            [
                'ticket_no' => 'Employee Attendance Food record 4 · Andre Oliveira Lumendesk · Lumendesk',
                'table_code' => 'Santiago Table 4',
                'cover_count' => 31,
                'priority_band' => 'urgent',
                'channel_name' => 'Andre Oliveira Lumendesk',
                'renewal_on' => '2026-12-27'
            ]
        );
        EmployeeAttendanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Employee Attendance Food party 1 · Lucia Santos Lumendesk · Lumendesk'],
            [
                'guest_name' => 'Employee Attendance Food party 1 · Lucia Santos Lumendesk · Lumendesk',
                'favourite_dish' => 'Santiago Favourite dish 1',
                'cover_count' => 16,
                'guest_note' => 'Employee Attendance Food party 1 · Lucia Santos Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2027.00 CLP. It belongs on the Accounts · Employee Attendance Food book and is not reused by another application.',
                'city_name' => 'Lucia Santos Lumendesk',
                'credit_ok' => true
            ]
        );
        EmployeeAttendanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Employee Attendance Food party 2 · Diego Oliveira Lumendesk · Lumendesk'],
            [
                'guest_name' => 'Employee Attendance Food party 2 · Diego Oliveira Lumendesk · Lumendesk',
                'favourite_dish' => 'Santiago Favourite dish 2',
                'cover_count' => 21,
                'guest_note' => 'Employee Attendance Food party 2 · Diego Oliveira Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2051.00 CLP. It belongs on the Accounts · Employee Attendance Food book and is not reused by another application.',
                'city_name' => 'Diego Oliveira Lumendesk',
                'credit_ok' => false
            ]
        );
        EmployeeAttendanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Employee Attendance Food party 3 · Valentina Santos Lumendesk · Lumendesk'],
            [
                'guest_name' => 'Employee Attendance Food party 3 · Valentina Santos Lumendesk · Lumendesk',
                'favourite_dish' => 'Santiago Favourite dish 3',
                'cover_count' => 26,
                'guest_note' => 'Employee Attendance Food party 3 · Valentina Santos Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2075.00 CLP. It belongs on the Accounts · Employee Attendance Food book and is not reused by another application.',
                'city_name' => 'Valentina Santos Lumendesk',
                'credit_ok' => true
            ]
        );
        EmployeeAttendanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Employee Attendance Food party 4 · Noah Oliveira Lumendesk · Lumendesk'],
            [
                'guest_name' => 'Employee Attendance Food party 4 · Noah Oliveira Lumendesk · Lumendesk',
                'favourite_dish' => 'Santiago Favourite dish 4',
                'cover_count' => 31,
                'guest_note' => 'Employee Attendance Food party 4 · Noah Oliveira Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2099.00 CLP. It belongs on the Accounts · Employee Attendance Food book and is not reused by another application.',
                'city_name' => 'Noah Oliveira Lumendesk',
                'credit_ok' => false
            ]
        );
        EmployeeAttendanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Employee Attendance Food cash 1 · Isabella Santos Lumendesk · Lumendesk'],
            [
                'money_title' => 'Employee Attendance Food cash 1 · Isabella Santos Lumendesk · Lumendesk',
                'due_on' => '2026-12-24',
                'paid_amount' => 2038.00,
                'method_name' => 'cash',
                'reference_code' => 'Santiago Reference 1',
                'money_note' => 'Employee Attendance Food cash 1 · Isabella Santos Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2038.00 CLP. It belongs on the Money · Lumendesk book and is not reused by another application.'
            ]
        );
        EmployeeAttendanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Employee Attendance Food cash 2 · Leo Oliveira Lumendesk · Lumendesk'],
            [
                'money_title' => 'Employee Attendance Food cash 2 · Leo Oliveira Lumendesk · Lumendesk',
                'due_on' => '2026-12-25',
                'paid_amount' => 2062.00,
                'method_name' => 'card',
                'reference_code' => 'Santiago Reference 2',
                'money_note' => 'Employee Attendance Food cash 2 · Leo Oliveira Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2062.00 CLP. It belongs on the Money · Lumendesk book and is not reused by another application.'
            ]
        );
        EmployeeAttendanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Employee Attendance Food cash 3 · Maya Santos Lumendesk · Lumendesk'],
            [
                'money_title' => 'Employee Attendance Food cash 3 · Maya Santos Lumendesk · Lumendesk',
                'due_on' => '2026-12-26',
                'paid_amount' => 2086.00,
                'method_name' => 'transfer',
                'reference_code' => 'Santiago Reference 3',
                'money_note' => 'Employee Attendance Food cash 3 · Maya Santos Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2086.00 CLP. It belongs on the Money · Lumendesk book and is not reused by another application.'
            ]
        );
        EmployeeAttendanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Employee Attendance Food cash 4 · Owen Oliveira Lumendesk · Lumendesk'],
            [
                'money_title' => 'Employee Attendance Food cash 4 · Owen Oliveira Lumendesk · Lumendesk',
                'due_on' => '2026-12-27',
                'paid_amount' => 2110.00,
                'method_name' => 'credit',
                'reference_code' => 'Santiago Reference 4',
                'money_note' => 'Employee Attendance Food cash 4 · Owen Oliveira Lumendesk · Lumendesk is a restaurant row for Lumendesk in Santiago, Chile. The amount on this row is 2110.00 CLP. It belongs on the Money · Lumendesk book and is not reused by another application.'
            ]
        );
        EmployeeAttendanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Attendance Food crew 1 · Mateo Santos Lumendesk · Lumendesk'],
            [
                'crew_name' => 'Employee Attendance Food crew 1 · Mateo Santos Lumendesk · Lumendesk',
                'hourly_rate' => 2049.00,
                'station_name' => 'Mateo Santos Lumendesk',
                'skill_name' => 'Mateo Santos Lumendesk',
                'review_on' => '2026-12-24',
                'emergency_name' => 'Mateo Santos Lumendesk'
            ]
        );
        EmployeeAttendanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Attendance Food crew 2 · Sofia Oliveira Lumendesk · Lumendesk'],
            [
                'crew_name' => 'Employee Attendance Food crew 2 · Sofia Oliveira Lumendesk · Lumendesk',
                'hourly_rate' => 2073.00,
                'station_name' => 'Sofia Oliveira Lumendesk',
                'skill_name' => 'Sofia Oliveira Lumendesk',
                'review_on' => '2026-12-25',
                'emergency_name' => 'Sofia Oliveira Lumendesk'
            ]
        );
        EmployeeAttendanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Attendance Food crew 3 · Camila Santos Lumendesk · Lumendesk'],
            [
                'crew_name' => 'Employee Attendance Food crew 3 · Camila Santos Lumendesk · Lumendesk',
                'hourly_rate' => 2097.00,
                'station_name' => 'Camila Santos Lumendesk',
                'skill_name' => 'Camila Santos Lumendesk',
                'review_on' => '2026-12-26',
                'emergency_name' => 'Camila Santos Lumendesk'
            ]
        );
        EmployeeAttendanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Attendance Food crew 4 · Andre Oliveira Lumendesk · Lumendesk'],
            [
                'crew_name' => 'Employee Attendance Food crew 4 · Andre Oliveira Lumendesk · Lumendesk',
                'hourly_rate' => 2121.00,
                'station_name' => 'Andre Oliveira Lumendesk',
                'skill_name' => 'Andre Oliveira Lumendesk',
                'review_on' => '2026-12-27',
                'emergency_name' => 'Andre Oliveira Lumendesk'
            ]
        );
        EmployeeAttendanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Attendance Food supply 1 · Lucia Santos Lumendesk · Lumendesk'],
            [
                'supplier_name' => 'Employee Attendance Food supply 1 · Lucia Santos Lumendesk · Lumendesk',
                'last_cost' => 2060.00,
                'lead_days' => 16,
                'contact_name' => 'Lucia Santos Lumendesk',
                'min_order' => 16,
                'contract_until' => '2026-12-24'
            ]
        );
        EmployeeAttendanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Attendance Food supply 2 · Diego Oliveira Lumendesk · Lumendesk'],
            [
                'supplier_name' => 'Employee Attendance Food supply 2 · Diego Oliveira Lumendesk · Lumendesk',
                'last_cost' => 2084.00,
                'lead_days' => 21,
                'contact_name' => 'Diego Oliveira Lumendesk',
                'min_order' => 21,
                'contract_until' => '2026-12-25'
            ]
        );
        EmployeeAttendanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Attendance Food supply 3 · Valentina Santos Lumendesk · Lumendesk'],
            [
                'supplier_name' => 'Employee Attendance Food supply 3 · Valentina Santos Lumendesk · Lumendesk',
                'last_cost' => 2108.00,
                'lead_days' => 26,
                'contact_name' => 'Valentina Santos Lumendesk',
                'min_order' => 26,
                'contract_until' => '2026-12-26'
            ]
        );
        EmployeeAttendanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Attendance Food supply 4 · Noah Oliveira Lumendesk · Lumendesk'],
            [
                'supplier_name' => 'Employee Attendance Food supply 4 · Noah Oliveira Lumendesk · Lumendesk',
                'last_cost' => 2132.00,
                'lead_days' => 31,
                'contact_name' => 'Noah Oliveira Lumendesk',
                'min_order' => 31,
                'contract_until' => '2026-12-27'
            ]
        );
        EmployeeAttendanceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Attendance Food diary 1 · Isabella Santos Lumendesk · Lumendesk'],
            [
                'entry_title' => 'Employee Attendance Food diary 1 · Isabella Santos Lumendesk · Lumendesk',
                'location_name' => 'Isabella Santos Lumendesk',
                'closed_flag' => true,
                'minutes_spent' => 16,
                'cost_impact' => 2071.00,
                'next_step' => 'Santiago Next step 1'
            ]
        );
        EmployeeAttendanceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Attendance Food diary 2 · Leo Oliveira Lumendesk · Lumendesk'],
            [
                'entry_title' => 'Employee Attendance Food diary 2 · Leo Oliveira Lumendesk · Lumendesk',
                'location_name' => 'Leo Oliveira Lumendesk',
                'closed_flag' => false,
                'minutes_spent' => 21,
                'cost_impact' => 2095.00,
                'next_step' => 'Santiago Next step 2'
            ]
        );
        EmployeeAttendanceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Attendance Food diary 3 · Maya Santos Lumendesk · Lumendesk'],
            [
                'entry_title' => 'Employee Attendance Food diary 3 · Maya Santos Lumendesk · Lumendesk',
                'location_name' => 'Maya Santos Lumendesk',
                'closed_flag' => true,
                'minutes_spent' => 26,
                'cost_impact' => 2119.00,
                'next_step' => 'Santiago Next step 3'
            ]
        );
        EmployeeAttendanceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Attendance Food diary 4 · Owen Oliveira Lumendesk · Lumendesk'],
            [
                'entry_title' => 'Employee Attendance Food diary 4 · Owen Oliveira Lumendesk · Lumendesk',
                'location_name' => 'Owen Oliveira Lumendesk',
                'closed_flag' => false,
                'minutes_spent' => 31,
                'cost_impact' => 2143.00,
                'next_step' => 'Santiago Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'employee-attendance-food-open'],
            [
                'title' => 'How Lumendesk opens Employee Attendance Food',
                'excerpt' => 'For restaurant in Santiago, Lumendesk uses Employee Attendance Food instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Lumendesk in Santiago runs Employee Attendance Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'employee-attendance-food-monday'],
            [
                'title' => 'Employee Attendance Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Employee Attendance Food, then Money · Lumendesk, then Diary · Lumendesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

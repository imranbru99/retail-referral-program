<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailReferralProgramRecord;
use App\Models\RetailReferralProgramParty;
use App\Models\RetailReferralProgramCash;
use App\Models\RetailReferralProgramCrew;
use App\Models\RetailReferralProgramSupply;
use App\Models\RetailReferralProgramDiary;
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
                'name' => 'Oakworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97100000071',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-referral-program.test'],
            [
                'name' => 'Omar Haddad Oakworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+971000000711',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-referral-program.test'],
            [
                'name' => 'Layla Qureshi Oakworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+971000000712',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakworks',
            'legal_name' => 'Oakworks Retail Referral Program',
            'tagline' => 'Retail Referral Program in Dubai',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'currency' => 'AED',
            'address' => '171 Sheikh Zayed Road, Dubai, United Arab Emirates',
            'timezone' => 'Asia/Dubai',
            'locale' => 'en_AE',
            'company_phone' => '+97100000071',
            'company_email' => 'hello@retail-referral-program.test',
            'whatsapp' => '97100000071',
            'service_area' => 'Dubai, United Arab Emirates',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'OAKW-0071',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailReferralProgramRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Referral Program record 1 · Omar Haddad · Oakworks'],
            [
                'counter_name' => 'Retail Referral Program record 1 · Omar Haddad · Oakworks',
                'sku_code' => 'Dubai SKU 1',
                'aisle_code' => 'Dubai Aisle 1',
                'reference_code' => 'Dubai Reference 1',
                'opened_on' => '2026-12-18',
                'external_ref' => 'Dubai External reference 1'
            ]
        );
        RetailReferralProgramRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Referral Program record 2 · Layla Qureshi · Oakworks'],
            [
                'counter_name' => 'Retail Referral Program record 2 · Layla Qureshi · Oakworks',
                'sku_code' => 'Dubai SKU 2',
                'aisle_code' => 'Dubai Aisle 2',
                'reference_code' => 'Dubai Reference 2',
                'opened_on' => '2026-12-19',
                'external_ref' => 'Dubai External reference 2'
            ]
        );
        RetailReferralProgramRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Referral Program record 3 · Hassan Haddad · Oakworks'],
            [
                'counter_name' => 'Retail Referral Program record 3 · Hassan Haddad · Oakworks',
                'sku_code' => 'Dubai SKU 3',
                'aisle_code' => 'Dubai Aisle 3',
                'reference_code' => 'Dubai Reference 3',
                'opened_on' => '2026-12-20',
                'external_ref' => 'Dubai External reference 3'
            ]
        );
        RetailReferralProgramRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Referral Program record 4 · Yara Qureshi · Oakworks'],
            [
                'counter_name' => 'Retail Referral Program record 4 · Yara Qureshi · Oakworks',
                'sku_code' => 'Dubai SKU 4',
                'aisle_code' => 'Dubai Aisle 4',
                'reference_code' => 'Dubai Reference 4',
                'opened_on' => '2026-12-21',
                'external_ref' => 'Dubai External reference 4'
            ]
        );
        RetailReferralProgramParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Referral Program party 1 · Karim Haddad · Oakworks'],
            [
                'shopper_name' => 'Retail Referral Program party 1 · Karim Haddad · Oakworks',
                'loyalty_code' => 'Dubai Loyalty code 1',
                'visit_count' => 73,
                'last_visit_on' => '2026-12-18',
                'quantity_count' => 73,
                'window_end' => '2026-12-18 08:15:00'
            ]
        );
        RetailReferralProgramParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Referral Program party 2 · Hiba Qureshi · Oakworks'],
            [
                'shopper_name' => 'Retail Referral Program party 2 · Hiba Qureshi · Oakworks',
                'loyalty_code' => 'Dubai Loyalty code 2',
                'visit_count' => 78,
                'last_visit_on' => '2026-12-19',
                'quantity_count' => 78,
                'window_end' => '2026-12-19 09:15:00'
            ]
        );
        RetailReferralProgramParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Referral Program party 3 · Samir Haddad · Oakworks'],
            [
                'shopper_name' => 'Retail Referral Program party 3 · Samir Haddad · Oakworks',
                'loyalty_code' => 'Dubai Loyalty code 3',
                'visit_count' => 83,
                'last_visit_on' => '2026-12-20',
                'quantity_count' => 83,
                'window_end' => '2026-12-20 10:15:00'
            ]
        );
        RetailReferralProgramParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Referral Program party 4 · Dina Qureshi · Oakworks'],
            [
                'shopper_name' => 'Retail Referral Program party 4 · Dina Qureshi · Oakworks',
                'loyalty_code' => 'Dubai Loyalty code 4',
                'visit_count' => 88,
                'last_visit_on' => '2026-12-21',
                'quantity_count' => 88,
                'window_end' => '2026-12-21 11:15:00'
            ]
        );
        RetailReferralProgramCash::query()->updateOrCreate(
            ['money_title' => 'Retail Referral Program cash 1 · Rashid Haddad · Oakworks'],
            [
                'money_title' => 'Retail Referral Program cash 1 · Rashid Haddad · Oakworks',
                'issued_on' => '2026-12-18',
                'tax_amount' => 1411.00,
                'money_state' => 'draft',
                'reference_code' => 'Dubai Reference 1',
                'currency_code' => 'Dubai Currency 1'
            ]
        );
        RetailReferralProgramCash::query()->updateOrCreate(
            ['money_title' => 'Retail Referral Program cash 2 · Salma Qureshi · Oakworks'],
            [
                'money_title' => 'Retail Referral Program cash 2 · Salma Qureshi · Oakworks',
                'issued_on' => '2026-12-19',
                'tax_amount' => 1435.00,
                'money_state' => 'sent',
                'reference_code' => 'Dubai Reference 2',
                'currency_code' => 'Dubai Currency 2'
            ]
        );
        RetailReferralProgramCash::query()->updateOrCreate(
            ['money_title' => 'Retail Referral Program cash 3 · Farid Haddad · Oakworks'],
            [
                'money_title' => 'Retail Referral Program cash 3 · Farid Haddad · Oakworks',
                'issued_on' => '2026-12-20',
                'tax_amount' => 1459.00,
                'money_state' => 'partial',
                'reference_code' => 'Dubai Reference 3',
                'currency_code' => 'Dubai Currency 3'
            ]
        );
        RetailReferralProgramCash::query()->updateOrCreate(
            ['money_title' => 'Retail Referral Program cash 4 · Amira Qureshi · Oakworks'],
            [
                'money_title' => 'Retail Referral Program cash 4 · Amira Qureshi · Oakworks',
                'issued_on' => '2026-12-21',
                'tax_amount' => 1483.00,
                'money_state' => 'paid',
                'reference_code' => 'Dubai Reference 4',
                'currency_code' => 'Dubai Currency 4'
            ]
        );
        RetailReferralProgramCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Referral Program crew 1 · Omar Haddad Oakworks · Oakworks'],
            [
                'crew_name' => 'Retail Referral Program crew 1 · Omar Haddad Oakworks · Oakworks',
                'shift_name' => 'open',
                'hours_week' => 73,
                'overtime_ok' => true,
                'crew_note' => 'Retail Referral Program crew 1 · Omar Haddad Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1422.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'emergency_name' => 'Omar Haddad Oakworks'
            ]
        );
        RetailReferralProgramCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Referral Program crew 2 · Layla Qureshi Oakworks · Oakworks'],
            [
                'crew_name' => 'Retail Referral Program crew 2 · Layla Qureshi Oakworks · Oakworks',
                'shift_name' => 'mid',
                'hours_week' => 78,
                'overtime_ok' => false,
                'crew_note' => 'Retail Referral Program crew 2 · Layla Qureshi Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1446.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'emergency_name' => 'Layla Qureshi Oakworks'
            ]
        );
        RetailReferralProgramCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Referral Program crew 3 · Hassan Haddad Oakworks · Oakworks'],
            [
                'crew_name' => 'Retail Referral Program crew 3 · Hassan Haddad Oakworks · Oakworks',
                'shift_name' => 'close',
                'hours_week' => 83,
                'overtime_ok' => true,
                'crew_note' => 'Retail Referral Program crew 3 · Hassan Haddad Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1470.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'emergency_name' => 'Hassan Haddad Oakworks'
            ]
        );
        RetailReferralProgramCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Referral Program crew 4 · Yara Qureshi Oakworks · Oakworks'],
            [
                'crew_name' => 'Retail Referral Program crew 4 · Yara Qureshi Oakworks · Oakworks',
                'shift_name' => 'night',
                'hours_week' => 88,
                'overtime_ok' => false,
                'crew_note' => 'Retail Referral Program crew 4 · Yara Qureshi Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1494.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'emergency_name' => 'Yara Qureshi Oakworks'
            ]
        );
        RetailReferralProgramSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Referral Program supply 1 · Karim Haddad Oakworks · Oakworks'],
            [
                'supplier_name' => 'Retail Referral Program supply 1 · Karim Haddad Oakworks · Oakworks',
                'sku_code' => 'Dubai Supplier SKU 1',
                'quality_ok' => true,
                'supply_note' => 'Retail Referral Program supply 1 · Karim Haddad Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1433.00 AED. It belongs on the Suppliers · Retail Referral Program book and is not reused by another application.',
                'tax_number' => 'Dubai Tax number 1',
                'currency_code' => 'Dubai Currency 1'
            ]
        );
        RetailReferralProgramSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Referral Program supply 2 · Hiba Qureshi Oakworks · Oakworks'],
            [
                'supplier_name' => 'Retail Referral Program supply 2 · Hiba Qureshi Oakworks · Oakworks',
                'sku_code' => 'Dubai Supplier SKU 2',
                'quality_ok' => false,
                'supply_note' => 'Retail Referral Program supply 2 · Hiba Qureshi Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1457.00 AED. It belongs on the Suppliers · Retail Referral Program book and is not reused by another application.',
                'tax_number' => 'Dubai Tax number 2',
                'currency_code' => 'Dubai Currency 2'
            ]
        );
        RetailReferralProgramSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Referral Program supply 3 · Samir Haddad Oakworks · Oakworks'],
            [
                'supplier_name' => 'Retail Referral Program supply 3 · Samir Haddad Oakworks · Oakworks',
                'sku_code' => 'Dubai Supplier SKU 3',
                'quality_ok' => true,
                'supply_note' => 'Retail Referral Program supply 3 · Samir Haddad Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1481.00 AED. It belongs on the Suppliers · Retail Referral Program book and is not reused by another application.',
                'tax_number' => 'Dubai Tax number 3',
                'currency_code' => 'Dubai Currency 3'
            ]
        );
        RetailReferralProgramSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Referral Program supply 4 · Dina Qureshi Oakworks · Oakworks'],
            [
                'supplier_name' => 'Retail Referral Program supply 4 · Dina Qureshi Oakworks · Oakworks',
                'sku_code' => 'Dubai Supplier SKU 4',
                'quality_ok' => false,
                'supply_note' => 'Retail Referral Program supply 4 · Dina Qureshi Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1505.00 AED. It belongs on the Suppliers · Retail Referral Program book and is not reused by another application.',
                'tax_number' => 'Dubai Tax number 4',
                'currency_code' => 'Dubai Currency 4'
            ]
        );
        RetailReferralProgramDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Referral Program diary 1 · Rashid Haddad Oakworks · Oakworks'],
            [
                'entry_title' => 'Retail Referral Program diary 1 · Rashid Haddad Oakworks · Oakworks',
                'owner_name' => 'Rashid Haddad Oakworks',
                'location_name' => 'Rashid Haddad Oakworks',
                'severity' => 'info',
                'next_step' => 'Dubai Next step 1',
                'diary_note' => 'Retail Referral Program diary 1 · Rashid Haddad Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1444.00 AED. It belongs on the Diary · Oakworks book and is not reused by another application.'
            ]
        );
        RetailReferralProgramDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Referral Program diary 2 · Salma Qureshi Oakworks · Oakworks'],
            [
                'entry_title' => 'Retail Referral Program diary 2 · Salma Qureshi Oakworks · Oakworks',
                'owner_name' => 'Salma Qureshi Oakworks',
                'location_name' => 'Salma Qureshi Oakworks',
                'severity' => 'watch',
                'next_step' => 'Dubai Next step 2',
                'diary_note' => 'Retail Referral Program diary 2 · Salma Qureshi Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1468.00 AED. It belongs on the Diary · Oakworks book and is not reused by another application.'
            ]
        );
        RetailReferralProgramDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Referral Program diary 3 · Farid Haddad Oakworks · Oakworks'],
            [
                'entry_title' => 'Retail Referral Program diary 3 · Farid Haddad Oakworks · Oakworks',
                'owner_name' => 'Farid Haddad Oakworks',
                'location_name' => 'Farid Haddad Oakworks',
                'severity' => 'act',
                'next_step' => 'Dubai Next step 3',
                'diary_note' => 'Retail Referral Program diary 3 · Farid Haddad Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1492.00 AED. It belongs on the Diary · Oakworks book and is not reused by another application.'
            ]
        );
        RetailReferralProgramDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Referral Program diary 4 · Amira Qureshi Oakworks · Oakworks'],
            [
                'entry_title' => 'Retail Referral Program diary 4 · Amira Qureshi Oakworks · Oakworks',
                'owner_name' => 'Amira Qureshi Oakworks',
                'location_name' => 'Amira Qureshi Oakworks',
                'severity' => 'stop',
                'next_step' => 'Dubai Next step 4',
                'diary_note' => 'Retail Referral Program diary 4 · Amira Qureshi Oakworks · Oakworks is a retail row for Oakworks in Dubai, United Arab Emirates. The amount on this row is 1516.00 AED. It belongs on the Diary · Oakworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-referral-program-open'],
            [
                'title' => 'How Oakworks opens Retail Referral Program',
                'excerpt' => 'Oakworks\'s Retail Referral Program is the retail record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Oakworks in Dubai runs Retail Referral Program from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-referral-program-monday'],
            [
                'title' => 'Retail Referral Program Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Referral Program, then Money · Oakworks, then Diary · Oakworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

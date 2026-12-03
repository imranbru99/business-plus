<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessPlusRecord;
use App\Models\BusinessPlusParty;
use App\Models\BusinessPlusCash;
use App\Models\BusinessPlusCrew;
use App\Models\BusinessPlusSupply;
use App\Models\BusinessPlusDiary;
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
                'name' => 'Pebblewest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000992',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-plus.test'],
            [
                'name' => 'Omar Farouk Pebblewest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000009921',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-plus.test'],
            [
                'name' => 'Layla Rahal Pebblewest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000009922',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebblewest',
            'legal_name' => 'Pebblewest Business Plus',
            'tagline' => 'Business Plus in Riyadh',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '1092 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000992',
            'company_email' => 'hello@business-plus.test',
            'whatsapp' => '96600000992',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'PEBB-0992',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessPlusRecord::query()->updateOrCreate(
            ['job_title' => 'Business Plus record 1 · Omar Farouk Pebblewest · Pebblewest'],
            [
                'job_title' => 'Business Plus record 1 · Omar Farouk Pebblewest · Pebblewest',
                'booked_for' => '2026-12-21 08:15:00',
                'due_on' => '2026-12-21',
                'channel_name' => 'Omar Farouk Pebblewest',
                'location_name' => 'Omar Farouk Pebblewest',
                'source_name' => 'Omar Farouk Pebblewest'
            ]
        );
        BusinessPlusRecord::query()->updateOrCreate(
            ['job_title' => 'Business Plus record 2 · Layla Rahal Pebblewest · Pebblewest'],
            [
                'job_title' => 'Business Plus record 2 · Layla Rahal Pebblewest · Pebblewest',
                'booked_for' => '2026-12-22 09:15:00',
                'due_on' => '2026-12-22',
                'channel_name' => 'Layla Rahal Pebblewest',
                'location_name' => 'Layla Rahal Pebblewest',
                'source_name' => 'Layla Rahal Pebblewest'
            ]
        );
        BusinessPlusRecord::query()->updateOrCreate(
            ['job_title' => 'Business Plus record 3 · Hassan Farouk Pebblewest · Pebblewest'],
            [
                'job_title' => 'Business Plus record 3 · Hassan Farouk Pebblewest · Pebblewest',
                'booked_for' => '2026-12-23 10:15:00',
                'due_on' => '2026-12-23',
                'channel_name' => 'Hassan Farouk Pebblewest',
                'location_name' => 'Hassan Farouk Pebblewest',
                'source_name' => 'Hassan Farouk Pebblewest'
            ]
        );
        BusinessPlusRecord::query()->updateOrCreate(
            ['job_title' => 'Business Plus record 4 · Yara Rahal Pebblewest · Pebblewest'],
            [
                'job_title' => 'Business Plus record 4 · Yara Rahal Pebblewest · Pebblewest',
                'booked_for' => '2026-12-24 11:15:00',
                'due_on' => '2026-12-24',
                'channel_name' => 'Yara Rahal Pebblewest',
                'location_name' => 'Yara Rahal Pebblewest',
                'source_name' => 'Yara Rahal Pebblewest'
            ]
        );
        BusinessPlusParty::query()->updateOrCreate(
            ['account_name' => 'Business Plus party 1 · Karim Farouk Pebblewest · Pebblewest'],
            [
                'account_name' => 'Business Plus party 1 · Karim Farouk Pebblewest · Pebblewest',
                'phone_no' => 'Riyadh Phone 1',
                'open_balance' => 4499.00,
                'since_on' => '2026-12-21',
                'credit_ok' => true,
                'due_on' => '2026-12-21'
            ]
        );
        BusinessPlusParty::query()->updateOrCreate(
            ['account_name' => 'Business Plus party 2 · Hiba Rahal Pebblewest · Pebblewest'],
            [
                'account_name' => 'Business Plus party 2 · Hiba Rahal Pebblewest · Pebblewest',
                'phone_no' => 'Riyadh Phone 2',
                'open_balance' => 4523.00,
                'since_on' => '2026-12-22',
                'credit_ok' => false,
                'due_on' => '2026-12-22'
            ]
        );
        BusinessPlusParty::query()->updateOrCreate(
            ['account_name' => 'Business Plus party 3 · Samir Farouk Pebblewest · Pebblewest'],
            [
                'account_name' => 'Business Plus party 3 · Samir Farouk Pebblewest · Pebblewest',
                'phone_no' => 'Riyadh Phone 3',
                'open_balance' => 4547.00,
                'since_on' => '2026-12-23',
                'credit_ok' => true,
                'due_on' => '2026-12-23'
            ]
        );
        BusinessPlusParty::query()->updateOrCreate(
            ['account_name' => 'Business Plus party 4 · Dina Rahal Pebblewest · Pebblewest'],
            [
                'account_name' => 'Business Plus party 4 · Dina Rahal Pebblewest · Pebblewest',
                'phone_no' => 'Riyadh Phone 4',
                'open_balance' => 4571.00,
                'since_on' => '2026-12-24',
                'credit_ok' => false,
                'due_on' => '2026-12-24'
            ]
        );
        BusinessPlusCash::query()->updateOrCreate(
            ['money_title' => 'Business Plus cash 1 · Rashid Farouk Pebblewest · Pebblewest'],
            [
                'money_title' => 'Business Plus cash 1 · Rashid Farouk Pebblewest · Pebblewest',
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'tax_amount' => 4510.00,
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        BusinessPlusCash::query()->updateOrCreate(
            ['money_title' => 'Business Plus cash 2 · Salma Rahal Pebblewest · Pebblewest'],
            [
                'money_title' => 'Business Plus cash 2 · Salma Rahal Pebblewest · Pebblewest',
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'tax_amount' => 4534.00,
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        BusinessPlusCash::query()->updateOrCreate(
            ['money_title' => 'Business Plus cash 3 · Farid Farouk Pebblewest · Pebblewest'],
            [
                'money_title' => 'Business Plus cash 3 · Farid Farouk Pebblewest · Pebblewest',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'tax_amount' => 4558.00,
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        BusinessPlusCash::query()->updateOrCreate(
            ['money_title' => 'Business Plus cash 4 · Amira Rahal Pebblewest · Pebblewest'],
            [
                'money_title' => 'Business Plus cash 4 · Amira Rahal Pebblewest · Pebblewest',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 4582.00,
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        BusinessPlusCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Plus crew 1 · Omar Farouk Pebblewest · Pebblewest'],
            [
                'crew_name' => 'Business Plus crew 1 · Omar Farouk Pebblewest · Pebblewest',
                'shift_name' => 'open',
                'phone_no' => 'Riyadh Phone 1',
                'hired_on' => '2026-12-21',
                'hours_week' => 4,
                'review_on' => '2026-12-21'
            ]
        );
        BusinessPlusCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Plus crew 2 · Layla Rahal Pebblewest · Pebblewest'],
            [
                'crew_name' => 'Business Plus crew 2 · Layla Rahal Pebblewest · Pebblewest',
                'shift_name' => 'mid',
                'phone_no' => 'Riyadh Phone 2',
                'hired_on' => '2026-12-22',
                'hours_week' => 9,
                'review_on' => '2026-12-22'
            ]
        );
        BusinessPlusCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Plus crew 3 · Hassan Farouk Pebblewest · Pebblewest'],
            [
                'crew_name' => 'Business Plus crew 3 · Hassan Farouk Pebblewest · Pebblewest',
                'shift_name' => 'close',
                'phone_no' => 'Riyadh Phone 3',
                'hired_on' => '2026-12-23',
                'hours_week' => 14,
                'review_on' => '2026-12-23'
            ]
        );
        BusinessPlusCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Plus crew 4 · Yara Rahal Pebblewest · Pebblewest'],
            [
                'crew_name' => 'Business Plus crew 4 · Yara Rahal Pebblewest · Pebblewest',
                'shift_name' => 'night',
                'phone_no' => 'Riyadh Phone 4',
                'hired_on' => '2026-12-24',
                'hours_week' => 19,
                'review_on' => '2026-12-24'
            ]
        );
        BusinessPlusSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Plus supply 1 · Karim Farouk Pebblewest · Pebblewest'],
            [
                'supplier_name' => 'Business Plus supply 1 · Karim Farouk Pebblewest · Pebblewest',
                'sku_code' => 'Riyadh Supplier SKU 1',
                'last_cost' => 4532.00,
                'min_order' => 4,
                'contract_until' => '2026-12-21',
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        BusinessPlusSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Plus supply 2 · Hiba Rahal Pebblewest · Pebblewest'],
            [
                'supplier_name' => 'Business Plus supply 2 · Hiba Rahal Pebblewest · Pebblewest',
                'sku_code' => 'Riyadh Supplier SKU 2',
                'last_cost' => 4556.00,
                'min_order' => 9,
                'contract_until' => '2026-12-22',
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        BusinessPlusSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Plus supply 3 · Samir Farouk Pebblewest · Pebblewest'],
            [
                'supplier_name' => 'Business Plus supply 3 · Samir Farouk Pebblewest · Pebblewest',
                'sku_code' => 'Riyadh Supplier SKU 3',
                'last_cost' => 4580.00,
                'min_order' => 14,
                'contract_until' => '2026-12-23',
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        BusinessPlusSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Plus supply 4 · Dina Rahal Pebblewest · Pebblewest'],
            [
                'supplier_name' => 'Business Plus supply 4 · Dina Rahal Pebblewest · Pebblewest',
                'sku_code' => 'Riyadh Supplier SKU 4',
                'last_cost' => 4604.00,
                'min_order' => 19,
                'contract_until' => '2026-12-24',
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        BusinessPlusDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Plus diary 1 · Rashid Farouk Pebblewest · Pebblewest'],
            [
                'entry_title' => 'Business Plus diary 1 · Rashid Farouk Pebblewest · Pebblewest',
                'happened_at' => '2026-12-21 08:15:00',
                'follow_up_on' => '2026-12-21',
                'attachment_ref' => 'Riyadh File reference 1',
                'minutes_spent' => 4,
                'cost_impact' => 4543.00
            ]
        );
        BusinessPlusDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Plus diary 2 · Salma Rahal Pebblewest · Pebblewest'],
            [
                'entry_title' => 'Business Plus diary 2 · Salma Rahal Pebblewest · Pebblewest',
                'happened_at' => '2026-12-22 09:15:00',
                'follow_up_on' => '2026-12-22',
                'attachment_ref' => 'Riyadh File reference 2',
                'minutes_spent' => 9,
                'cost_impact' => 4567.00
            ]
        );
        BusinessPlusDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Plus diary 3 · Farid Farouk Pebblewest · Pebblewest'],
            [
                'entry_title' => 'Business Plus diary 3 · Farid Farouk Pebblewest · Pebblewest',
                'happened_at' => '2026-12-23 10:15:00',
                'follow_up_on' => '2026-12-23',
                'attachment_ref' => 'Riyadh File reference 3',
                'minutes_spent' => 14,
                'cost_impact' => 4591.00
            ]
        );
        BusinessPlusDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Plus diary 4 · Amira Rahal Pebblewest · Pebblewest'],
            [
                'entry_title' => 'Business Plus diary 4 · Amira Rahal Pebblewest · Pebblewest',
                'happened_at' => '2026-12-24 11:15:00',
                'follow_up_on' => '2026-12-24',
                'attachment_ref' => 'Riyadh File reference 4',
                'minutes_spent' => 19,
                'cost_impact' => 4615.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-plus-open'],
            [
                'title' => 'How Pebblewest opens Business Plus',
                'excerpt' => 'Pebblewest in Riyadh: For local business in Riyadh, Pebblewest uses Business Plus instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Pebblewest in Riyadh runs Business Plus from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-plus-monday'],
            [
                'title' => 'Business Plus Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Plus, then Money · Pebblewest, then Diary · Pebblewest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

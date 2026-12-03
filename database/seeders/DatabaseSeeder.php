<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QualityReportGeneratorRecord;
use App\Models\QualityReportGeneratorParty;
use App\Models\QualityReportGeneratorCash;
use App\Models\QualityReportGeneratorCrew;
use App\Models\QualityReportGeneratorSupply;
use App\Models\QualityReportGeneratorDiary;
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
                'name' => 'Summitforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000210',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quality-report-generator.test'],
            [
                'name' => 'Omar Saleh Summitforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000002101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@quality-report-generator.test'],
            [
                'name' => 'Layla Mansour Summitforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000002102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitforge',
            'legal_name' => 'Summitforge Quality Report Generator',
            'tagline' => 'Quality Report Generator in Riyadh',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '310 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000210',
            'company_email' => 'hello@quality-report-generator.test',
            'whatsapp' => '96600000210',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'SUMM-0210',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                QualityReportGeneratorRecord::query()->updateOrCreate(
            ['work_order_no' => 'Quality Report Generator record 1 · Omar Saleh Summitforge · Summitforge'],
            [
                'work_order_no' => 'Quality Report Generator record 1 · Omar Saleh Summitforge · Summitforge',
                'batch_code' => 'Riyadh Batch 1',
                'qty_good' => 32,
                'opened_on' => '2026-12-22',
                'location_name' => 'Omar Saleh Summitforge',
                'quantity_count' => 32
            ]
        );
        QualityReportGeneratorRecord::query()->updateOrCreate(
            ['work_order_no' => 'Quality Report Generator record 2 · Layla Mansour Summitforge · Summitforge'],
            [
                'work_order_no' => 'Quality Report Generator record 2 · Layla Mansour Summitforge · Summitforge',
                'batch_code' => 'Riyadh Batch 2',
                'qty_good' => 37,
                'opened_on' => '2026-12-23',
                'location_name' => 'Layla Mansour Summitforge',
                'quantity_count' => 37
            ]
        );
        QualityReportGeneratorRecord::query()->updateOrCreate(
            ['work_order_no' => 'Quality Report Generator record 3 · Hassan Saleh Summitforge · Summitforge'],
            [
                'work_order_no' => 'Quality Report Generator record 3 · Hassan Saleh Summitforge · Summitforge',
                'batch_code' => 'Riyadh Batch 3',
                'qty_good' => 42,
                'opened_on' => '2026-12-24',
                'location_name' => 'Hassan Saleh Summitforge',
                'quantity_count' => 42
            ]
        );
        QualityReportGeneratorRecord::query()->updateOrCreate(
            ['work_order_no' => 'Quality Report Generator record 4 · Yara Mansour Summitforge · Summitforge'],
            [
                'work_order_no' => 'Quality Report Generator record 4 · Yara Mansour Summitforge · Summitforge',
                'batch_code' => 'Riyadh Batch 4',
                'qty_good' => 47,
                'opened_on' => '2026-12-25',
                'location_name' => 'Yara Mansour Summitforge',
                'quantity_count' => 47
            ]
        );
        QualityReportGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Quality Report Generator party 1 · Karim Saleh Summitforge · Summitforge'],
            [
                'account_name' => 'Quality Report Generator party 1 · Karim Saleh Summitforge · Summitforge',
                'contact_name' => 'Karim Saleh Summitforge',
                'city_name' => 'Karim Saleh Summitforge',
                'due_on' => '2026-12-22',
                'location_name' => 'Karim Saleh Summitforge',
                'source_name' => 'Karim Saleh Summitforge'
            ]
        );
        QualityReportGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Quality Report Generator party 2 · Hiba Mansour Summitforge · Summitforge'],
            [
                'account_name' => 'Quality Report Generator party 2 · Hiba Mansour Summitforge · Summitforge',
                'contact_name' => 'Hiba Mansour Summitforge',
                'city_name' => 'Hiba Mansour Summitforge',
                'due_on' => '2026-12-23',
                'location_name' => 'Hiba Mansour Summitforge',
                'source_name' => 'Hiba Mansour Summitforge'
            ]
        );
        QualityReportGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Quality Report Generator party 3 · Samir Saleh Summitforge · Summitforge'],
            [
                'account_name' => 'Quality Report Generator party 3 · Samir Saleh Summitforge · Summitforge',
                'contact_name' => 'Samir Saleh Summitforge',
                'city_name' => 'Samir Saleh Summitforge',
                'due_on' => '2026-12-24',
                'location_name' => 'Samir Saleh Summitforge',
                'source_name' => 'Samir Saleh Summitforge'
            ]
        );
        QualityReportGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Quality Report Generator party 4 · Dina Mansour Summitforge · Summitforge'],
            [
                'account_name' => 'Quality Report Generator party 4 · Dina Mansour Summitforge · Summitforge',
                'contact_name' => 'Dina Mansour Summitforge',
                'city_name' => 'Dina Mansour Summitforge',
                'due_on' => '2026-12-25',
                'location_name' => 'Dina Mansour Summitforge',
                'source_name' => 'Dina Mansour Summitforge'
            ]
        );
        QualityReportGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Quality Report Generator cash 1 · Rashid Saleh Summitforge · Summitforge'],
            [
                'payer_name' => 'Quality Report Generator cash 1 · Rashid Saleh Summitforge · Summitforge',
                'due_on' => '2026-12-22',
                'net_amount' => 4052.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-22',
                'approved_flag' => true
            ]
        );
        QualityReportGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Quality Report Generator cash 2 · Salma Mansour Summitforge · Summitforge'],
            [
                'payer_name' => 'Quality Report Generator cash 2 · Salma Mansour Summitforge · Summitforge',
                'due_on' => '2026-12-23',
                'net_amount' => 4076.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-23',
                'approved_flag' => false
            ]
        );
        QualityReportGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Quality Report Generator cash 3 · Farid Saleh Summitforge · Summitforge'],
            [
                'payer_name' => 'Quality Report Generator cash 3 · Farid Saleh Summitforge · Summitforge',
                'due_on' => '2026-12-24',
                'net_amount' => 4100.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-24',
                'approved_flag' => true
            ]
        );
        QualityReportGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Quality Report Generator cash 4 · Amira Mansour Summitforge · Summitforge'],
            [
                'payer_name' => 'Quality Report Generator cash 4 · Amira Mansour Summitforge · Summitforge',
                'due_on' => '2026-12-25',
                'net_amount' => 4124.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-25',
                'approved_flag' => false
            ]
        );
        QualityReportGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Quality Report Generator crew 1 · Omar Saleh Summitforge · Summitforge'],
            [
                'role_title' => 'Quality Report Generator crew 1 · Omar Saleh Summitforge · Summitforge',
                'hourly_rate' => 4063.00,
                'hired_on' => '2026-12-22',
                'active_crew' => true,
                'emergency_name' => 'Omar Saleh Summitforge',
                'language_name' => 'Omar Saleh Summitforge'
            ]
        );
        QualityReportGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Quality Report Generator crew 2 · Layla Mansour Summitforge · Summitforge'],
            [
                'role_title' => 'Quality Report Generator crew 2 · Layla Mansour Summitforge · Summitforge',
                'hourly_rate' => 4087.00,
                'hired_on' => '2026-12-23',
                'active_crew' => false,
                'emergency_name' => 'Layla Mansour Summitforge',
                'language_name' => 'Layla Mansour Summitforge'
            ]
        );
        QualityReportGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Quality Report Generator crew 3 · Hassan Saleh Summitforge · Summitforge'],
            [
                'role_title' => 'Quality Report Generator crew 3 · Hassan Saleh Summitforge · Summitforge',
                'hourly_rate' => 4111.00,
                'hired_on' => '2026-12-24',
                'active_crew' => true,
                'emergency_name' => 'Hassan Saleh Summitforge',
                'language_name' => 'Hassan Saleh Summitforge'
            ]
        );
        QualityReportGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Quality Report Generator crew 4 · Yara Mansour Summitforge · Summitforge'],
            [
                'role_title' => 'Quality Report Generator crew 4 · Yara Mansour Summitforge · Summitforge',
                'hourly_rate' => 4135.00,
                'hired_on' => '2026-12-25',
                'active_crew' => false,
                'emergency_name' => 'Yara Mansour Summitforge',
                'language_name' => 'Yara Mansour Summitforge'
            ]
        );
        QualityReportGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Quality Report Generator supply 1 · Karim Saleh Summitforge · Summitforge'],
            [
                'item_name' => 'Quality Report Generator supply 1 · Karim Saleh Summitforge · Summitforge',
                'pack_qty' => 32,
                'next_delivery' => '2026-12-22',
                'quality_ok' => true,
                'warehouse_name' => 'Karim Saleh Summitforge',
                'supply_note' => 'Quality Report Generator supply 1 · Karim Saleh Summitforge · Summitforge is a manufacturing row for Summitforge in Riyadh, Saudi Arabia. The amount on this row is 4074.00 SAR. It belongs on the Suppliers · Quality Report Generator book and is not reused by another application.'
            ]
        );
        QualityReportGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Quality Report Generator supply 2 · Hiba Mansour Summitforge · Summitforge'],
            [
                'item_name' => 'Quality Report Generator supply 2 · Hiba Mansour Summitforge · Summitforge',
                'pack_qty' => 37,
                'next_delivery' => '2026-12-23',
                'quality_ok' => false,
                'warehouse_name' => 'Hiba Mansour Summitforge',
                'supply_note' => 'Quality Report Generator supply 2 · Hiba Mansour Summitforge · Summitforge is a manufacturing row for Summitforge in Riyadh, Saudi Arabia. The amount on this row is 4098.00 SAR. It belongs on the Suppliers · Quality Report Generator book and is not reused by another application.'
            ]
        );
        QualityReportGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Quality Report Generator supply 3 · Samir Saleh Summitforge · Summitforge'],
            [
                'item_name' => 'Quality Report Generator supply 3 · Samir Saleh Summitforge · Summitforge',
                'pack_qty' => 42,
                'next_delivery' => '2026-12-24',
                'quality_ok' => true,
                'warehouse_name' => 'Samir Saleh Summitforge',
                'supply_note' => 'Quality Report Generator supply 3 · Samir Saleh Summitforge · Summitforge is a manufacturing row for Summitforge in Riyadh, Saudi Arabia. The amount on this row is 4122.00 SAR. It belongs on the Suppliers · Quality Report Generator book and is not reused by another application.'
            ]
        );
        QualityReportGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Quality Report Generator supply 4 · Dina Mansour Summitforge · Summitforge'],
            [
                'item_name' => 'Quality Report Generator supply 4 · Dina Mansour Summitforge · Summitforge',
                'pack_qty' => 47,
                'next_delivery' => '2026-12-25',
                'quality_ok' => false,
                'warehouse_name' => 'Dina Mansour Summitforge',
                'supply_note' => 'Quality Report Generator supply 4 · Dina Mansour Summitforge · Summitforge is a manufacturing row for Summitforge in Riyadh, Saudi Arabia. The amount on this row is 4146.00 SAR. It belongs on the Suppliers · Quality Report Generator book and is not reused by another application.'
            ]
        );
        QualityReportGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Quality Report Generator diary 1 · Rashid Saleh Summitforge · Summitforge'],
            [
                'owner_name' => 'Quality Report Generator diary 1 · Rashid Saleh Summitforge · Summitforge',
                'minutes_spent' => 32,
                'cost_impact' => 4085.00,
                'public_flag' => true,
                'next_step' => 'Riyadh Next step 1',
                'happened_on' => '2026-12-22'
            ]
        );
        QualityReportGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Quality Report Generator diary 2 · Salma Mansour Summitforge · Summitforge'],
            [
                'owner_name' => 'Quality Report Generator diary 2 · Salma Mansour Summitforge · Summitforge',
                'minutes_spent' => 37,
                'cost_impact' => 4109.00,
                'public_flag' => false,
                'next_step' => 'Riyadh Next step 2',
                'happened_on' => '2026-12-23'
            ]
        );
        QualityReportGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Quality Report Generator diary 3 · Farid Saleh Summitforge · Summitforge'],
            [
                'owner_name' => 'Quality Report Generator diary 3 · Farid Saleh Summitforge · Summitforge',
                'minutes_spent' => 42,
                'cost_impact' => 4133.00,
                'public_flag' => true,
                'next_step' => 'Riyadh Next step 3',
                'happened_on' => '2026-12-24'
            ]
        );
        QualityReportGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Quality Report Generator diary 4 · Amira Mansour Summitforge · Summitforge'],
            [
                'owner_name' => 'Quality Report Generator diary 4 · Amira Mansour Summitforge · Summitforge',
                'minutes_spent' => 47,
                'cost_impact' => 4157.00,
                'public_flag' => false,
                'next_step' => 'Riyadh Next step 4',
                'happened_on' => '2026-12-25'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'quality-report-generator-open'],
            [
                'title' => 'How Summitforge opens Quality Report Generator',
                'excerpt' => 'In Riyadh, Summitforge runs Quality Report Generator as the daily book of the plant, from the first quote to the paid invoice.',
                'body' => 'Summitforge in Riyadh runs Quality Report Generator from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'quality-report-generator-monday'],
            [
                'title' => 'Quality Report Generator Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Quality Report Generator, then Money · Summitforge, then Diary · Summitforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

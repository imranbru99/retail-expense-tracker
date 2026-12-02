<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailExpenseTrackerRecord;
use App\Models\RetailExpenseTrackerParty;
use App\Models\RetailExpenseTrackerCash;
use App\Models\RetailExpenseTrackerCrew;
use App\Models\RetailExpenseTrackerSupply;
use App\Models\RetailExpenseTrackerDiary;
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
                'name' => 'Stonelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000012',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-expense-tracker.test'],
            [
                'name' => 'Mateo Costa Stonelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000000121',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-expense-tracker.test'],
            [
                'name' => 'Sofia Almeida Stonelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000000122',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stonelane',
            'legal_name' => 'Stonelane Retail Expense Tracker',
            'tagline' => 'Retail Expense Tracker in Santiago',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '112 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000012',
            'company_email' => 'hello@retail-expense-tracker.test',
            'whatsapp' => '5600000012',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'STON-0012',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailExpenseTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Expense Tracker record 1 · Mateo Costa · Stonelane'],
            [
                'counter_name' => 'Retail Expense Tracker record 1 · Mateo Costa · Stonelane',
                'sku_code' => 'Santiago SKU 1',
                'aisle_code' => 'Santiago Aisle 1',
                'on_hand' => 14,
                'location_name' => 'Mateo Costa',
                'handler_name' => 'Mateo Costa'
            ]
        );
        RetailExpenseTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Expense Tracker record 2 · Sofia Almeida · Stonelane'],
            [
                'counter_name' => 'Retail Expense Tracker record 2 · Sofia Almeida · Stonelane',
                'sku_code' => 'Santiago SKU 2',
                'aisle_code' => 'Santiago Aisle 2',
                'on_hand' => 19,
                'location_name' => 'Sofia Almeida',
                'handler_name' => 'Sofia Almeida'
            ]
        );
        RetailExpenseTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Expense Tracker record 3 · Camila Costa · Stonelane'],
            [
                'counter_name' => 'Retail Expense Tracker record 3 · Camila Costa · Stonelane',
                'sku_code' => 'Santiago SKU 3',
                'aisle_code' => 'Santiago Aisle 3',
                'on_hand' => 24,
                'location_name' => 'Camila Costa',
                'handler_name' => 'Camila Costa'
            ]
        );
        RetailExpenseTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Expense Tracker record 4 · Andre Almeida · Stonelane'],
            [
                'counter_name' => 'Retail Expense Tracker record 4 · Andre Almeida · Stonelane',
                'sku_code' => 'Santiago SKU 4',
                'aisle_code' => 'Santiago Aisle 4',
                'on_hand' => 29,
                'location_name' => 'Andre Almeida',
                'handler_name' => 'Andre Almeida'
            ]
        );
        RetailExpenseTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Expense Tracker party 1 · Lucia Costa · Stonelane'],
            [
                'shopper_name' => 'Retail Expense Tracker party 1 · Lucia Costa · Stonelane',
                'loyalty_code' => 'Santiago Loyalty code 1',
                'visit_count' => 14,
                'lifetime_spend' => 279.00,
                'reference_code' => 'Santiago Reference 1',
                'balance_due' => 279.00
            ]
        );
        RetailExpenseTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Expense Tracker party 2 · Diego Almeida · Stonelane'],
            [
                'shopper_name' => 'Retail Expense Tracker party 2 · Diego Almeida · Stonelane',
                'loyalty_code' => 'Santiago Loyalty code 2',
                'visit_count' => 19,
                'lifetime_spend' => 303.00,
                'reference_code' => 'Santiago Reference 2',
                'balance_due' => 303.00
            ]
        );
        RetailExpenseTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Expense Tracker party 3 · Valentina Costa · Stonelane'],
            [
                'shopper_name' => 'Retail Expense Tracker party 3 · Valentina Costa · Stonelane',
                'loyalty_code' => 'Santiago Loyalty code 3',
                'visit_count' => 24,
                'lifetime_spend' => 327.00,
                'reference_code' => 'Santiago Reference 3',
                'balance_due' => 327.00
            ]
        );
        RetailExpenseTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Expense Tracker party 4 · Noah Almeida · Stonelane'],
            [
                'shopper_name' => 'Retail Expense Tracker party 4 · Noah Almeida · Stonelane',
                'loyalty_code' => 'Santiago Loyalty code 4',
                'visit_count' => 29,
                'lifetime_spend' => 351.00,
                'reference_code' => 'Santiago Reference 4',
                'balance_due' => 351.00
            ]
        );
        RetailExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Expense Tracker cash 1 · Isabella Costa · Stonelane'],
            [
                'money_title' => 'Retail Expense Tracker cash 1 · Isabella Costa · Stonelane',
                'payer_name' => 'Isabella Costa',
                'due_on' => '2026-12-13',
                'method_name' => 'cash',
                'approved_flag' => true,
                'money_note' => 'Retail Expense Tracker cash 1 · Isabella Costa · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 290.00 CLP. It belongs on the Money · Stonelane book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Expense Tracker cash 2 · Leo Almeida · Stonelane'],
            [
                'money_title' => 'Retail Expense Tracker cash 2 · Leo Almeida · Stonelane',
                'payer_name' => 'Leo Almeida',
                'due_on' => '2026-12-14',
                'method_name' => 'card',
                'approved_flag' => false,
                'money_note' => 'Retail Expense Tracker cash 2 · Leo Almeida · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 314.00 CLP. It belongs on the Money · Stonelane book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Expense Tracker cash 3 · Maya Costa · Stonelane'],
            [
                'money_title' => 'Retail Expense Tracker cash 3 · Maya Costa · Stonelane',
                'payer_name' => 'Maya Costa',
                'due_on' => '2026-12-15',
                'method_name' => 'transfer',
                'approved_flag' => true,
                'money_note' => 'Retail Expense Tracker cash 3 · Maya Costa · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 338.00 CLP. It belongs on the Money · Stonelane book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Expense Tracker cash 4 · Owen Almeida · Stonelane'],
            [
                'money_title' => 'Retail Expense Tracker cash 4 · Owen Almeida · Stonelane',
                'payer_name' => 'Owen Almeida',
                'due_on' => '2026-12-16',
                'method_name' => 'credit',
                'approved_flag' => false,
                'money_note' => 'Retail Expense Tracker cash 4 · Owen Almeida · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 362.00 CLP. It belongs on the Money · Stonelane book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Expense Tracker crew 1 · Mateo Costa Stonelane · Stonelane'],
            [
                'crew_name' => 'Retail Expense Tracker crew 1 · Mateo Costa Stonelane · Stonelane',
                'role_title' => 'Santiago Role title 1',
                'phone_no' => 'Santiago Phone 1',
                'hours_week' => 14,
                'overtime_ok' => true,
                'language_name' => 'Mateo Costa Stonelane'
            ]
        );
        RetailExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Expense Tracker crew 2 · Sofia Almeida Stonelane · Stonelane'],
            [
                'crew_name' => 'Retail Expense Tracker crew 2 · Sofia Almeida Stonelane · Stonelane',
                'role_title' => 'Santiago Role title 2',
                'phone_no' => 'Santiago Phone 2',
                'hours_week' => 19,
                'overtime_ok' => false,
                'language_name' => 'Sofia Almeida Stonelane'
            ]
        );
        RetailExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Expense Tracker crew 3 · Camila Costa Stonelane · Stonelane'],
            [
                'crew_name' => 'Retail Expense Tracker crew 3 · Camila Costa Stonelane · Stonelane',
                'role_title' => 'Santiago Role title 3',
                'phone_no' => 'Santiago Phone 3',
                'hours_week' => 24,
                'overtime_ok' => true,
                'language_name' => 'Camila Costa Stonelane'
            ]
        );
        RetailExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Expense Tracker crew 4 · Andre Almeida Stonelane · Stonelane'],
            [
                'crew_name' => 'Retail Expense Tracker crew 4 · Andre Almeida Stonelane · Stonelane',
                'role_title' => 'Santiago Role title 4',
                'phone_no' => 'Santiago Phone 4',
                'hours_week' => 29,
                'overtime_ok' => false,
                'language_name' => 'Andre Almeida Stonelane'
            ]
        );
        RetailExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Expense Tracker supply 1 · Lucia Costa Stonelane · Stonelane'],
            [
                'supplier_name' => 'Retail Expense Tracker supply 1 · Lucia Costa Stonelane · Stonelane',
                'item_name' => 'Lucia Costa Stonelane',
                'lead_days' => 14,
                'preferred' => true,
                'contact_name' => 'Lucia Costa Stonelane',
                'supply_note' => 'Retail Expense Tracker supply 1 · Lucia Costa Stonelane · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 312.00 CLP. It belongs on the Suppliers · Retail Expense Tracker book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Expense Tracker supply 2 · Diego Almeida Stonelane · Stonelane'],
            [
                'supplier_name' => 'Retail Expense Tracker supply 2 · Diego Almeida Stonelane · Stonelane',
                'item_name' => 'Diego Almeida Stonelane',
                'lead_days' => 19,
                'preferred' => false,
                'contact_name' => 'Diego Almeida Stonelane',
                'supply_note' => 'Retail Expense Tracker supply 2 · Diego Almeida Stonelane · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 336.00 CLP. It belongs on the Suppliers · Retail Expense Tracker book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Expense Tracker supply 3 · Valentina Costa Stonelane · Stonelane'],
            [
                'supplier_name' => 'Retail Expense Tracker supply 3 · Valentina Costa Stonelane · Stonelane',
                'item_name' => 'Valentina Costa Stonelane',
                'lead_days' => 24,
                'preferred' => true,
                'contact_name' => 'Valentina Costa Stonelane',
                'supply_note' => 'Retail Expense Tracker supply 3 · Valentina Costa Stonelane · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 360.00 CLP. It belongs on the Suppliers · Retail Expense Tracker book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Expense Tracker supply 4 · Noah Almeida Stonelane · Stonelane'],
            [
                'supplier_name' => 'Retail Expense Tracker supply 4 · Noah Almeida Stonelane · Stonelane',
                'item_name' => 'Noah Almeida Stonelane',
                'lead_days' => 29,
                'preferred' => false,
                'contact_name' => 'Noah Almeida Stonelane',
                'supply_note' => 'Retail Expense Tracker supply 4 · Noah Almeida Stonelane · Stonelane is a retail row for Stonelane in Santiago, Chile. The amount on this row is 384.00 CLP. It belongs on the Suppliers · Retail Expense Tracker book and is not reused by another application.'
            ]
        );
        RetailExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Expense Tracker diary 1 · Isabella Costa Stonelane · Stonelane'],
            [
                'entry_title' => 'Retail Expense Tracker diary 1 · Isabella Costa Stonelane · Stonelane',
                'happened_on' => '2026-12-13',
                'closed_flag' => true,
                'witness_name' => 'Isabella Costa Stonelane',
                'attachment_ref' => 'Santiago File reference 1',
                'public_flag' => true
            ]
        );
        RetailExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Expense Tracker diary 2 · Leo Almeida Stonelane · Stonelane'],
            [
                'entry_title' => 'Retail Expense Tracker diary 2 · Leo Almeida Stonelane · Stonelane',
                'happened_on' => '2026-12-14',
                'closed_flag' => false,
                'witness_name' => 'Leo Almeida Stonelane',
                'attachment_ref' => 'Santiago File reference 2',
                'public_flag' => false
            ]
        );
        RetailExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Expense Tracker diary 3 · Maya Costa Stonelane · Stonelane'],
            [
                'entry_title' => 'Retail Expense Tracker diary 3 · Maya Costa Stonelane · Stonelane',
                'happened_on' => '2026-12-15',
                'closed_flag' => true,
                'witness_name' => 'Maya Costa Stonelane',
                'attachment_ref' => 'Santiago File reference 3',
                'public_flag' => true
            ]
        );
        RetailExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Expense Tracker diary 4 · Owen Almeida Stonelane · Stonelane'],
            [
                'entry_title' => 'Retail Expense Tracker diary 4 · Owen Almeida Stonelane · Stonelane',
                'happened_on' => '2026-12-16',
                'closed_flag' => false,
                'witness_name' => 'Owen Almeida Stonelane',
                'attachment_ref' => 'Santiago File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-expense-tracker-open'],
            [
                'title' => 'How Stonelane opens Retail Expense Tracker',
                'excerpt' => 'Retail Expense Tracker at Stonelane is how a Santiago shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Stonelane in Santiago runs Retail Expense Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-expense-tracker-monday'],
            [
                'title' => 'Retail Expense Tracker Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Expense Tracker, then Money · Stonelane, then Diary · Stonelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

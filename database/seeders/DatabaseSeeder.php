<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientSegmentTransportRecord;
use App\Models\ClientSegmentTransportParty;
use App\Models\ClientSegmentTransportCash;
use App\Models\ClientSegmentTransportCrew;
use App\Models\ClientSegmentTransportSupply;
use App\Models\ClientSegmentTransportDiary;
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
                'name' => 'Orchardline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000491',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-segment-transport.test'],
            [
                'name' => 'Amara Okeke Orchardline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000004911',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-segment-transport.test'],
            [
                'name' => 'Chika Mwangi Orchardline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000004912',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardline',
            'legal_name' => 'Orchardline Client Segment Transport',
            'tagline' => 'Client Segment Transport in Lagos',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '591 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000491',
            'company_email' => 'hello@client-segment-transport.test',
            'whatsapp' => '23400000491',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'ORCH-0491',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientSegmentTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Segment Transport record 1 · Amara Okeke Orchardline · Orchardline'],
            [
                'unit_code' => 'Client Segment Transport record 1 · Amara Okeke Orchardline · Orchardline',
                'plate_no' => 'Lagos Plate 1',
                'delivered' => true,
                'due_on' => '2026-12-06',
                'quantity_count' => 43,
                'window_end' => '2026-12-06 08:15:00'
            ]
        );
        ClientSegmentTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Segment Transport record 2 · Chika Mwangi Orchardline · Orchardline'],
            [
                'unit_code' => 'Client Segment Transport record 2 · Chika Mwangi Orchardline · Orchardline',
                'plate_no' => 'Lagos Plate 2',
                'delivered' => false,
                'due_on' => '2026-12-07',
                'quantity_count' => 48,
                'window_end' => '2026-12-07 09:15:00'
            ]
        );
        ClientSegmentTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Segment Transport record 3 · Kwame Okeke Orchardline · Orchardline'],
            [
                'unit_code' => 'Client Segment Transport record 3 · Kwame Okeke Orchardline · Orchardline',
                'plate_no' => 'Lagos Plate 3',
                'delivered' => true,
                'due_on' => '2026-12-08',
                'quantity_count' => 53,
                'window_end' => '2026-12-08 10:15:00'
            ]
        );
        ClientSegmentTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Segment Transport record 4 · Amina Mwangi Orchardline · Orchardline'],
            [
                'unit_code' => 'Client Segment Transport record 4 · Amina Mwangi Orchardline · Orchardline',
                'plate_no' => 'Lagos Plate 4',
                'delivered' => false,
                'due_on' => '2026-12-09',
                'quantity_count' => 58,
                'window_end' => '2026-12-09 11:15:00'
            ]
        );
        ClientSegmentTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Transport party 1 · Jelani Okeke Orchardline · Orchardline'],
            [
                'account_name' => 'Client Segment Transport party 1 · Jelani Okeke Orchardline · Orchardline',
                'contact_name' => 'Jelani Okeke Orchardline',
                'credit_ok' => true,
                'priority_band' => 'low',
                'handler_name' => 'Jelani Okeke Orchardline',
                'condition_note' => 'Client Segment Transport party 1 · Jelani Okeke Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4580.00 NGN. It belongs on the Accounts · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Transport party 2 · Zuri Mwangi Orchardline · Orchardline'],
            [
                'account_name' => 'Client Segment Transport party 2 · Zuri Mwangi Orchardline · Orchardline',
                'contact_name' => 'Zuri Mwangi Orchardline',
                'credit_ok' => false,
                'priority_band' => 'normal',
                'handler_name' => 'Zuri Mwangi Orchardline',
                'condition_note' => 'Client Segment Transport party 2 · Zuri Mwangi Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4604.00 NGN. It belongs on the Accounts · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Transport party 3 · Kofi Okeke Orchardline · Orchardline'],
            [
                'account_name' => 'Client Segment Transport party 3 · Kofi Okeke Orchardline · Orchardline',
                'contact_name' => 'Kofi Okeke Orchardline',
                'credit_ok' => true,
                'priority_band' => 'high',
                'handler_name' => 'Kofi Okeke Orchardline',
                'condition_note' => 'Client Segment Transport party 3 · Kofi Okeke Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4628.00 NGN. It belongs on the Accounts · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Segment Transport party 4 · Ayo Mwangi Orchardline · Orchardline'],
            [
                'account_name' => 'Client Segment Transport party 4 · Ayo Mwangi Orchardline · Orchardline',
                'contact_name' => 'Ayo Mwangi Orchardline',
                'credit_ok' => false,
                'priority_band' => 'urgent',
                'handler_name' => 'Ayo Mwangi Orchardline',
                'condition_note' => 'Client Segment Transport party 4 · Ayo Mwangi Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4652.00 NGN. It belongs on the Accounts · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Segment Transport cash 1 · Imani Okeke Orchardline · Orchardline'],
            [
                'money_title' => 'Client Segment Transport cash 1 · Imani Okeke Orchardline · Orchardline',
                'payer_name' => 'Imani Okeke Orchardline',
                'net_amount' => 4591.00,
                'paid_amount' => 4591.00,
                'late_fee' => 4591.00,
                'approved_flag' => true
            ]
        );
        ClientSegmentTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Segment Transport cash 2 · Thabo Mwangi Orchardline · Orchardline'],
            [
                'money_title' => 'Client Segment Transport cash 2 · Thabo Mwangi Orchardline · Orchardline',
                'payer_name' => 'Thabo Mwangi Orchardline',
                'net_amount' => 4615.00,
                'paid_amount' => 4615.00,
                'late_fee' => 4615.00,
                'approved_flag' => false
            ]
        );
        ClientSegmentTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Segment Transport cash 3 · Nia Okeke Orchardline · Orchardline'],
            [
                'money_title' => 'Client Segment Transport cash 3 · Nia Okeke Orchardline · Orchardline',
                'payer_name' => 'Nia Okeke Orchardline',
                'net_amount' => 4639.00,
                'paid_amount' => 4639.00,
                'late_fee' => 4639.00,
                'approved_flag' => true
            ]
        );
        ClientSegmentTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Segment Transport cash 4 · Sefu Mwangi Orchardline · Orchardline'],
            [
                'money_title' => 'Client Segment Transport cash 4 · Sefu Mwangi Orchardline · Orchardline',
                'payer_name' => 'Sefu Mwangi Orchardline',
                'net_amount' => 4663.00,
                'paid_amount' => 4663.00,
                'late_fee' => 4663.00,
                'approved_flag' => false
            ]
        );
        ClientSegmentTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Segment Transport crew 1 · Amara Okeke Orchardline · Orchardline'],
            [
                'crew_name' => 'Client Segment Transport crew 1 · Amara Okeke Orchardline · Orchardline',
                'role_title' => 'Lagos Role title 1',
                'hired_on' => '2026-12-06',
                'active_crew' => true,
                'skill_name' => 'Amara Okeke Orchardline',
                'overtime_ok' => true
            ]
        );
        ClientSegmentTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Segment Transport crew 2 · Chika Mwangi Orchardline · Orchardline'],
            [
                'crew_name' => 'Client Segment Transport crew 2 · Chika Mwangi Orchardline · Orchardline',
                'role_title' => 'Lagos Role title 2',
                'hired_on' => '2026-12-07',
                'active_crew' => false,
                'skill_name' => 'Chika Mwangi Orchardline',
                'overtime_ok' => false
            ]
        );
        ClientSegmentTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Segment Transport crew 3 · Kwame Okeke Orchardline · Orchardline'],
            [
                'crew_name' => 'Client Segment Transport crew 3 · Kwame Okeke Orchardline · Orchardline',
                'role_title' => 'Lagos Role title 3',
                'hired_on' => '2026-12-08',
                'active_crew' => true,
                'skill_name' => 'Kwame Okeke Orchardline',
                'overtime_ok' => true
            ]
        );
        ClientSegmentTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Segment Transport crew 4 · Amina Mwangi Orchardline · Orchardline'],
            [
                'crew_name' => 'Client Segment Transport crew 4 · Amina Mwangi Orchardline · Orchardline',
                'role_title' => 'Lagos Role title 4',
                'hired_on' => '2026-12-09',
                'active_crew' => false,
                'skill_name' => 'Amina Mwangi Orchardline',
                'overtime_ok' => false
            ]
        );
        ClientSegmentTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Segment Transport supply 1 · Jelani Okeke Orchardline · Orchardline'],
            [
                'supplier_name' => 'Client Segment Transport supply 1 · Jelani Okeke Orchardline · Orchardline',
                'item_name' => 'Jelani Okeke Orchardline',
                'next_delivery' => '2026-12-06',
                'min_order' => 43,
                'quality_ok' => true,
                'supply_note' => 'Client Segment Transport supply 1 · Jelani Okeke Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4613.00 NGN. It belongs on the Suppliers · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Segment Transport supply 2 · Zuri Mwangi Orchardline · Orchardline'],
            [
                'supplier_name' => 'Client Segment Transport supply 2 · Zuri Mwangi Orchardline · Orchardline',
                'item_name' => 'Zuri Mwangi Orchardline',
                'next_delivery' => '2026-12-07',
                'min_order' => 48,
                'quality_ok' => false,
                'supply_note' => 'Client Segment Transport supply 2 · Zuri Mwangi Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4637.00 NGN. It belongs on the Suppliers · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Segment Transport supply 3 · Kofi Okeke Orchardline · Orchardline'],
            [
                'supplier_name' => 'Client Segment Transport supply 3 · Kofi Okeke Orchardline · Orchardline',
                'item_name' => 'Kofi Okeke Orchardline',
                'next_delivery' => '2026-12-08',
                'min_order' => 53,
                'quality_ok' => true,
                'supply_note' => 'Client Segment Transport supply 3 · Kofi Okeke Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4661.00 NGN. It belongs on the Suppliers · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Segment Transport supply 4 · Ayo Mwangi Orchardline · Orchardline'],
            [
                'supplier_name' => 'Client Segment Transport supply 4 · Ayo Mwangi Orchardline · Orchardline',
                'item_name' => 'Ayo Mwangi Orchardline',
                'next_delivery' => '2026-12-09',
                'min_order' => 58,
                'quality_ok' => false,
                'supply_note' => 'Client Segment Transport supply 4 · Ayo Mwangi Orchardline · Orchardline is a transport row for Orchardline in Lagos, Nigeria. The amount on this row is 4685.00 NGN. It belongs on the Suppliers · Client Segment Transport book and is not reused by another application.'
            ]
        );
        ClientSegmentTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Segment Transport diary 1 · Imani Okeke Orchardline · Orchardline'],
            [
                'entry_title' => 'Client Segment Transport diary 1 · Imani Okeke Orchardline · Orchardline',
                'happened_on' => '2026-12-06',
                'witness_name' => 'Imani Okeke Orchardline',
                'minutes_spent' => 43,
                'cost_impact' => 4624.00,
                'next_step' => 'Lagos Next step 1'
            ]
        );
        ClientSegmentTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Segment Transport diary 2 · Thabo Mwangi Orchardline · Orchardline'],
            [
                'entry_title' => 'Client Segment Transport diary 2 · Thabo Mwangi Orchardline · Orchardline',
                'happened_on' => '2026-12-07',
                'witness_name' => 'Thabo Mwangi Orchardline',
                'minutes_spent' => 48,
                'cost_impact' => 4648.00,
                'next_step' => 'Lagos Next step 2'
            ]
        );
        ClientSegmentTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Segment Transport diary 3 · Nia Okeke Orchardline · Orchardline'],
            [
                'entry_title' => 'Client Segment Transport diary 3 · Nia Okeke Orchardline · Orchardline',
                'happened_on' => '2026-12-08',
                'witness_name' => 'Nia Okeke Orchardline',
                'minutes_spent' => 53,
                'cost_impact' => 4672.00,
                'next_step' => 'Lagos Next step 3'
            ]
        );
        ClientSegmentTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Segment Transport diary 4 · Sefu Mwangi Orchardline · Orchardline'],
            [
                'entry_title' => 'Client Segment Transport diary 4 · Sefu Mwangi Orchardline · Orchardline',
                'happened_on' => '2026-12-09',
                'witness_name' => 'Sefu Mwangi Orchardline',
                'minutes_spent' => 58,
                'cost_impact' => 4696.00,
                'next_step' => 'Lagos Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-segment-transport-open'],
            [
                'title' => 'How Orchardline opens Client Segment Transport',
                'excerpt' => 'Orchardline keeps Client Segment Transport on one screen so a transport team in Lagos can see jobs, stock, and cash together.',
                'body' => 'Orchardline in Lagos runs Client Segment Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-segment-transport-monday'],
            [
                'title' => 'Client Segment Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Client Segment Transport, then Money · Orchardline, then Diary · Orchardline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

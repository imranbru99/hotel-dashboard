<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelDashboardRecord;
use App\Models\HotelDashboardParty;
use App\Models\HotelDashboardCash;
use App\Models\HotelDashboardCrew;
use App\Models\HotelDashboardSupply;
use App\Models\HotelDashboardDiary;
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
                'name' => 'Atlasmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000555',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-dashboard.test'],
            [
                'name' => 'Amina Akter Atlasmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000005551',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-dashboard.test'],
            [
                'name' => 'Yusuf Ali Atlasmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000005552',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlasmill',
            'legal_name' => 'Atlasmill Hotel Dashboard',
            'tagline' => 'Hotel Dashboard in Karachi',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '655 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000555',
            'company_email' => 'hello@hotel-dashboard.test',
            'whatsapp' => '9200000555',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'ATLA-0555',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Dashboard record 1 · Amina Akter Atlasmill · Atlasmill'],
            [
                'folio_no' => 'Hotel Dashboard record 1 · Amina Akter Atlasmill · Atlasmill',
                'room_code' => 'Karachi Room 1',
                'checked_in' => true,
                'owner_name' => 'Amina Akter Atlasmill',
                'source_name' => 'Amina Akter Atlasmill',
                'sequence_no' => 17
            ]
        );
        HotelDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Dashboard record 2 · Yusuf Ali Atlasmill · Atlasmill'],
            [
                'folio_no' => 'Hotel Dashboard record 2 · Yusuf Ali Atlasmill · Atlasmill',
                'room_code' => 'Karachi Room 2',
                'checked_in' => false,
                'owner_name' => 'Yusuf Ali Atlasmill',
                'source_name' => 'Yusuf Ali Atlasmill',
                'sequence_no' => 22
            ]
        );
        HotelDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Dashboard record 3 · Noor Akter Atlasmill · Atlasmill'],
            [
                'folio_no' => 'Hotel Dashboard record 3 · Noor Akter Atlasmill · Atlasmill',
                'room_code' => 'Karachi Room 3',
                'checked_in' => true,
                'owner_name' => 'Noor Akter Atlasmill',
                'source_name' => 'Noor Akter Atlasmill',
                'sequence_no' => 27
            ]
        );
        HotelDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Dashboard record 4 · Farid Ali Atlasmill · Atlasmill'],
            [
                'folio_no' => 'Hotel Dashboard record 4 · Farid Ali Atlasmill · Atlasmill',
                'room_code' => 'Karachi Room 4',
                'checked_in' => false,
                'owner_name' => 'Farid Ali Atlasmill',
                'source_name' => 'Farid Ali Atlasmill',
                'sequence_no' => 32
            ]
        );
        HotelDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Dashboard party 1 · Hana Akter Atlasmill · Atlasmill'],
            [
                'guest_name' => 'Hotel Dashboard party 1 · Hana Akter Atlasmill · Atlasmill',
                'folio_no' => 'Karachi Folio 1',
                'nights' => 17,
                'owner_name' => 'Hana Akter Atlasmill',
                'handler_name' => 'Hana Akter Atlasmill',
                'approved_flag' => true
            ]
        );
        HotelDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Dashboard party 2 · Imran Ali Atlasmill · Atlasmill'],
            [
                'guest_name' => 'Hotel Dashboard party 2 · Imran Ali Atlasmill · Atlasmill',
                'folio_no' => 'Karachi Folio 2',
                'nights' => 22,
                'owner_name' => 'Imran Ali Atlasmill',
                'handler_name' => 'Imran Ali Atlasmill',
                'approved_flag' => false
            ]
        );
        HotelDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Dashboard party 3 · Sadia Akter Atlasmill · Atlasmill'],
            [
                'guest_name' => 'Hotel Dashboard party 3 · Sadia Akter Atlasmill · Atlasmill',
                'folio_no' => 'Karachi Folio 3',
                'nights' => 27,
                'owner_name' => 'Sadia Akter Atlasmill',
                'handler_name' => 'Sadia Akter Atlasmill',
                'approved_flag' => true
            ]
        );
        HotelDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Dashboard party 4 · Rahim Ali Atlasmill · Atlasmill'],
            [
                'guest_name' => 'Hotel Dashboard party 4 · Rahim Ali Atlasmill · Atlasmill',
                'folio_no' => 'Karachi Folio 4',
                'nights' => 32,
                'owner_name' => 'Rahim Ali Atlasmill',
                'handler_name' => 'Rahim Ali Atlasmill',
                'approved_flag' => false
            ]
        );
        HotelDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Dashboard cash 1 · Lamia Akter Atlasmill · Atlasmill'],
            [
                'money_title' => 'Hotel Dashboard cash 1 · Lamia Akter Atlasmill · Atlasmill',
                'issued_on' => '2026-12-16',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'currency_code' => 'Karachi Currency 1',
                'approved_flag' => true
            ]
        );
        HotelDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Dashboard cash 2 · Kabir Ali Atlasmill · Atlasmill'],
            [
                'money_title' => 'Hotel Dashboard cash 2 · Kabir Ali Atlasmill · Atlasmill',
                'issued_on' => '2026-12-17',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'currency_code' => 'Karachi Currency 2',
                'approved_flag' => false
            ]
        );
        HotelDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Dashboard cash 3 · Nusrat Akter Atlasmill · Atlasmill'],
            [
                'money_title' => 'Hotel Dashboard cash 3 · Nusrat Akter Atlasmill · Atlasmill',
                'issued_on' => '2026-12-18',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'currency_code' => 'Karachi Currency 3',
                'approved_flag' => true
            ]
        );
        HotelDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Dashboard cash 4 · Tariq Ali Atlasmill · Atlasmill'],
            [
                'money_title' => 'Hotel Dashboard cash 4 · Tariq Ali Atlasmill · Atlasmill',
                'issued_on' => '2026-12-19',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'currency_code' => 'Karachi Currency 4',
                'approved_flag' => false
            ]
        );
        HotelDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Dashboard crew 1 · Amina Akter Atlasmill · Atlasmill'],
            [
                'crew_name' => 'Hotel Dashboard crew 1 · Amina Akter Atlasmill · Atlasmill',
                'hourly_rate' => 1018.00,
                'phone_no' => 'Karachi Phone 1',
                'active_crew' => true,
                'station_name' => 'Amina Akter Atlasmill',
                'language_name' => 'Amina Akter Atlasmill'
            ]
        );
        HotelDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Dashboard crew 2 · Yusuf Ali Atlasmill · Atlasmill'],
            [
                'crew_name' => 'Hotel Dashboard crew 2 · Yusuf Ali Atlasmill · Atlasmill',
                'hourly_rate' => 1042.00,
                'phone_no' => 'Karachi Phone 2',
                'active_crew' => false,
                'station_name' => 'Yusuf Ali Atlasmill',
                'language_name' => 'Yusuf Ali Atlasmill'
            ]
        );
        HotelDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Dashboard crew 3 · Noor Akter Atlasmill · Atlasmill'],
            [
                'crew_name' => 'Hotel Dashboard crew 3 · Noor Akter Atlasmill · Atlasmill',
                'hourly_rate' => 1066.00,
                'phone_no' => 'Karachi Phone 3',
                'active_crew' => true,
                'station_name' => 'Noor Akter Atlasmill',
                'language_name' => 'Noor Akter Atlasmill'
            ]
        );
        HotelDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Dashboard crew 4 · Farid Ali Atlasmill · Atlasmill'],
            [
                'crew_name' => 'Hotel Dashboard crew 4 · Farid Ali Atlasmill · Atlasmill',
                'hourly_rate' => 1090.00,
                'phone_no' => 'Karachi Phone 4',
                'active_crew' => false,
                'station_name' => 'Farid Ali Atlasmill',
                'language_name' => 'Farid Ali Atlasmill'
            ]
        );
        HotelDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Dashboard supply 1 · Hana Akter Atlasmill · Atlasmill'],
            [
                'supplier_name' => 'Hotel Dashboard supply 1 · Hana Akter Atlasmill · Atlasmill',
                'pack_qty' => 17,
                'lead_days' => 17,
                'preferred' => true,
                'contract_until' => '2026-12-16',
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        HotelDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Dashboard supply 2 · Imran Ali Atlasmill · Atlasmill'],
            [
                'supplier_name' => 'Hotel Dashboard supply 2 · Imran Ali Atlasmill · Atlasmill',
                'pack_qty' => 22,
                'lead_days' => 22,
                'preferred' => false,
                'contract_until' => '2026-12-17',
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        HotelDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Dashboard supply 3 · Sadia Akter Atlasmill · Atlasmill'],
            [
                'supplier_name' => 'Hotel Dashboard supply 3 · Sadia Akter Atlasmill · Atlasmill',
                'pack_qty' => 27,
                'lead_days' => 27,
                'preferred' => true,
                'contract_until' => '2026-12-18',
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        HotelDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Dashboard supply 4 · Rahim Ali Atlasmill · Atlasmill'],
            [
                'supplier_name' => 'Hotel Dashboard supply 4 · Rahim Ali Atlasmill · Atlasmill',
                'pack_qty' => 32,
                'lead_days' => 32,
                'preferred' => false,
                'contract_until' => '2026-12-19',
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        HotelDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Dashboard diary 1 · Lamia Akter Atlasmill · Atlasmill'],
            [
                'entry_title' => 'Hotel Dashboard diary 1 · Lamia Akter Atlasmill · Atlasmill',
                'owner_name' => 'Lamia Akter Atlasmill',
                'closed_flag' => true,
                'attachment_ref' => 'Karachi File reference 1',
                'minutes_spent' => 17,
                'cost_impact' => 1040.00
            ]
        );
        HotelDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Dashboard diary 2 · Kabir Ali Atlasmill · Atlasmill'],
            [
                'entry_title' => 'Hotel Dashboard diary 2 · Kabir Ali Atlasmill · Atlasmill',
                'owner_name' => 'Kabir Ali Atlasmill',
                'closed_flag' => false,
                'attachment_ref' => 'Karachi File reference 2',
                'minutes_spent' => 22,
                'cost_impact' => 1064.00
            ]
        );
        HotelDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Dashboard diary 3 · Nusrat Akter Atlasmill · Atlasmill'],
            [
                'entry_title' => 'Hotel Dashboard diary 3 · Nusrat Akter Atlasmill · Atlasmill',
                'owner_name' => 'Nusrat Akter Atlasmill',
                'closed_flag' => true,
                'attachment_ref' => 'Karachi File reference 3',
                'minutes_spent' => 27,
                'cost_impact' => 1088.00
            ]
        );
        HotelDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Dashboard diary 4 · Tariq Ali Atlasmill · Atlasmill'],
            [
                'entry_title' => 'Hotel Dashboard diary 4 · Tariq Ali Atlasmill · Atlasmill',
                'owner_name' => 'Tariq Ali Atlasmill',
                'closed_flag' => false,
                'attachment_ref' => 'Karachi File reference 4',
                'minutes_spent' => 32,
                'cost_impact' => 1112.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-dashboard-open'],
            [
                'title' => 'How Atlasmill opens Hotel Dashboard',
                'excerpt' => 'Atlasmill keeps Hotel Dashboard on one screen so a hospitality team in Karachi can see jobs, stock, and cash together.',
                'body' => 'Atlasmill in Karachi runs Hotel Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-dashboard-monday'],
            [
                'title' => 'Hotel Dashboard Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Dashboard, then Money · Atlasmill, then Diary · Atlasmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VehicleServiceTrackerRecord;
use App\Models\VehicleServiceTrackerParty;
use App\Models\VehicleServiceTrackerCash;
use App\Models\VehicleServiceTrackerCrew;
use App\Models\VehicleServiceTrackerSupply;
use App\Models\VehicleServiceTrackerDiary;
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
                'name' => 'Fableloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000732',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vehicle-service-tracker.test'],
            [
                'name' => 'Hana Nguyen Fableloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000007321',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@vehicle-service-tracker.test'],
            [
                'name' => 'Kenji Tran Fableloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000007322',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fableloft',
            'legal_name' => 'Fableloft Vehicle Service Tracker',
            'tagline' => 'Vehicle Service Tracker in Bangkok',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '832 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000732',
            'company_email' => 'hello@vehicle-service-tracker.test',
            'whatsapp' => '6600000732',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'FABL-0732',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                VehicleServiceTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Vehicle Service Tracker record 1 · Hana Nguyen Fableloft · Fableloft'],
            [
                'job_card' => 'Vehicle Service Tracker record 1 · Hana Nguyen Fableloft · Fableloft',
                'plate_no' => 'Bangkok Plate 1',
                'bay_note' => 'Vehicle Service Tracker record 1 · Hana Nguyen Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4348.00 THB. It belongs on the Vehicle Service Tracker book and is not reused by another application.',
                'quantity_count' => 14,
                'money_amount' => 4348.00,
                'renewal_on' => '2026-12-04'
            ]
        );
        VehicleServiceTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Vehicle Service Tracker record 2 · Kenji Tran Fableloft · Fableloft'],
            [
                'job_card' => 'Vehicle Service Tracker record 2 · Kenji Tran Fableloft · Fableloft',
                'plate_no' => 'Bangkok Plate 2',
                'bay_note' => 'Vehicle Service Tracker record 2 · Kenji Tran Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4372.00 THB. It belongs on the Vehicle Service Tracker book and is not reused by another application.',
                'quantity_count' => 19,
                'money_amount' => 4372.00,
                'renewal_on' => '2026-12-05'
            ]
        );
        VehicleServiceTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Vehicle Service Tracker record 3 · Mei Nguyen Fableloft · Fableloft'],
            [
                'job_card' => 'Vehicle Service Tracker record 3 · Mei Nguyen Fableloft · Fableloft',
                'plate_no' => 'Bangkok Plate 3',
                'bay_note' => 'Vehicle Service Tracker record 3 · Mei Nguyen Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4396.00 THB. It belongs on the Vehicle Service Tracker book and is not reused by another application.',
                'quantity_count' => 24,
                'money_amount' => 4396.00,
                'renewal_on' => '2026-12-06'
            ]
        );
        VehicleServiceTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Vehicle Service Tracker record 4 · Sora Tran Fableloft · Fableloft'],
            [
                'job_card' => 'Vehicle Service Tracker record 4 · Sora Tran Fableloft · Fableloft',
                'plate_no' => 'Bangkok Plate 4',
                'bay_note' => 'Vehicle Service Tracker record 4 · Sora Tran Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4420.00 THB. It belongs on the Vehicle Service Tracker book and is not reused by another application.',
                'quantity_count' => 29,
                'money_amount' => 4420.00,
                'renewal_on' => '2026-12-07'
            ]
        );
        VehicleServiceTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Vehicle Service Tracker party 1 · Minh Nguyen Fableloft · Fableloft'],
            [
                'account_name' => 'Vehicle Service Tracker party 1 · Minh Nguyen Fableloft · Fableloft',
                'contact_name' => 'Minh Nguyen Fableloft',
                'opened_on' => '2026-12-04',
                'approved_flag' => true,
                'renewal_on' => '2026-12-04',
                'sequence_no' => 14
            ]
        );
        VehicleServiceTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Vehicle Service Tracker party 2 · Aya Tran Fableloft · Fableloft'],
            [
                'account_name' => 'Vehicle Service Tracker party 2 · Aya Tran Fableloft · Fableloft',
                'contact_name' => 'Aya Tran Fableloft',
                'opened_on' => '2026-12-05',
                'approved_flag' => false,
                'renewal_on' => '2026-12-05',
                'sequence_no' => 19
            ]
        );
        VehicleServiceTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Vehicle Service Tracker party 3 · Wei Nguyen Fableloft · Fableloft'],
            [
                'account_name' => 'Vehicle Service Tracker party 3 · Wei Nguyen Fableloft · Fableloft',
                'contact_name' => 'Wei Nguyen Fableloft',
                'opened_on' => '2026-12-06',
                'approved_flag' => true,
                'renewal_on' => '2026-12-06',
                'sequence_no' => 24
            ]
        );
        VehicleServiceTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Vehicle Service Tracker party 4 · Haruto Tran Fableloft · Fableloft'],
            [
                'account_name' => 'Vehicle Service Tracker party 4 · Haruto Tran Fableloft · Fableloft',
                'contact_name' => 'Haruto Tran Fableloft',
                'opened_on' => '2026-12-07',
                'approved_flag' => false,
                'renewal_on' => '2026-12-07',
                'sequence_no' => 29
            ]
        );
        VehicleServiceTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Vehicle Service Tracker cash 1 · Linh Nguyen Fableloft · Fableloft'],
            [
                'payer_name' => 'Vehicle Service Tracker cash 1 · Linh Nguyen Fableloft · Fableloft',
                'tax_amount' => 4370.00,
                'method_name' => 'cash',
                'currency_code' => 'Bangkok Currency 1',
                'approved_flag' => true,
                'money_note' => 'Vehicle Service Tracker cash 1 · Linh Nguyen Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4370.00 THB. It belongs on the Money · Fableloft book and is not reused by another application.'
            ]
        );
        VehicleServiceTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Vehicle Service Tracker cash 2 · Jiwoo Tran Fableloft · Fableloft'],
            [
                'payer_name' => 'Vehicle Service Tracker cash 2 · Jiwoo Tran Fableloft · Fableloft',
                'tax_amount' => 4394.00,
                'method_name' => 'card',
                'currency_code' => 'Bangkok Currency 2',
                'approved_flag' => false,
                'money_note' => 'Vehicle Service Tracker cash 2 · Jiwoo Tran Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4394.00 THB. It belongs on the Money · Fableloft book and is not reused by another application.'
            ]
        );
        VehicleServiceTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Vehicle Service Tracker cash 3 · An Nguyen Fableloft · Fableloft'],
            [
                'payer_name' => 'Vehicle Service Tracker cash 3 · An Nguyen Fableloft · Fableloft',
                'tax_amount' => 4418.00,
                'method_name' => 'transfer',
                'currency_code' => 'Bangkok Currency 3',
                'approved_flag' => true,
                'money_note' => 'Vehicle Service Tracker cash 3 · An Nguyen Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4418.00 THB. It belongs on the Money · Fableloft book and is not reused by another application.'
            ]
        );
        VehicleServiceTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Vehicle Service Tracker cash 4 · Riku Tran Fableloft · Fableloft'],
            [
                'payer_name' => 'Vehicle Service Tracker cash 4 · Riku Tran Fableloft · Fableloft',
                'tax_amount' => 4442.00,
                'method_name' => 'credit',
                'currency_code' => 'Bangkok Currency 4',
                'approved_flag' => false,
                'money_note' => 'Vehicle Service Tracker cash 4 · Riku Tran Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4442.00 THB. It belongs on the Money · Fableloft book and is not reused by another application.'
            ]
        );
        VehicleServiceTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Vehicle Service Tracker crew 1 · Hana Nguyen Fableloft · Fableloft'],
            [
                'role_title' => 'Vehicle Service Tracker crew 1 · Hana Nguyen Fableloft · Fableloft',
                'hours_week' => 14,
                'station_name' => 'Hana Nguyen Fableloft',
                'skill_name' => 'Hana Nguyen Fableloft',
                'review_on' => '2026-12-04',
                'emergency_name' => 'Hana Nguyen Fableloft'
            ]
        );
        VehicleServiceTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Vehicle Service Tracker crew 2 · Kenji Tran Fableloft · Fableloft'],
            [
                'role_title' => 'Vehicle Service Tracker crew 2 · Kenji Tran Fableloft · Fableloft',
                'hours_week' => 19,
                'station_name' => 'Kenji Tran Fableloft',
                'skill_name' => 'Kenji Tran Fableloft',
                'review_on' => '2026-12-05',
                'emergency_name' => 'Kenji Tran Fableloft'
            ]
        );
        VehicleServiceTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Vehicle Service Tracker crew 3 · Mei Nguyen Fableloft · Fableloft'],
            [
                'role_title' => 'Vehicle Service Tracker crew 3 · Mei Nguyen Fableloft · Fableloft',
                'hours_week' => 24,
                'station_name' => 'Mei Nguyen Fableloft',
                'skill_name' => 'Mei Nguyen Fableloft',
                'review_on' => '2026-12-06',
                'emergency_name' => 'Mei Nguyen Fableloft'
            ]
        );
        VehicleServiceTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Vehicle Service Tracker crew 4 · Sora Tran Fableloft · Fableloft'],
            [
                'role_title' => 'Vehicle Service Tracker crew 4 · Sora Tran Fableloft · Fableloft',
                'hours_week' => 29,
                'station_name' => 'Sora Tran Fableloft',
                'skill_name' => 'Sora Tran Fableloft',
                'review_on' => '2026-12-07',
                'emergency_name' => 'Sora Tran Fableloft'
            ]
        );
        VehicleServiceTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Vehicle Service Tracker supply 1 · Minh Nguyen Fableloft · Fableloft'],
            [
                'item_name' => 'Vehicle Service Tracker supply 1 · Minh Nguyen Fableloft · Fableloft',
                'preferred' => true,
                'contract_until' => '2026-12-04',
                'supply_note' => 'Vehicle Service Tracker supply 1 · Minh Nguyen Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4392.00 THB. It belongs on the Suppliers · Vehicle Service Tracker book and is not reused by another application.',
                'tax_number' => 'Bangkok Tax number 1',
                'currency_code' => 'Bangkok Currency 1'
            ]
        );
        VehicleServiceTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Vehicle Service Tracker supply 2 · Aya Tran Fableloft · Fableloft'],
            [
                'item_name' => 'Vehicle Service Tracker supply 2 · Aya Tran Fableloft · Fableloft',
                'preferred' => false,
                'contract_until' => '2026-12-05',
                'supply_note' => 'Vehicle Service Tracker supply 2 · Aya Tran Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4416.00 THB. It belongs on the Suppliers · Vehicle Service Tracker book and is not reused by another application.',
                'tax_number' => 'Bangkok Tax number 2',
                'currency_code' => 'Bangkok Currency 2'
            ]
        );
        VehicleServiceTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Vehicle Service Tracker supply 3 · Wei Nguyen Fableloft · Fableloft'],
            [
                'item_name' => 'Vehicle Service Tracker supply 3 · Wei Nguyen Fableloft · Fableloft',
                'preferred' => true,
                'contract_until' => '2026-12-06',
                'supply_note' => 'Vehicle Service Tracker supply 3 · Wei Nguyen Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4440.00 THB. It belongs on the Suppliers · Vehicle Service Tracker book and is not reused by another application.',
                'tax_number' => 'Bangkok Tax number 3',
                'currency_code' => 'Bangkok Currency 3'
            ]
        );
        VehicleServiceTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Vehicle Service Tracker supply 4 · Haruto Tran Fableloft · Fableloft'],
            [
                'item_name' => 'Vehicle Service Tracker supply 4 · Haruto Tran Fableloft · Fableloft',
                'preferred' => false,
                'contract_until' => '2026-12-07',
                'supply_note' => 'Vehicle Service Tracker supply 4 · Haruto Tran Fableloft · Fableloft is a automotive row for Fableloft in Bangkok, Thailand. The amount on this row is 4464.00 THB. It belongs on the Suppliers · Vehicle Service Tracker book and is not reused by another application.',
                'tax_number' => 'Bangkok Tax number 4',
                'currency_code' => 'Bangkok Currency 4'
            ]
        );
        VehicleServiceTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Vehicle Service Tracker diary 1 · Linh Nguyen Fableloft · Fableloft'],
            [
                'owner_name' => 'Vehicle Service Tracker diary 1 · Linh Nguyen Fableloft · Fableloft',
                'location_name' => 'Linh Nguyen Fableloft',
                'closed_flag' => true,
                'attachment_ref' => 'Bangkok File reference 1',
                'next_step' => 'Bangkok Next step 1',
                'happened_at' => '2026-12-04 08:15:00'
            ]
        );
        VehicleServiceTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Vehicle Service Tracker diary 2 · Jiwoo Tran Fableloft · Fableloft'],
            [
                'owner_name' => 'Vehicle Service Tracker diary 2 · Jiwoo Tran Fableloft · Fableloft',
                'location_name' => 'Jiwoo Tran Fableloft',
                'closed_flag' => false,
                'attachment_ref' => 'Bangkok File reference 2',
                'next_step' => 'Bangkok Next step 2',
                'happened_at' => '2026-12-05 09:15:00'
            ]
        );
        VehicleServiceTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Vehicle Service Tracker diary 3 · An Nguyen Fableloft · Fableloft'],
            [
                'owner_name' => 'Vehicle Service Tracker diary 3 · An Nguyen Fableloft · Fableloft',
                'location_name' => 'An Nguyen Fableloft',
                'closed_flag' => true,
                'attachment_ref' => 'Bangkok File reference 3',
                'next_step' => 'Bangkok Next step 3',
                'happened_at' => '2026-12-06 10:15:00'
            ]
        );
        VehicleServiceTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Vehicle Service Tracker diary 4 · Riku Tran Fableloft · Fableloft'],
            [
                'owner_name' => 'Vehicle Service Tracker diary 4 · Riku Tran Fableloft · Fableloft',
                'location_name' => 'Riku Tran Fableloft',
                'closed_flag' => false,
                'attachment_ref' => 'Bangkok File reference 4',
                'next_step' => 'Bangkok Next step 4',
                'happened_at' => '2026-12-07 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'vehicle-service-tracker-open'],
            [
                'title' => 'How Fableloft opens Vehicle Service Tracker',
                'excerpt' => 'Vehicle Service Tracker at Fableloft is how a Bangkok garage opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Fableloft in Bangkok runs Vehicle Service Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'vehicle-service-tracker-monday'],
            [
                'title' => 'Vehicle Service Tracker Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Vehicle Service Tracker, then Money · Fableloft, then Diary · Fableloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

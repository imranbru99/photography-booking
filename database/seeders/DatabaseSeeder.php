<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PhotographyBookingRecord;
use App\Models\PhotographyBookingParty;
use App\Models\PhotographyBookingCash;
use App\Models\PhotographyBookingCrew;
use App\Models\PhotographyBookingSupply;
use App\Models\PhotographyBookingDiary;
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
                'name' => 'Quarrydock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000843',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@photography-booking.test'],
            [
                'name' => 'Elena Keller Quarrydock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000008431',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@photography-booking.test'],
            [
                'name' => 'Jonas Lind Quarrydock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000008432',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarrydock',
            'legal_name' => 'Quarrydock Photography Booking',
            'tagline' => 'Photography Booking in Berlin',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '943 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000843',
            'company_email' => 'hello@photography-booking.test',
            'whatsapp' => '4900000843',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'QUAR-0843',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PhotographyBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Photography Booking record 1 · Elena Keller Quarrydock · Quarrydock'],
            [
                'job_title' => 'Photography Booking record 1 · Elena Keller Quarrydock · Quarrydock',
                'booked_for' => '2026-12-07 08:15:00',
                'qty_done' => 35,
                'window_start' => '2026-12-07 08:15:00',
                'tax_amount' => 1657.00,
                'source_name' => 'Elena Keller Quarrydock'
            ]
        );
        PhotographyBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Photography Booking record 2 · Jonas Lind Quarrydock · Quarrydock'],
            [
                'job_title' => 'Photography Booking record 2 · Jonas Lind Quarrydock · Quarrydock',
                'booked_for' => '2026-12-08 09:15:00',
                'qty_done' => 40,
                'window_start' => '2026-12-08 09:15:00',
                'tax_amount' => 1681.00,
                'source_name' => 'Jonas Lind Quarrydock'
            ]
        );
        PhotographyBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Photography Booking record 3 · Ines Keller Quarrydock · Quarrydock'],
            [
                'job_title' => 'Photography Booking record 3 · Ines Keller Quarrydock · Quarrydock',
                'booked_for' => '2026-12-09 10:15:00',
                'qty_done' => 45,
                'window_start' => '2026-12-09 10:15:00',
                'tax_amount' => 1705.00,
                'source_name' => 'Ines Keller Quarrydock'
            ]
        );
        PhotographyBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Photography Booking record 4 · Hugo Lind Quarrydock · Quarrydock'],
            [
                'job_title' => 'Photography Booking record 4 · Hugo Lind Quarrydock · Quarrydock',
                'booked_for' => '2026-12-10 11:15:00',
                'qty_done' => 50,
                'window_start' => '2026-12-10 11:15:00',
                'tax_amount' => 1729.00,
                'source_name' => 'Hugo Lind Quarrydock'
            ]
        );
        PhotographyBookingParty::query()->updateOrCreate(
            ['account_name' => 'Photography Booking party 1 · Greta Keller Quarrydock · Quarrydock'],
            [
                'account_name' => 'Photography Booking party 1 · Greta Keller Quarrydock · Quarrydock',
                'contact_name' => 'Greta Keller Quarrydock',
                'quantity_count' => 35,
                'external_ref' => 'Berlin External reference 1',
                'condition_note' => 'Photography Booking party 1 · Greta Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1668.00 EUR. It belongs on the Accounts · Photography Booking book and is not reused by another application.',
                'renewal_on' => '2026-12-07'
            ]
        );
        PhotographyBookingParty::query()->updateOrCreate(
            ['account_name' => 'Photography Booking party 2 · Luca Lind Quarrydock · Quarrydock'],
            [
                'account_name' => 'Photography Booking party 2 · Luca Lind Quarrydock · Quarrydock',
                'contact_name' => 'Luca Lind Quarrydock',
                'quantity_count' => 40,
                'external_ref' => 'Berlin External reference 2',
                'condition_note' => 'Photography Booking party 2 · Luca Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1692.00 EUR. It belongs on the Accounts · Photography Booking book and is not reused by another application.',
                'renewal_on' => '2026-12-08'
            ]
        );
        PhotographyBookingParty::query()->updateOrCreate(
            ['account_name' => 'Photography Booking party 3 · Freya Keller Quarrydock · Quarrydock'],
            [
                'account_name' => 'Photography Booking party 3 · Freya Keller Quarrydock · Quarrydock',
                'contact_name' => 'Freya Keller Quarrydock',
                'quantity_count' => 45,
                'external_ref' => 'Berlin External reference 3',
                'condition_note' => 'Photography Booking party 3 · Freya Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1716.00 EUR. It belongs on the Accounts · Photography Booking book and is not reused by another application.',
                'renewal_on' => '2026-12-09'
            ]
        );
        PhotographyBookingParty::query()->updateOrCreate(
            ['account_name' => 'Photography Booking party 4 · Mateo Lind Quarrydock · Quarrydock'],
            [
                'account_name' => 'Photography Booking party 4 · Mateo Lind Quarrydock · Quarrydock',
                'contact_name' => 'Mateo Lind Quarrydock',
                'quantity_count' => 50,
                'external_ref' => 'Berlin External reference 4',
                'condition_note' => 'Photography Booking party 4 · Mateo Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1740.00 EUR. It belongs on the Accounts · Photography Booking book and is not reused by another application.',
                'renewal_on' => '2026-12-10'
            ]
        );
        PhotographyBookingCash::query()->updateOrCreate(
            ['reference_code' => 'Photography Booking cash 1 · Clara Keller Quarrydock · Quarrydock'],
            [
                'reference_code' => 'Photography Booking cash 1 · Clara Keller Quarrydock · Quarrydock',
                'chase_on' => '2026-12-07',
                'receipt_sent' => true,
                'approved_flag' => true,
                'due_on' => '2026-12-07',
                'net_amount' => 1679.00
            ]
        );
        PhotographyBookingCash::query()->updateOrCreate(
            ['reference_code' => 'Photography Booking cash 2 · Soren Lind Quarrydock · Quarrydock'],
            [
                'reference_code' => 'Photography Booking cash 2 · Soren Lind Quarrydock · Quarrydock',
                'chase_on' => '2026-12-08',
                'receipt_sent' => false,
                'approved_flag' => false,
                'due_on' => '2026-12-08',
                'net_amount' => 1703.00
            ]
        );
        PhotographyBookingCash::query()->updateOrCreate(
            ['reference_code' => 'Photography Booking cash 3 · Petra Keller Quarrydock · Quarrydock'],
            [
                'reference_code' => 'Photography Booking cash 3 · Petra Keller Quarrydock · Quarrydock',
                'chase_on' => '2026-12-09',
                'receipt_sent' => true,
                'approved_flag' => true,
                'due_on' => '2026-12-09',
                'net_amount' => 1727.00
            ]
        );
        PhotographyBookingCash::query()->updateOrCreate(
            ['reference_code' => 'Photography Booking cash 4 · Nolan Lind Quarrydock · Quarrydock'],
            [
                'reference_code' => 'Photography Booking cash 4 · Nolan Lind Quarrydock · Quarrydock',
                'chase_on' => '2026-12-10',
                'receipt_sent' => false,
                'approved_flag' => false,
                'due_on' => '2026-12-10',
                'net_amount' => 1751.00
            ]
        );
        PhotographyBookingCrew::query()->updateOrCreate(
            ['emergency_name' => 'Photography Booking crew 1 · Elena Keller Quarrydock · Quarrydock'],
            [
                'emergency_name' => 'Photography Booking crew 1 · Elena Keller Quarrydock · Quarrydock',
                'hourly_rate' => 1690.00,
                'hired_on' => '2026-12-07',
                'hours_week' => 35,
                'overtime_ok' => true,
                'crew_note' => 'Photography Booking crew 1 · Elena Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1690.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        PhotographyBookingCrew::query()->updateOrCreate(
            ['emergency_name' => 'Photography Booking crew 2 · Jonas Lind Quarrydock · Quarrydock'],
            [
                'emergency_name' => 'Photography Booking crew 2 · Jonas Lind Quarrydock · Quarrydock',
                'hourly_rate' => 1714.00,
                'hired_on' => '2026-12-08',
                'hours_week' => 40,
                'overtime_ok' => false,
                'crew_note' => 'Photography Booking crew 2 · Jonas Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1714.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        PhotographyBookingCrew::query()->updateOrCreate(
            ['emergency_name' => 'Photography Booking crew 3 · Ines Keller Quarrydock · Quarrydock'],
            [
                'emergency_name' => 'Photography Booking crew 3 · Ines Keller Quarrydock · Quarrydock',
                'hourly_rate' => 1738.00,
                'hired_on' => '2026-12-09',
                'hours_week' => 45,
                'overtime_ok' => true,
                'crew_note' => 'Photography Booking crew 3 · Ines Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1738.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        PhotographyBookingCrew::query()->updateOrCreate(
            ['emergency_name' => 'Photography Booking crew 4 · Hugo Lind Quarrydock · Quarrydock'],
            [
                'emergency_name' => 'Photography Booking crew 4 · Hugo Lind Quarrydock · Quarrydock',
                'hourly_rate' => 1762.00,
                'hired_on' => '2026-12-10',
                'hours_week' => 50,
                'overtime_ok' => false,
                'crew_note' => 'Photography Booking crew 4 · Hugo Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1762.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        PhotographyBookingSupply::query()->updateOrCreate(
            ['tax_number' => 'Photography Booking supply 1 · Greta Keller Quarrydock · Quarrydock'],
            [
                'tax_number' => 'Photography Booking supply 1 · Greta Keller Quarrydock · Quarrydock',
                'currency_code' => 'Berlin Currency 1',
                'pack_qty' => 35,
                'lead_days' => 35,
                'quality_ok' => true,
                'supply_note' => 'Photography Booking supply 1 · Greta Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1701.00 EUR. It belongs on the Suppliers · Photography Booking book and is not reused by another application.'
            ]
        );
        PhotographyBookingSupply::query()->updateOrCreate(
            ['tax_number' => 'Photography Booking supply 2 · Luca Lind Quarrydock · Quarrydock'],
            [
                'tax_number' => 'Photography Booking supply 2 · Luca Lind Quarrydock · Quarrydock',
                'currency_code' => 'Berlin Currency 2',
                'pack_qty' => 40,
                'lead_days' => 40,
                'quality_ok' => false,
                'supply_note' => 'Photography Booking supply 2 · Luca Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1725.00 EUR. It belongs on the Suppliers · Photography Booking book and is not reused by another application.'
            ]
        );
        PhotographyBookingSupply::query()->updateOrCreate(
            ['tax_number' => 'Photography Booking supply 3 · Freya Keller Quarrydock · Quarrydock'],
            [
                'tax_number' => 'Photography Booking supply 3 · Freya Keller Quarrydock · Quarrydock',
                'currency_code' => 'Berlin Currency 3',
                'pack_qty' => 45,
                'lead_days' => 45,
                'quality_ok' => true,
                'supply_note' => 'Photography Booking supply 3 · Freya Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1749.00 EUR. It belongs on the Suppliers · Photography Booking book and is not reused by another application.'
            ]
        );
        PhotographyBookingSupply::query()->updateOrCreate(
            ['tax_number' => 'Photography Booking supply 4 · Mateo Lind Quarrydock · Quarrydock'],
            [
                'tax_number' => 'Photography Booking supply 4 · Mateo Lind Quarrydock · Quarrydock',
                'currency_code' => 'Berlin Currency 4',
                'pack_qty' => 50,
                'lead_days' => 50,
                'quality_ok' => false,
                'supply_note' => 'Photography Booking supply 4 · Mateo Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1773.00 EUR. It belongs on the Suppliers · Photography Booking book and is not reused by another application.'
            ]
        );
        PhotographyBookingDiary::query()->updateOrCreate(
            ['owner_name' => 'Photography Booking diary 1 · Clara Keller Quarrydock · Quarrydock'],
            [
                'owner_name' => 'Photography Booking diary 1 · Clara Keller Quarrydock · Quarrydock',
                'entry_body' => 'Photography Booking diary 1 · Clara Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1712.00 EUR. It belongs on the Diary · Quarrydock book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Clara Keller Quarrydock',
                'attachment_ref' => 'Berlin File reference 1',
                'next_step' => 'Berlin Next step 1'
            ]
        );
        PhotographyBookingDiary::query()->updateOrCreate(
            ['owner_name' => 'Photography Booking diary 2 · Soren Lind Quarrydock · Quarrydock'],
            [
                'owner_name' => 'Photography Booking diary 2 · Soren Lind Quarrydock · Quarrydock',
                'entry_body' => 'Photography Booking diary 2 · Soren Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1736.00 EUR. It belongs on the Diary · Quarrydock book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Soren Lind Quarrydock',
                'attachment_ref' => 'Berlin File reference 2',
                'next_step' => 'Berlin Next step 2'
            ]
        );
        PhotographyBookingDiary::query()->updateOrCreate(
            ['owner_name' => 'Photography Booking diary 3 · Petra Keller Quarrydock · Quarrydock'],
            [
                'owner_name' => 'Photography Booking diary 3 · Petra Keller Quarrydock · Quarrydock',
                'entry_body' => 'Photography Booking diary 3 · Petra Keller Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1760.00 EUR. It belongs on the Diary · Quarrydock book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Petra Keller Quarrydock',
                'attachment_ref' => 'Berlin File reference 3',
                'next_step' => 'Berlin Next step 3'
            ]
        );
        PhotographyBookingDiary::query()->updateOrCreate(
            ['owner_name' => 'Photography Booking diary 4 · Nolan Lind Quarrydock · Quarrydock'],
            [
                'owner_name' => 'Photography Booking diary 4 · Nolan Lind Quarrydock · Quarrydock',
                'entry_body' => 'Photography Booking diary 4 · Nolan Lind Quarrydock · Quarrydock is a local business row for Quarrydock in Berlin, Germany. The amount on this row is 1784.00 EUR. It belongs on the Diary · Quarrydock book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Nolan Lind Quarrydock',
                'attachment_ref' => 'Berlin File reference 4',
                'next_step' => 'Berlin Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'photography-booking-open'],
            [
                'title' => 'How Quarrydock opens Photography Booking',
                'excerpt' => 'Quarrydock keeps Photography Booking on one screen so a local business team in Berlin can see jobs, stock, and cash together.',
                'body' => 'Quarrydock in Berlin runs Photography Booking from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'photography-booking-monday'],
            [
                'title' => 'Photography Booking Monday checklist',
                'category' => 'local business',
                'body' => 'Open Photography Booking, then Money · Quarrydock, then Diary · Quarrydock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

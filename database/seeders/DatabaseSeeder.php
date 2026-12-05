<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Demo Users (Admin, Active Student, Suspended Student)
        $admin = User::create([
            'name' => 'Lab Coordinator (Admin)',
            'nim' => 'ADM001',
            'email' => 'admin@campus.ac.id',
            'phone' => '081234567890',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $student = User::create([
            'name' => 'Budi Santoso',
            'nim' => '220101045',
            'email' => 'budi@student.campus.ac.id',
            'phone' => '081298765432',
            'role' => 'member',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Siti Aminah (Suspended)',
            'nim' => '220101099',
            'email' => 'siti@student.campus.ac.id',
            'phone' => '081311223344',
            'role' => 'member',
            'status' => 'suspended',
            'password' => Hash::make('password'),
        ]);

        // 2. Categories
        $electronics = Category::create([
            'name' => 'Electronics & Microcontroller',
            'slug' => 'electronics-microcontroller',
            'description' => 'Oscilloscopes, Arduino kits, Raspberry Pi, and multimeters.',
        ]);

        $av = Category::create([
            'name' => 'Audio & Visual (UKM Media)',
            'slug' => 'audio-visual',
            'description' => 'DSLR cameras, wireless microphones, tripods, and projectors.',
        ]);

        $networking = Category::create([
            'name' => 'Networking Gear',
            'slug' => 'networking-gear',
            'description' => 'Managed switches, crimping tools, and LAN testers.',
        ]);

        // 3. Equipment Items
        $oscilloscope = Item::create([
            'category_id' => $electronics->id,
            'name' => 'Rigol DS1054Z Digital Oscilloscope',
            'stock' => 4,
            'total_stock' => 5,
            'condition' => 'good',
            'description' => '50MHz 4-channel digital oscilloscope with 4 passive probes.',
        ]);

        $camera = Item::create([
            'category_id' => $av->id,
            'name' => 'Sony Alpha A6400 Mirrorless Kit',
            'stock' => 3,
            'total_stock' => 3,
            'condition' => 'good',
            'description' => 'Includes 16-50mm lens, 2 batteries, charger, and 64GB SD card.',
        ]);

        Item::create([
            'category_id' => $av->id,
            'name' => 'Sennheiser XSW-D Wireless Mic Set',
            'stock' => 6,
            'total_stock' => 6,
            'condition' => 'good',
            'description' => 'Digital portable lavalier set for campus events and seminars.',
        ]);

        Item::create([
            'category_id' => $networking->id,
            'name' => 'Cisco Catalyst 2960 Switch',
            'stock' => 1,
            'total_stock' => 2,
            'condition' => 'needs_repair',
            'description' => '24-port Fast Ethernet switch (Port 24 loose).',
        ]);

        // 4. Announcements & Rules
        Announcement::create([
            'title' => 'Maximum Borrowing Duration / Batas Waktu Peminjaman',
            'content' => 'All lab and UKM equipment must be returned within 5 days. Late returns will result in account suspension.',
            'type' => 'rule',
            'is_active' => true,
        ]);

        Announcement::create([
            'title' => 'Friday Lab Calibration Schedule',
            'content' => 'Electronics Lab closes every Friday at 15:00 WIB for equipment calibration.',
            'type' => 'maintenance',
            'is_active' => true,
        ]);

        // 5. Sample Borrowings
        Borrowing::create([
            'user_id' => $student->id,
            'item_id' => $oscilloscope->id,
            'quantity' => 1,
            'borrow_date' => now()->subDay(),
            'return_date' => now()->addDays(2),
            'status' => 'approved',
            'notes' => 'Embedded Systems practicum assignment',
        ]);

        Borrowing::create([
            'user_id' => $student->id,
            'item_id' => $camera->id,
            'quantity' => 1,
            'borrow_date' => now()->addDay(),
            'return_date' => now()->addDays(3),
            'status' => 'pending',
            'notes' => 'Documentation for Himpunan Seminar',
        ]);
    }
}
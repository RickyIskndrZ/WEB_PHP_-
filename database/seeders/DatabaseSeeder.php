<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Departments
        $departments = [
            ['name' => 'Owner', 'description' => 'Executive Management'],
            ['name' => 'Front Office', 'description' => 'Guest Services & Reservations'],
            ['name' => 'Housekeeping', 'description' => 'Room & Facility Maintenance'],
            ['name' => 'Food & Beverage', 'description' => 'Restaurants & Room Service'],
        ];
        
        foreach ($departments as $dept) {
            DB::table('departments')->insert(array_merge($dept, ['created_at' => $now, 'updated_at' => $now]));
        }

        // 2. Users (One for each role)
        $users = [
            [
                'name' => 'Executive Owner',
                'username' => 'owner',
                'email' => 'owner@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Owner',
                'avatar' => 'https://ui-avatars.com/api/?name=Executive+Owner&background=6366f1&color=fff',
            ],
            [
                'name' => 'Front Desk Manager',
                'username' => 'fo_staff',
                'email' => 'fo@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Front Office',
                'avatar' => 'https://ui-avatars.com/api/?name=Front+Desk&background=3b82f6&color=fff',
            ],
            [
                'name' => 'Head Housekeeper',
                'username' => 'hk_staff',
                'email' => 'hk@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Housekeeping',
                'avatar' => 'https://ui-avatars.com/api/?name=House+Keeper&background=10b981&color=fff',
            ],
            [
                'name' => 'F&B Manager',
                'username' => 'fnb_staff',
                'email' => 'fnb@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Food & Beverage',
                'avatar' => 'https://ui-avatars.com/api/?name=Food+Bev&background=f59e0b&color=fff',
            ],
        ];

        foreach ($users as $index => $user) {
            $userId = DB::table('users')->insertGetId(array_merge($user, ['created_at' => $now, 'updated_at' => $now]));
            
            // Link to Employee
            DB::table('employees')->insert([
                'user_id' => $userId,
                'department_id' => $index + 1, // matches the array order above
                'position' => $user['role'] . ' Staff',
                'hire_date' => $now->subMonths(12)->format('Y-m-d'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 3. Guests
        $guests = [
            ['first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john@example.com', 'phone' => '+1234567890', 'vip_status' => 'Gold'],
            ['first_name' => 'Alice', 'last_name' => 'Smith', 'email' => 'alice@example.com', 'phone' => '+1987654321', 'vip_status' => 'Regular'],
        ];

        foreach ($guests as $guest) {
            DB::table('guests')->insert(array_merge($guest, ['created_at' => $now, 'updated_at' => $now]));
        }

        // 4. Room Types
        $roomTypes = [
            ['name' => 'Standard Room', 'base_price' => 100.00, 'max_occupancy' => 2],
            ['name' => 'Deluxe Room', 'base_price' => 200.00, 'max_occupancy' => 3],
            ['name' => 'Suite Room', 'base_price' => 500.00, 'max_occupancy' => 4],
        ];

        foreach ($roomTypes as $type) {
            DB::table('room_types')->insert(array_merge($type, ['created_at' => $now, 'updated_at' => $now]));
        }

        // 5. Rooms
        $rooms = [
            ['number' => '101', 'floor' => 1, 'room_type_id' => 1, 'status' => 'Occupied'],
            ['number' => '102', 'floor' => 1, 'room_type_id' => 1, 'status' => 'Dirty'],
            ['number' => '103', 'floor' => 1, 'room_type_id' => 1, 'status' => 'Available'],
            ['number' => '201', 'floor' => 2, 'room_type_id' => 2, 'status' => 'Available'],
            ['number' => '202', 'floor' => 2, 'room_type_id' => 2, 'status' => 'Cleaning'],
            ['number' => '301', 'floor' => 3, 'room_type_id' => 3, 'status' => 'Reserved'],
        ];

        foreach ($rooms as $room) {
            DB::table('rooms')->insert(array_merge($room, ['created_at' => $now, 'updated_at' => $now]));
        }

        // 6. Food & Beverage Data
        $outletId = DB::table('fnb_outlets')->insertGetId(['name' => 'Main Restaurant', 'created_at' => $now, 'updated_at' => $now]);
        
        $catMainId = DB::table('menu_categories')->insertGetId(['outlet_id' => $outletId, 'name' => 'Main Course', 'created_at' => $now, 'updated_at' => $now]);
        $catBevId = DB::table('menu_categories')->insertGetId(['outlet_id' => $outletId, 'name' => 'Beverages', 'created_at' => $now, 'updated_at' => $now]);

        DB::table('menu_items')->insert([
            ['category_id' => $catMainId, 'name' => 'Nasi Goreng', 'price' => 15.00, 'cost_price' => 5.00, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $catMainId, 'name' => 'Beef Steak', 'price' => 45.00, 'cost_price' => 15.00, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $catBevId, 'name' => 'Ice Tea', 'price' => 5.00, 'cost_price' => 1.00, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $catBevId, 'name' => 'Coffee', 'price' => 7.00, 'cost_price' => 1.50, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 7. Active Reservation & CheckIn (for Room 101)
        $reservationId = DB::table('reservations')->insertGetId([
            'guest_id' => 1,
            'room_type_id' => 1,
            'room_id' => 1,
            'check_in_date' => $now->format('Y-m-d'),
            'check_out_date' => $now->copy()->addDays(2)->format('Y-m-d'),
            'status' => 'Checked In',
            'total_amount' => 200.00,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('checkins')->insert([
            'reservation_id' => $reservationId,
            'guest_id' => 1,
            'room_id' => 1,
            'checked_in_by_id' => 2,
            'check_in_time' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 8. Housekeeping Tasks
        DB::table('cleaning_tasks')->insert([
            ['room_id' => 2, 'assigned_to_id' => 3, 'status' => 'Pending', 'scheduled_date' => $now->format('Y-m-d'), 'created_at' => $now, 'updated_at' => $now],
            ['room_id' => 5, 'assigned_to_id' => 3, 'status' => 'In Progress', 'scheduled_date' => $now->format('Y-m-d'), 'created_at' => $now, 'updated_at' => $now],
        ]);
        
        // 9. Owner Approvals
        DB::table('approval_requests')->insert([
            ['request_type' => 'Discount', 'requested_by_id' => 2, 'status' => 'Pending', 'approved_by_id' => null, 'amount' => 50.00, 'reason' => 'Guest complaint about noise.', 'responded_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['request_type' => 'Refund', 'requested_by_id' => 4, 'status' => 'Approved', 'approved_by_id' => 1, 'amount' => 20.00, 'reason' => 'Cold food.', 'responded_at' => $now, 'created_at' => $now->copy()->subHours(2), 'updated_at' => $now],
        ]);
    }
}

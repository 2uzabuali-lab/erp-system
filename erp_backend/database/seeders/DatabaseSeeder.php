<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Business;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            'manage_users', 'manage_roles', 'manage_businesses',
            'view_dashboard',
            'manage_departments', 'manage_courses', 'manage_students', 'manage_professors',
            'manage_semesters', 'manage_enrollments', 'manage_schedules',
            'manage_menu', 'manage_tables', 'manage_orders', 'manage_reservations',
            'manage_drivers', 'manage_shipments', 'manage_zones',
            'manage_customers', 'manage_suppliers', 'manage_products', 'manage_sales', 'manage_purchases',
            'manage_warehouses', 'manage_inventory',
            'manage_accounts', 'manage_transactions', 'manage_invoices',
            'manage_employees', 'manage_attendance', 'manage_leaves', 'manage_payroll',
            'manage_contacts', 'manage_deals', 'manage_activities',
            'manage_pos',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions(array_diff($permissions, ['manage_users', 'manage_roles']));

        $employee = Role::firstOrCreate(['name' => 'employee']);
        $employee->syncPermissions(['view_dashboard']);

        $universityAdmin = Role::firstOrCreate(['name' => 'university_admin']);
        $universityAdmin->syncPermissions([
            'view_dashboard', 'manage_departments', 'manage_courses', 'manage_students',
            'manage_professors', 'manage_semesters', 'manage_enrollments', 'manage_schedules',
        ]);

        $restaurantAdmin = Role::firstOrCreate(['name' => 'restaurant_admin']);
        $restaurantAdmin->syncPermissions([
            'view_dashboard', 'manage_menu', 'manage_tables', 'manage_orders', 'manage_reservations',
        ]);

        $deliveryAdmin = Role::firstOrCreate(['name' => 'delivery_admin']);
        $deliveryAdmin->syncPermissions([
            'view_dashboard', 'manage_drivers', 'manage_shipments', 'manage_zones',
        ]);

        // Create Businesses
        $university = Business::firstOrCreate(
            ['name' => 'Al-Noor University'],
            ['type' => 'university', 'email' => 'info@alnoor-uni.edu', 'phone' => '+966500000001',
             'address' => 'Riyadh, Saudi Arabia', 'is_active' => true]
        );

        $restaurant = Business::firstOrCreate(
            ['name' => 'Al-Salam Restaurant'],
            ['type' => 'restaurant', 'email' => 'info@alsalam-rest.com', 'phone' => '+966500000002',
             'address' => 'Jeddah, Saudi Arabia', 'is_active' => true]
        );

        $delivery = Business::firstOrCreate(
            ['name' => 'Fast Delivery Co.'],
            ['type' => 'delivery', 'email' => 'info@fastdelivery.com', 'phone' => '+966500000003',
             'address' => 'Dammam, Saudi Arabia', 'is_active' => true]
        );

        // Create Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@erp.com'],
            ['name' => 'System Admin', 'password' => Hash::make('password'), 'is_active' => true,
             'business_id' => $university->id, 'language' => 'ar']
        );
        $adminUser->assignRole('admin');

        // Create University Manager
        $uniManager = User::firstOrCreate(
            ['email' => 'uni@erp.com'],
            ['name' => 'University Manager', 'password' => Hash::make('password'), 'is_active' => true,
             'business_id' => $university->id, 'language' => 'ar']
        );
        $uniManager->assignRole('university_admin');

        // Create Restaurant Manager
        $restManager = User::firstOrCreate(
            ['email' => 'rest@erp.com'],
            ['name' => 'Restaurant Manager', 'password' => Hash::make('password'), 'is_active' => true,
             'business_id' => $restaurant->id, 'language' => 'ar']
        );
        $restManager->assignRole('restaurant_admin');

        // Create Delivery Manager
        $delManager = User::firstOrCreate(
            ['email' => 'delivery@erp.com'],
            ['name' => 'Delivery Manager', 'password' => Hash::make('password'), 'is_active' => true,
             'business_id' => $delivery->id, 'language' => 'ar']
        );
        $delManager->assignRole('delivery_admin');

        // Seed University Data
        $dept = \App\Models\University\Department::firstOrCreate(
            ['code' => 'CS', 'business_id' => $university->id],
            ['name' => 'Computer Science', 'description' => 'Department of Computer Science']
        );
        \App\Models\University\Department::firstOrCreate(
            ['code' => 'EE', 'business_id' => $university->id],
            ['name' => 'Electrical Engineering', 'description' => 'Department of Electrical Engineering']
        );
        $semester = \App\Models\University\Semester::firstOrCreate(
            ['name' => 'Fall 2026', 'business_id' => $university->id],
            ['start_date' => '2026-09-01', 'end_date' => '2027-01-15', 'is_current' => true]
        );
        \App\Models\University\Course::firstOrCreate(
            ['code' => 'CS101'],
            ['name' => 'Introduction to Programming', 'department_id' => $dept->id,
             'credits' => 3, 'max_students' => 40]
        );
        \App\Models\University\Course::firstOrCreate(
            ['code' => 'CS201'],
            ['name' => 'Data Structures', 'department_id' => $dept->id,
             'credits' => 3, 'max_students' => 35]
        );

        // Seed Restaurant Data
        $cat = \App\Models\Restaurant\MenuCategory::firstOrCreate(
            ['name' => 'Main Dishes', 'business_id' => $restaurant->id],
            ['description' => 'Main course dishes', 'sort_order' => 1]
        );
        $cat2 = \App\Models\Restaurant\MenuCategory::firstOrCreate(
            ['name' => 'Beverages', 'business_id' => $restaurant->id],
            ['description' => 'Drinks and beverages', 'sort_order' => 2]
        );
        \App\Models\Restaurant\MenuItem::firstOrCreate(
            ['name' => 'Grilled Chicken', 'menu_category_id' => $cat->id],
            ['description' => 'Juicy grilled chicken with herbs', 'price' => 45.00, 'is_available' => true]
        );
        \App\Models\Restaurant\MenuItem::firstOrCreate(
            ['name' => 'Lamb Kabsa', 'menu_category_id' => $cat->id],
            ['description' => 'Traditional lamb kabsa with rice', 'price' => 55.00, 'is_available' => true]
        );
        \App\Models\Restaurant\MenuItem::firstOrCreate(
            ['name' => 'Fresh Orange Juice', 'menu_category_id' => $cat2->id],
            ['description' => 'Freshly squeezed orange juice', 'price' => 15.00, 'is_available' => true]
        );
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\Restaurant\Table::firstOrCreate(
                ['number' => "T$i", 'business_id' => $restaurant->id],
                ['seats' => ($i <= 5) ? 4 : 6, 'status' => 'available']
            );
        }

        // Seed Delivery Data
        $zone1 = \App\Models\Delivery\DeliveryZone::firstOrCreate(
            ['name' => 'Downtown', 'business_id' => $delivery->id],
            ['delivery_fee' => 10.00, 'estimated_time' => '30 min']
        );
        \App\Models\Delivery\DeliveryZone::firstOrCreate(
            ['name' => 'Suburbs', 'business_id' => $delivery->id],
            ['delivery_fee' => 20.00, 'estimated_time' => '45 min']
        );
        $driver = \App\Models\Delivery\Driver::firstOrCreate(
            ['user_id' => $delManager->id, 'business_id' => $delivery->id],
            ['vehicle_type' => 'motorcycle', 'vehicle_number' => 'ABC-1234', 'is_available' => true]
        );
        \App\Models\Delivery\Shipment::firstOrCreate(
            ['tracking_number' => 'SHP-DEMO0001', 'business_id' => $delivery->id],
            ['driver_id' => $driver->id, 'delivery_zone_id' => $zone1->id,
             'customer_name' => 'Ahmed Ali', 'customer_phone' => '+966501234567',
             'pickup_address' => '123 Main St', 'delivery_address' => '456 Oak Ave',
             'status' => 'in_transit', 'delivery_fee' => 10.00]
        );

        // Seed Sales Data
        \App\Models\Sales\Customer::firstOrCreate(
            ['name' => 'Mohammed Ali', 'business_id' => $university->id],
            ['email' => 'mohammed@example.com', 'phone' => '+966509876543']
        );
        \App\Models\Sales\Supplier::firstOrCreate(
            ['name' => 'Tech Supplies Ltd', 'business_id' => $university->id],
            ['email' => 'info@techsupplies.com', 'phone' => '+966501112233']
        );
        $category = \App\Models\Sales\ProductCategory::firstOrCreate(
            ['name' => 'Electronics', 'business_id' => $university->id],
        );
        $product = \App\Models\Sales\Product::firstOrCreate(
            ['name' => 'Laptop', 'business_id' => $university->id],
            ['sku' => 'LAP-001', 'price' => 2500.00, 'cost' => 2000.00,
             'product_category_id' => $category->id]
        );
        $warehouse = \App\Models\Inventory\Warehouse::firstOrCreate(
            ['name' => 'Main Warehouse', 'business_id' => $university->id],
            ['location' => 'Industrial Area, Riyadh']
        );
        \App\Models\Inventory\Inventory::firstOrCreate(
            ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
            ['quantity' => 50, 'min_quantity' => 10]
        );

        // Accounting
        \App\Models\Accounting\Account::firstOrCreate(
            ['name' => 'Cash', 'business_id' => $university->id],
            ['type' => 'asset', 'code' => '1001', 'balance' => 100000]
        );
        \App\Models\Accounting\Account::firstOrCreate(
            ['name' => 'Revenue', 'business_id' => $university->id],
            ['type' => 'revenue', 'code' => '4001', 'balance' => 0]
        );

        // CRM
        \App\Models\CRM\Contact::firstOrCreate(
            ['name' => 'Khaled Omar', 'business_id' => $university->id],
            ['email' => 'khaled@example.com', 'phone' => '+966505551234',
             'company' => 'Omar Enterprises', 'status' => 'lead']
        );

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@erp.com / password');
        $this->command->info('University: uni@erp.com / password');
        $this->command->info('Restaurant: rest@erp.com / password');
        $this->command->info('Delivery: delivery@erp.com / password');
    }
}

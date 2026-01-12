<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // // Create Roles
        // $superAdminRole = Role::create(['name' => 'super_admin']);
        // $adminRole = Role::create(['name' => 'admin']);
        // $clientRole = Role::create(['name' => 'client']);

        // // Create Super Admin
        // $superAdmin = User::create([
        //     'name' => 'Super Admin',
        //     'email' => 'superadmin@sentinel.com',
        //     'password' => Hash::make('password'),
        // ]);
        // $superAdmin->assignRole($superAdminRole);

        // // Create Admin
        // $admin = User::create([
        //     'name' => 'System Admin',
        //     'email' => 'admin@sentinel.com',
        //     'password' => Hash::make('password'),
        // ]);
        // $admin->assignRole($adminRole);

        // // Create Client and User
        // $client = Client::create([
        //     'client_name' => 'John Doe',
        //     'email' => 'client@example.com',
        //     'password' => Hash::make('password'),
        //     'mobile' => '1234567890',
        //     'company_name' => 'ABC Corporation',
        // ]);

        // $clientUser = User::create([
        //     'name' => 'John Doe',
        //     'email' => 'client@example.com',
        //     'password' => Hash::make('password'),
        //     'client_id' => $client->id,
        // ]);
        // $clientUser->assignRole($clientRole);

        // Clear existing data
        DB::table('model_has_roles')->delete();
        DB::table('model_has_permissions')->delete();
        DB::table('role_has_permissions')->delete();
        DB::table('roles')->delete();
        DB::table('permissions')->delete();

        // Create Roles
        $superAdminRole = Role::create(['name' => 'super_admin', 'guard_name' => 'web']);
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $clientRole = Role::create(['name' => 'client', 'guard_name' => 'web']);

        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@sentinel.com',
            'password' => Hash::make('password'),
            'client_id' => null,
        ]);
        $superAdmin->assignRole($superAdminRole);

        // Create Admin
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@sentinel.com',
            'password' => Hash::make('password'),
            'client_id' => null,
        ]);
        $admin->assignRole($adminRole);

        // First, check if client exists or create one
        $client = Client::first();
        if (!$client) {
            $client = Client::create([
                'client_name' => 'John Doe Client',
                'email' => 'clientcompany@example.com',
                'password' => Hash::make('password'),
                'mobile' => '1234567890',
                'company_name' => 'ABC Corporation',
            ]);
        }

        // Create Client User
        $clientUser = User::create([
            'name' => 'John Doe',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
            'client_id' => $client->id,
        ]);
        $clientUser->assignRole($clientRole);

        $this->command->info('✅ Roles and Users created successfully!');
        $this->command->info('Super Admin: superadmin@sentinel.com / password');
        $this->command->info('Admin: admin@sentinel.com / password');
        $this->command->info('Client: client@example.com / password');
    }
}

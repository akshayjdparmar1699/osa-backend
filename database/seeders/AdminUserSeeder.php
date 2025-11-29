<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = new Admin();
        $admin->name = env('APP_NAME') . " Admin";
        $admin->email = "jaydipbarad@" . strtolower(env('APP_NAME')) . ".com";
        $admin->password = bcrypt('jaydip@1234');
        $admin->save();
        $admin->syncRoles(Role::findByName('Owner', 'admin'));
    }
}

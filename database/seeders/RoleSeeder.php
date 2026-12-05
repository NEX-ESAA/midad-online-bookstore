<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Melbedran\RolePermession\Models\Role;

class RoleSeeder extends Seeder
{
    /** Three staff roles built from the abilities catalogue in config/role-permession.php. */
    public function run(): void
    {
        $allow = fn (array $abilities) => array_fill_keys($abilities, 'allow');
        $all = array_keys(config('role-permession.abilities'));

        Role::createWithAbilities(['name' => 'مدير المتجر', 'abilities' => $allow($all)]);
        Role::createWithAbilities(['name' => 'موظف المخزون', 'abilities' => $allow([
            'admin.access', 'dashboard.view', 'books.view', 'books.create', 'books.update',
            'categories.view', 'inventory.view', 'inventory.update',
        ])]);
        Role::createWithAbilities(['name' => 'خدمة العملاء', 'abilities' => $allow([
            'admin.access', 'dashboard.view', 'orders.view', 'orders.update',
            'customers.view', 'customers.update', 'reviews.view', 'reviews.moderate',
        ])]);
    }
}

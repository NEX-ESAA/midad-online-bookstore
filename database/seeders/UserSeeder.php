<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Melbedran\RolePermession\Models\Role;

class UserSeeder extends Seeder
{
    public const CUSTOMERS = [
        ['سارة القباني', 'customer@antika.test', 'دمشق', 'المزة', 'شارع الجلاء، بناء 12'],
        ['محمد الكيالي', 'mohammed@example.com', 'حلب', 'الجميلية', 'شارع فيصل، بناء 4'],
        ['ليلى العظم', 'layla@example.com', 'اللاذقية', 'الزراعة', 'شارع الثامن من آذار 18'],
        ['عبدالله الحفّار', 'abdullah@example.com', 'دمشق', 'أبو رمانة', 'شارع المهدي بن بركة 7'],
        ['نور الأتاسي', 'noura@example.com', 'حمص', 'الإنشاءات', 'شارع الحضارة 22'],
        ['أحمد البرازي', 'ahmed@example.com', 'حماة', 'حي الشريعة', 'شارع العلمين 15'],
        ['فاطمة الحاج علي', 'fatimah@example.com', 'إدلب', 'حي القصور', 'شارع الجلاء 3'],
        ['يوسف الخوري', 'yousef@example.com', 'دمشق', 'باب توما', 'حارة الجوّاني 40'],
        ['ريم إسبر', 'reem@example.com', 'طرطوس', 'الكورنيش البحري', 'شارع الثورة 9'],
        ['خالد المدرّس', 'khaled@example.com', 'حلب', 'الفرقان', 'شارع الجامعة 11'],
        ['مريم أبو عساف', 'maryam@example.com', 'السويداء', 'حي المشفى', 'شارع قنوات 5'],
        ['عمر الفرحان', 'omar@example.com', 'دير الزور', 'حي الجورة', 'شارع التكايا 20'],
    ];

    public function run(): void
    {
        // Demo admin: super_admin bypasses every ability check.
        User::create(['name' => 'أحمد حمود', 'email' => 'admin@antika.test', 'phone' => '0930000001', 'password' => 'password'])
            ->forceFill(['super_admin' => true, 'email_verified_at' => now()])->save();

        // Staff accounts that show how roles limit the admin panel.
        $inventory = User::create(['name' => 'هشام - المخزون', 'email' => 'inventory@antika.test', 'phone' => '0930000002', 'password' => 'password']);
        $inventory->roles()->attach(Role::where('name', 'موظف المخزون')->value('id'));
        $support = User::create(['name' => 'دانة - خدمة العملاء', 'email' => 'support@antika.test', 'phone' => '0930000003', 'password' => 'password']);
        $support->roles()->attach(Role::where('name', 'خدمة العملاء')->value('id'));

        foreach (self::CUSTOMERS as $i => [$name, $email, $city, $district, $street]) {
            $user = User::create(['name' => $name, 'email' => $email, 'phone' => '09'.str_pad((string) (31234567 + $i * 1111), 8, '0'), 'password' => 'password']);
            $user->forceFill(['email_verified_at' => now(), 'created_at' => now()->subDays(60 - $i * 3)])->save();
            $user->addresses()->create([
                'label' => 'المنزل', 'recipient' => $name, 'phone' => $user->phone,
                'city' => $city, 'district' => $district, 'street' => $street, 'is_default' => true,
            ]);
        }

        User::where('email', 'customer@antika.test')->first()->addresses()->create([
            'label' => 'الجامعة', 'recipient' => 'سارة القباني', 'phone' => '0931234567',
            'city' => 'دمشق', 'district' => 'المزة', 'street' => 'المدينة الجامعية، الوحدة 3',
        ]);
    }
}

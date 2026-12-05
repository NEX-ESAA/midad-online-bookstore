<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Melbedran\RolePermession\Models\Role;

class UserSeeder extends Seeder
{
    public const CUSTOMERS = [
        ['سارة الأحمد', 'customer@midad.test', 'الرياض', 'حي النخيل', 'شارع الأمير سلطان، مبنى 12'],
        ['محمد العتيبي', 'mohammed@example.com', 'جدة', 'حي الروضة', 'شارع صاري، عمارة 4'],
        ['ليلى حسن', 'layla@example.com', 'الدمام', 'حي الشاطئ', 'طريق الخليج 18'],
        ['عبدالله القحطاني', 'abdullah@example.com', 'الرياض', 'حي الملقا', 'شارع أنس بن مالك 7'],
        ['نورة السبيعي', 'noura@example.com', 'مكة المكرمة', 'حي العزيزية', 'شارع الحج 22'],
        ['أحمد المصري', 'ahmed@example.com', 'المدينة المنورة', 'حي قباء', 'شارع قباء 15'],
        ['فاطمة الزهراني', 'fatimah@example.com', 'أبها', 'حي المنسك', 'شارع الملك فيصل 3'],
        ['يوسف الشمري', 'yousef@example.com', 'حائل', 'حي النقرة', 'طريق المدينة 40'],
        ['ريم الدوسري', 'reem@example.com', 'الخبر', 'حي العقربية', 'شارع الأمير ماجد 9'],
        ['خالد الحربي', 'khaled@example.com', 'بريدة', 'حي الريان', 'شارع عثمان بن عفان 11'],
        ['مريم العلي', 'maryam@example.com', 'الطائف', 'حي الشهداء', 'شارع الجيش 5'],
        ['عمر الفارس', 'omar@example.com', 'تبوك', 'حي المروج', 'شارع الأمير فهد بن سلطان 20'],
    ];

    public function run(): void
    {
        // Demo admin: super_admin bypasses every ability check.
        User::create(['name' => 'مدير مداد', 'email' => 'admin@midad.test', 'phone' => '0500000001', 'password' => 'password'])
            ->forceFill(['super_admin' => true, 'email_verified_at' => now()])->save();

        // Staff accounts that show how roles limit the admin panel.
        $inventory = User::create(['name' => 'هشام - المخزون', 'email' => 'inventory@midad.test', 'phone' => '0500000002', 'password' => 'password']);
        $inventory->roles()->attach(Role::where('name', 'موظف المخزون')->value('id'));
        $support = User::create(['name' => 'دانة - خدمة العملاء', 'email' => 'support@midad.test', 'phone' => '0500000003', 'password' => 'password']);
        $support->roles()->attach(Role::where('name', 'خدمة العملاء')->value('id'));

        foreach (self::CUSTOMERS as $i => [$name, $email, $city, $district, $street]) {
            $user = User::create(['name' => $name, 'email' => $email, 'phone' => '05'.str_pad((string) (51234567 + $i * 1111), 8, '0'), 'password' => 'password']);
            $user->forceFill(['email_verified_at' => now(), 'created_at' => now()->subDays(60 - $i * 3)])->save();
            $user->addresses()->create([
                'label' => 'المنزل', 'recipient' => $name, 'phone' => $user->phone,
                'city' => $city, 'district' => $district, 'street' => $street, 'is_default' => true,
            ]);
        }

        User::where('email', 'customer@midad.test')->first()->addresses()->create([
            'label' => 'الجامعة', 'recipient' => 'سارة الأحمد', 'phone' => '0551234567',
            'city' => 'الرياض', 'district' => 'جامعة الملك سعود', 'street' => 'سكن الطالبات، مبنى 3',
        ]);
    }
}

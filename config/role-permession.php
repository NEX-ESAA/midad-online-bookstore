<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Abilities catalog (code => label)
    |--------------------------------------------------------------------------
    */
    'abilities' => [
        'admin.access' => 'دخول لوحة التحكم',
        'dashboard.view' => 'عرض الإحصائيات',

        'books.view' => 'عرض الكتب',
        'books.create' => 'إضافة كتاب',
        'books.update' => 'تعديل كتاب',
        'books.delete' => 'حذف كتاب',

        'categories.view' => 'عرض التصنيفات',
        'categories.create' => 'إضافة تصنيف',
        'categories.update' => 'تعديل تصنيف',
        'categories.delete' => 'حذف تصنيف',

        'inventory.view' => 'عرض المخزون',
        'inventory.update' => 'تعديل كميات المخزون',

        'orders.view' => 'عرض الطلبات',
        'orders.update' => 'تغيير حالة الطلب',

        'customers.view' => 'عرض العملاء',
        'customers.update' => 'تفعيل وإيقاف حسابات العملاء',

        'reviews.view' => 'عرض المراجعات',
        'reviews.moderate' => 'اعتماد وحذف المراجعات',

        'roles.view' => 'عرض الأدوار',
        'roles.create' => 'إضافة دور',
        'roles.update' => 'تعديل الأدوار وإسنادها',
        'roles.delete' => 'حذف دور',
    ],

    /*
    |--------------------------------------------------------------------------
    | Super-admin column on the user model (null = disabled)
    |--------------------------------------------------------------------------
    */
    'super_admin_column' => 'super_admin',

    'models' => [
        'role' => Melbedran\RolePermession\Models\Role::class,
        'role_ability' => Melbedran\RolePermession\Models\RoleAbility::class,
    ],

    'tables' => [
        'roles' => 'roles',
        'role_abilities' => 'role_abilities',
        'role_user' => 'role_user',
    ],

    'morph' => 'authorizable',

    'register_gates' => true,

    /*
    |--------------------------------------------------------------------------
    | Load package migrations automatically
    |--------------------------------------------------------------------------
    */
    'load_migrations' => true,

    'blade' => [
        'enabled' => true,
        'can' => 'canAbility',
        'cannot' => 'cannotAbility',
        'canAny' => 'canAnyAbility',
        'canAll' => 'canAllAbility',
    ],

    /*
    |--------------------------------------------------------------------------
    | Built-in admin UI (Blade)
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'enabled' => true,
        'prefix' => 'admin/roles',
        'middleware' => ['web', 'auth', 'active', 'can:admin.access'],
        'route_name_prefix' => 'role-permession.',
    ],

];

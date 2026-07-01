<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run Shield Seeder first to create roles/permissions
        $this->call(ShieldSeeder::class);

        // Seed default Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@unidental.com'],
            [
                'name' => 'Uni Dental Admin',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole('super_admin');

        // Seed Staff User (Receptionist)
        $staff = User::updateOrCreate(
            ['email' => 'staff@unidental.com'],
            [
                'name' => 'Uni Dental Staff',
                'password' => bcrypt('password'),
            ]
        );
        $staff->assignRole('receptionist');

        // Seed Mock Patients
        $patients = [
            [
                'name' => 'Nguyễn Văn A',
                'phone' => '0901234567',
                'email' => 'nguyenvana@gmail.com',
                'date_of_birth' => '1990-05-15',
                'gender' => 'male',
                'address' => '123 Lê Lợi, Quận 1, TP. HCM',
                'medical_history' => 'Dị ứng thuốc kháng sinh Penicillin',
                'notes' => 'Răng nhạy cảm, sợ đau.',
            ],
            [
                'name' => 'Trần Thị B',
                'phone' => '0918765432',
                'email' => 'tranthib@gmail.com',
                'date_of_birth' => '1995-10-20',
                'gender' => 'female',
                'address' => '456 Nguyễn Huệ, Quận 1, TP. HCM',
                'medical_history' => 'Huyết áp cao nhẹ',
                'notes' => 'Yêu cầu bác sĩ nữ khám.',
            ],
            [
                'name' => 'Lê Hoàng C',
                'phone' => '0987654321',
                'email' => 'lehoangc@gmail.com',
                'date_of_birth' => '1988-01-30',
                'gender' => 'male',
                'address' => '789 Cách Mạng Tháng 8, Quận Tân Bình, TP. HCM',
                'medical_history' => 'Không có',
                'notes' => 'Đăng ký tư vấn nhổ răng khôn số 8.',
            ],
            [
                'name' => 'Phạm Minh D',
                'phone' => '0933333333',
                'email' => 'phamminhd@gmail.com',
                'date_of_birth' => '2002-12-05',
                'gender' => 'male',
                'address' => '321 Võ Văn Tần, Quận 3, TP. HCM',
                'medical_history' => 'Tiểu đường tuýp 2',
                'notes' => 'Cần tiêm tê liều lượng thích hợp.',
            ],
            [
                'name' => 'Hoàng Anh T',
                'phone' => '0977777777',
                'email' => 'hoanganht@gmail.com',
                'date_of_birth' => '1999-07-22',
                'gender' => 'female',
                'address' => '654 Điện Biên Phủ, Quận Bình Thạnh, TP. HCM',
                'medical_history' => 'Tiền sử hen suyễn',
                'notes' => 'Bọc răng sứ 4 răng cửa.',
            ],
        ];

        foreach ($patients as $patient) {
            \App\Models\Patient::updateOrCreate(
                ['phone' => $patient['phone']],
                $patient
            );
        }

        // Seed dynamic menu items
        \App\Models\MenuItem::updateOrCreate(
            ['url' => '/admin/patients'],
            [
                'label_vi' => 'Quản lý bệnh nhân',
                'label_en' => 'Patients Management',
                'icon' => 'heroicon-o-users',
                'group' => 'Clinic Management',
                'sort' => 1,
                'is_active' => true,
                'permission' => 'view_any_patient',
            ]
        );

        \App\Models\MenuItem::updateOrCreate(
            ['url' => '/admin'],
            [
                'label_vi' => 'Bảng điều khiển',
                'label_en' => 'Dashboard',
                'icon' => 'heroicon-o-home',
                'group' => null,
                'sort' => 0,
                'is_active' => true,
                'permission' => null,
            ]
        );

        \App\Models\MenuItem::updateOrCreate(
            ['url' => '/admin/showcase-items'],
            [
                'label_vi' => 'Filament Showcase',
                'label_en' => 'Filament Showcase',
                'icon' => 'heroicon-o-square-3-stack-3d',
                'group' => 'Demo Components',
                'sort' => 3,
                'is_active' => true,
                'permission' => null,
            ]
        );

        \App\Models\MenuItem::updateOrCreate(
            ['url' => '/admin/menu-items'],
            [
                'label_vi' => 'Cấu hình Menu',
                'label_en' => 'Menu Configuration',
                'icon' => 'heroicon-o-bars-3',
                'group' => 'Demo Components',
                'sort' => 4,
                'is_active' => true,
                'permission' => 'view_any_role',
            ]
        );

        \App\Models\MenuItem::updateOrCreate(
            ['url' => 'https://google.com'],
            [
                'label_vi' => 'Tìm kiếm Google',
                'label_en' => 'Google Search',
                'icon' => 'heroicon-o-globe-alt',
                'group' => 'External Links',
                'sort' => 5,
                'is_active' => true,
                'permission' => 'view_any_role',
            ]
        );

        $this->call(ShowcaseSeeder::class);
    }
}

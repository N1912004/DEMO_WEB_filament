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
        // Seed default Admin User
        User::updateOrCreate(
            ['email' => 'admin@unidental.com'],
            [
                'name' => 'Uni Dental Admin',
                'password' => bcrypt('password'),
            ]
        );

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
    }
}

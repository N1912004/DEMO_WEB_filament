<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShowcaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Nguyễn Hoài An',
                'email' => 'hoaian@gmail.com',
                'phone' => '0901234567',
                'avatar_url' => 'https://unavatar.io/github/hoaian',
                'status' => 'active',
                'role' => 'admin',
                'bio' => 'Senior Laravel Developer & UI Enthusiast. Thích viết code sạch và trải nghiệm người dùng tối giản.',
                'body_markdown' => "### Giới thiệu\nNguyễn Hoài An là lập trình viên chính tại dự án.\n\n* **Kỹ năng**: Laravel, Vue, Tailwind CSS\n* **Kinh nghiệm**: 8 năm",
                'color_hex' => '#10B981', // Emerald
                'is_approved' => true,
                'category' => 'Technology',
                'rating' => 92,
                'budget' => 45000000.00,
                'price' => 1250.00,
                'registered_date' => '2026-01-10',
                'metadata' => ['IP Address' => '192.168.1.1', 'Browser' => 'Chrome macOS', 'OS' => 'macOS Sequoia'],
                'tags' => ['laravel', 'filament', 'backend'],
                'repeater_data' => [
                    ['title' => 'Khóa học Laravel Core', 'duration' => '3 tháng'],
                    ['title' => 'Filament Advanced v3', 'duration' => '1 tháng']
                ],
                'builder_data' => [
                    ['type' => 'text', 'data' => ['content' => 'Chào mừng đến với thư viện component']],
                    ['type' => 'callout', 'data' => ['type' => 'info', 'text' => 'Demo hoàn chỉnh không cần DB logic']]
                ],
                'sort_order' => 1,
            ],
            [
                'name' => 'Lê Minh Tâm',
                'email' => 'minhtam@gmail.com',
                'phone' => '0918765432',
                'avatar_url' => 'https://unavatar.io/github/minhtam',
                'status' => 'pending',
                'role' => 'editor',
                'bio' => 'Chuyên gia thiết kế UI/UX và thiết kế hệ thống thông tin phòng khám y khoa.',
                'body_markdown' => "### Mô tả công việc\n* Thiết kế layout\n* Tối ưu hóa chuyển trang\n* Kiểm thử độ tương thích màn hình di động",
                'color_hex' => '#3B82F6', // Blue
                'is_approved' => false,
                'category' => 'Design',
                'rating' => 78,
                'budget' => 25000000.00,
                'price' => 850.00,
                'registered_date' => '2026-03-22',
                'metadata' => ['IP Address' => '192.168.1.42', 'Browser' => 'Safari iOS', 'OS' => 'iOS 18'],
                'tags' => ['figma', 'design', 'ui-ux'],
                'repeater_data' => [
                    ['title' => 'Figma UI Course', 'duration' => '2 tuần']
                ],
                'builder_data' => [
                    ['type' => 'callout', 'data' => ['type' => 'warning', 'text' => 'Trạng thái đang phê duyệt thiết kế']]
                ],
                'sort_order' => 2,
            ],
            [
                'name' => 'Trần Thu Thảo',
                'email' => 'thuthao@gmail.com',
                'phone' => '0933333333',
                'avatar_url' => 'https://unavatar.io/github/thuthao',
                'status' => 'inactive',
                'role' => 'subscriber',
                'bio' => 'Trưởng bộ phận Marketing nha khoa. Phụ trách lập chiến dịch thương hiệu Uni Dental.',
                'body_markdown' => "### Mục tiêu\n1. Tăng trưởng tiếp cận 200%\n2. Khai trương cơ sở mới vào quý 3/2026",
                'color_hex' => '#EF4444', // Red
                'is_approved' => true,
                'category' => 'Marketing',
                'rating' => 45,
                'budget' => 8900000.00,
                'price' => 350.00,
                'registered_date' => '2026-05-15',
                'metadata' => ['IP Address' => '10.0.0.12', 'Browser' => 'Firefox Windows', 'OS' => 'Windows 11'],
                'tags' => ['marketing', 'seo', 'ads'],
                'repeater_data' => [
                    ['title' => 'Google Ads Seminar', 'duration' => '3 ngày']
                ],
                'builder_data' => [
                    ['type' => 'text', 'data' => ['content' => 'Hoạt động tạm khóa do chuyển đổi thương hiệu']]
                ],
                'sort_order' => 3,
            ]
        ];

        foreach ($items as $item) {
            \App\Models\ShowcaseItem::create($item);
        }
    }
}

import csv
import os

# Define the file path
workspace_dir = "/Users/quocnnghi/Documents/PM_QUANLYNHAKHOA/DEMO_WEB_filament"
file_name = "So_sanh_Filament_vs_Laravel_Truyen_thong.csv"
file_path = os.path.join(workspace_dir, file_name)

# Data to write
data = [
    ["Tính Năng", "Laravel Truyền Thống (Blade + JS)", "Filament PHP (v3)", "Đánh Giá Vượt Trội của Filament"],
    [
        "Tạo danh sách (Table / Grid)", 
        "Viết HTML/CSS Table, viết Controller query, phân trang thủ công, tự code JS cho tìm kiếm/sắp xếp/lọc/ẩn hiện cột.", 
        "Khai báo cột chỉ bằng PHP. Hỗ trợ sẵn Search, Sort, Filter, Column Toggle, Grouping, Reordering, Summaries.", 
        "Tiết kiệm 85% thời gian code. Không cần code JS/CSS hay viết query SQL phức tạp cho danh sách."
    ],
    [
        "Form Nhập liệu (Form Builder)", 
        "Viết code HTML input, tự xử lý lỗi validate (@error), giữ giá trị cũ (old()). Tự code JS cho Multi-step/Wizard, Repeater, RichEditor.", 
        "Khai báo schema PHP. Hỗ trợ sẵn Layout Grid, Section, Tabs, Multi-step Wizard, Repeater, KeyValue, Builder, FileUpload.", 
        "Tự động hóa hoàn toàn UI nhập liệu, validate và lưu trữ. Có sẵn 25+ loại input cao cấp không cần thư viện ngoài."
    ],
    [
        "Trang xem chi tiết (Infolist)", 
        "Tự vẽ view Blade, căn chỉnh CSS hiển thị dữ liệu chi tiết.", 
        "Khai báo Infolist tương tự Form. Hỗ trợ hiển thị Text, Icon, Image, Color, RepeatableEntry trong SlideOver mượt mà.", 
        "Tạo trang chi tiết dạng SlideOver trượt từ cạnh phải chỉ bằng 1 dòng cấu hình mà không cần tạo file view mới."
    ],
    [
        "Phân quyền (Roles & Permissions)", 
        "Viết Gate/Policy thủ công, check @can trong Blade ở từng nút bấm, tự code UI quản lý vai trò.", 
        "Filament Shield tự sinh Policy. Tự động ẩn các nút Sửa/Xóa/Thùng rác hoặc Menu ở mức runtime dựa trên Policy.", 
        "Bảo mật tuyệt đối ở mức lõi. Giao diện tự động thích ứng theo quyền của User đăng nhập mà không cần viết lệnh IF."
    ],
    [
        "Cấu hình Menu Động", 
        "Viết View Composer hoặc Query menu trong AppServiceProvider, tự check quyền thủ công cho từng link menu trong Blade.", 
        "Đăng ký qua Navigation Hook bằng Closure. Tự dịch đa ngôn ngữ VI/EN và check phân quyền động từ cơ sở dữ liệu.", 
        "Menu sidebar tải trực tiếp từ DB, thay đổi lập tức khi Admin cập nhật trên UI mà không cần chạm vào code."
    ],
    [
        "Thống kê & Widget", 
        "Tự cài thư viện JS (Chart.js), viết API Controller trả dữ liệu JSON, tự viết code JS nhận dữ liệu và vẽ đồ thị.", 
        "Thừa kế các class Widget có sẵn. Tự vẽ Chart, Stats Overview (có sparkline đồ thị mini), Custom VIP Widget bằng Blade.", 
        "Tạo Dashboard trực quan cực nhanh. Tự động refresh dữ liệu (polling) không cần viết API hay code Javascript."
    ]
]

# Write CSV with UTF-8 BOM to make it open correctly in Microsoft Excel
with open(file_path, 'w', encoding='utf-8-sig', newline='') as f:
    writer = csv.writer(f, delimiter=';')
    writer.writerows(data)

print(f"File comparison exported successfully to: {file_path}")

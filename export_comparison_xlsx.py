import os
from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side

# Define paths
workspace_dir = "/Users/quocnnghi/Documents/PM_QUANLYNHAKHOA/DEMO_WEB_filament"
file_name = "So_sanh_Filament_vs_Laravel_Truyen_thong.xlsx"
file_path = os.path.join(workspace_dir, file_name)

# Create workbook and sheet
wb = Workbook()
ws = wb.active
ws.title = "So Sánh Filament vs Laravel"

# Grid lines visible
ws.views.sheetView[0].showGridLines = True

# Data definition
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

# Write data
for row in data:
    ws.append(row)

# Formatting Styles
header_fill = PatternFill(start_color="1F4E78", end_color="1F4E78", fill_type="solid") # Dark blue
header_font = Font(name="Segoe UI", size=11, bold=True, color="FFFFFF")
cell_font = Font(name="Segoe UI", size=10, bold=False)
bold_font = Font(name="Segoe UI", size=10, bold=True)

thin_border = Border(
    left=Side(style='thin', color='D9D9D9'),
    right=Side(style='thin', color='D9D9D9'),
    top=Side(style='thin', color='D9D9D9'),
    bottom=Side(style='thin', color='D9D9D9')
)

# Apply formatting
for row_idx, row in enumerate(ws.iter_rows(min_row=1, max_row=len(data), min_col=1, max_col=4), 1):
    for col_idx, cell in enumerate(row, 1):
        cell.border = thin_border
        cell.alignment = Alignment(wrap_text=True, vertical="center")
        
        if row_idx == 1:
            cell.fill = header_fill
            cell.font = header_font
            cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
            ws.row_dimensions[row_idx].height = 28
        else:
            cell.font = cell_font
            ws.row_dimensions[row_idx].height = 60
            if col_idx == 1:
                cell.font = bold_font
                cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
            elif col_idx == 4:
                cell.fill = PatternFill(start_color="F2F5F8", end_color="F2F5F8", fill_type="solid")

# Set manual column widths for beautiful layout
ws.column_dimensions['A'].width = 25
ws.column_dimensions['B'].width = 45
ws.column_dimensions['C'].width = 45
ws.column_dimensions['D'].width = 40

# Save Workbook
wb.save(file_path)
print(f"Excel file created successfully at: {file_path}")

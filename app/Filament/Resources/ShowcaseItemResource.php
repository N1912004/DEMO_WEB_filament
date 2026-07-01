<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShowcaseItemResource\Pages;
use App\Models\ShowcaseItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\Summarizers\Average;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Grouping\Group;

class ShowcaseItemResource extends Resource
{
    protected static ?string $model = ShowcaseItem::class;

    // 1. Navigation Customization
    protected static ?string $navigationIcon = 'heroicon-o-square-3-stack-3d';
    protected static ?string $navigationLabel = 'Filament Showcase';
    protected static ?string $navigationGroup = 'Demo Components';
    protected static ?int $navigationSort = 1;

    // Custom badge to show count of items
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    // 2. Form Builder Showcase ( wizard + tabs + grid + layout + all inputs )
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    // STEP 1: Basic Information & Layouts
                    Forms\Components\Wizard\Step::make('Thông tin Cơ bản & Layout')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Forms\Components\Section::make('Layouts & Text Fields')
                                ->description('Demo Grid, Fieldset, Card, Section và các loại TextInput')
                                ->schema([
                                    Forms\Components\Grid::make(3)
                                        ->schema([
                                            Forms\Components\TextInput::make('name')
                                                ->label('Họ và tên (TextInput)')
                                                ->placeholder('Nhập họ tên...')
                                                ->required()
                                                ->autofocus()
                                                ->helperText('Hỗ trợ autofocus, required, placeholder.'),

                                            Forms\Components\TextInput::make('email')
                                                ->label('Địa chỉ Email (Prefix)')
                                                ->email()
                                                ->prefixIcon('heroicon-m-envelope')
                                                ->helperText('Icon prefix, validate email.'),

                                            Forms\Components\TextInput::make('phone')
                                                ->label('Số điện thoại (Suffix)')
                                                ->tel()
                                                ->suffixIcon('heroicon-m-phone')
                                                ->helperText('Icon suffix, validate số điện thoại.'),
                                        ]),

                                    Forms\Components\Fieldset::make('Bảo mật & Trạng thái (Fieldset)')
                                        ->schema([
                                            Forms\Components\TextInput::make('password')
                                                ->label('Mật khẩu (Password/Revealable)')
                                                ->password()
                                                ->revealable()
                                                ->helperText('Ẩn/hiện mật khẩu.'),

                                            Forms\Components\Placeholder::make('note')
                                                ->label('Ghi chú tĩnh (Placeholder)')
                                                ->content('Đây là một Placeholder component dùng để hiển thị text tĩnh hoặc HTML mô tả trên form.'),
                                        ])
                                        ->columns(2),

                                    Forms\Components\Textarea::make('bio')
                                        ->label('Giới thiệu bản thân (Textarea)')
                                        ->rows(3)
                                        ->maxLength(500)
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // STEP 2: Rich Editors & Date/Time
                    Forms\Components\Wizard\Step::make('Trình soạn thảo & Thời gian')
                        ->icon('heroicon-o-pencil-square')
                        ->schema([
                            Forms\Components\Tabs::make('Editors')
                                ->tabs([
                                    Forms\Components\Tabs\Tab::make('Rich Editor (HTML)')
                                        ->icon('heroicon-o-document-text')
                                        ->schema([
                                            Forms\Components\RichEditor::make('bio_html')
                                                ->label('Trình soạn thảo RichEditor')
                                                ->toolbarButtons([
                                                    'bold', 'italic', 'underline', 'strike',
                                                    'h2', 'h3', 'bulletList', 'orderedList',
                                                    'codeBlock', 'undo', 'redo'
                                                ]),
                                        ]),
                                    Forms\Components\Tabs\Tab::make('Markdown Editor')
                                        ->icon('heroicon-o-code-bracket')
                                        ->schema([
                                            Forms\Components\MarkdownEditor::make('body_markdown')
                                                ->label('Trình soạn thảo MarkdownEditor')
                                                ->placeholder('Viết nội dung định dạng markdown tại đây...'),
                                        ]),
                                ])
                                ->columnSpanFull(),

                            Forms\Components\Section::make('Chọn Ngày & Giờ')
                                ->schema([
                                    Forms\Components\Grid::make(3)
                                        ->schema([
                                            Forms\Components\DatePicker::make('registered_date')
                                                ->label('Ngày đăng ký (DatePicker)')
                                                ->default(now())
                                                ->native(false)
                                                ->displayFormat('d/m/Y'),

                                            Forms\Components\DateTimePicker::make('created_at_demo')
                                                ->label('Ngày & Giờ (DateTimePicker)')
                                                ->native(false)
                                                ->seconds(false),

                                            Forms\Components\TimePicker::make('time_demo')
                                                ->label('Giờ giấc (TimePicker)')
                                                ->native(false),
                                        ]),
                                ]),
                        ]),

                    // STEP 3: Choice Selectors & Files
                    Forms\Components\Wizard\Step::make('Lựa chọn & Tải tệp')
                        ->icon('heroicon-o-check-circle')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Section::make('Các Component Lựa Chọn')
                                        ->schema([
                                            Forms\Components\Select::make('status')
                                                ->label('Trạng thái (Select)')
                                                ->options([
                                                    'active' => 'Hoạt động (Active)',
                                                    'pending' => 'Chờ duyệt (Pending)',
                                                    'inactive' => 'Tạm khóa (Inactive)',
                                                ])
                                                ->native(false)
                                                ->required(),

                                            Forms\Components\Select::make('category')
                                                ->label('Danh mục (MultiSelect)')
                                                ->multiple()
                                                ->options([
                                                    'Technology' => 'Công nghệ',
                                                    'Design' => 'Thiết kế',
                                                    'Marketing' => 'Tiếp thị',
                                                    'Healthcare' => 'Y tế',
                                                ])
                                                ->native(false),

                                            Forms\Components\Radio::make('role')
                                                ->label('Vai trò (Radio)')
                                                ->options([
                                                    'admin' => 'Quản trị viên (Admin)',
                                                    'editor' => 'Biên tập viên (Editor)',
                                                    'subscriber' => 'Độc giả (Subscriber)',
                                                ])
                                                ->inline(),
                                        ]),

                                    Forms\Components\Section::make('Toggles, Checkboxes & Colors')
                                        ->schema([
                                            Forms\Components\Toggle::make('is_approved')
                                                ->label('Phê duyệt trạng thái (Toggle)')
                                                ->onIcon('heroicon-m-check')
                                                ->offIcon('heroicon-m-x-mark')
                                                ->onColor('success')
                                                ->offColor('danger'),

                                            Forms\Components\ToggleButtons::make('toggle_buttons')
                                                ->label('Nút Toggle ngang (ToggleButtons)')
                                                ->options([
                                                    'low' => 'Thấp',
                                                    'medium' => 'Vừa',
                                                    'high' => 'Cao',
                                                ])
                                                ->colors([
                                                    'low' => 'info',
                                                    'medium' => 'warning',
                                                    'high' => 'danger',
                                                ])
                                                ->inline(),

                                            Forms\Components\ColorPicker::make('color_hex')
                                                ->label('Chọn màu sắc (ColorPicker)'),

                                            Forms\Components\TagsInput::make('tags')
                                                ->label('Từ khóa (TagsInput)')
                                                ->placeholder('Nhập từ khóa bấm Enter...'),
                                        ]),
                                ]),

                            Forms\Components\FileUpload::make('avatar_url')
                                ->label('Tải lên ảnh đại diện (FileUpload)')
                                ->image()
                                ->avatar()
                                ->imageEditor()
                                ->circleCropper()
                                ->columnSpanFull(),
                        ]),

                    // STEP 4: Advanced Array Data (Repeater, KeyValue, Builder)
                    Forms\Components\Wizard\Step::make('Dữ liệu dạng Mảng & Builder')
                        ->icon('heroicon-o-square-3-stack-3d')
                        ->schema([
                            Forms\Components\Split::make([
                                Forms\Components\Section::make('Cấu hình Key-Value (KeyValue)')
                                    ->schema([
                                        Forms\Components\KeyValue::make('metadata')
                                            ->label('Cấu hình metadata bổ sung')
                                            ->keyLabel('Thuộc tính (Key)')
                                            ->valueLabel('Giá trị (Value)'),
                                    ]),

                                Forms\Components\Section::make('Dữ liệu lặp (Repeater)')
                                    ->schema([
                                        Forms\Components\Repeater::make('repeater_data')
                                            ->label('Danh sách khóa học (Repeater)')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Tên khóa học')
                                                    ->required(),
                                                Forms\Components\TextInput::make('duration')
                                                    ->label('Thời lượng')
                                                    ->placeholder('Ví dụ: 3 tháng'),
                                            ])
                                            ->columns(2)
                                            ->collapsible(),
                                    ]),
                            ])
                            ->columnSpanFull(),

                            Forms\Components\Section::make('Trình dựng bố cục tùy biến (Builder)')
                                ->schema([
                                    Forms\Components\Builder::make('builder_data')
                                        ->label('Các khối nội dung tùy biến (Builder)')
                                        ->blocks([
                                            Forms\Components\Builder\Block::make('text')
                                                ->label('Khối văn bản')
                                                ->icon('heroicon-o-document-text')
                                                ->schema([
                                                    Forms\Components\Textarea::make('content')
                                                        ->label('Nội dung văn bản')
                                                        ->required(),
                                                ]),
                                            Forms\Components\Builder\Block::make('callout')
                                                ->label('Khối Callout chú ý')
                                                ->icon('heroicon-o-exclamation-triangle')
                                                ->schema([
                                                    Forms\Components\Select::make('type')
                                                        ->label('Loại callout')
                                                        ->options([
                                                            'info' => 'Thông tin',
                                                            'warning' => 'Cảnh báo',
                                                            'danger' => 'Nguy hiểm',
                                                        ])
                                                        ->required(),
                                                    Forms\Components\TextInput::make('text')
                                                        ->label('Thông điệp')
                                                        ->required(),
                                                ])
                                                ->columns(2),
                                        ])
                                        ->collapsible(),
                                ])
                                ->columnSpanFull(),
                        ]),
                ])
                ->columnSpanFull()
                ->submitAction(
                    view('filament.components.wizard-submit-button') // Custom view for preview button
                )
            ]);
    }

    // 3. Table Builder Showcase ( demo all column groups + summarizers + reorder + toggles + search )
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 3.1 Nhóm Image/Avatar
                Tables\Columns\ImageColumn::make('avatar_url')
                    ->label('Ảnh (Avatar)')
                    ->circular()
                    ->defaultImageUrl(fn () => 'https://ui-avatars.com/api/?name=Avatar&color=7F9CF5&background=EBF4FF')
                    ->toggleable(),

                // 3.2 Nhóm Text & Copyable & Description & Tooltip
                Tables\Columns\TextColumn::make('name')
                    ->label('Họ tên (TextColumn)')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Đã sao chép họ tên!')
                    ->tooltip('Nhấp đúp chuột để sao chép')
                    ->description(fn (ShowcaseItem $record): string => "Vai trò: {$record->role}")
                    ->toggleable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email (Link/Copyable)')
                    ->searchable()
                    ->copyable()
                    ->url(fn (ShowcaseItem $record): string => "mailto:{$record->email}")
                    ->icon('heroicon-o-envelope')
                    ->iconColor('primary')
                    ->toggleable(),

                // 3.3 Nhóm Badges & Status (Conditional formatting)
                Tables\Columns\TextColumn::make('status')
                    ->label('Trạng thái (Badge)')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'pending' => 'warning',
                        'inactive' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'active' => 'heroicon-m-check-circle',
                        'pending' => 'heroicon-m-clock',
                        'inactive' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-question-mark-circle',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Hoạt động',
                        'pending' => 'Đang chờ',
                        'inactive' => 'Tạm khóa',
                        default => $state,
                    })
                    ->toggleable(),

                // 3.4 Nhóm Colors & Icons
                Tables\Columns\ColorColumn::make('color_hex')
                    ->label('Màu sắc (ColorColumn)')
                    ->copyable()
                    ->copyMessage('Đã copy mã màu!')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_approved')
                    ->label('Phê duyệt (Icon)')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->toggleable(),

                // 3.5 Nhóm Tiền tệ & Định dạng số + Summaries
                Tables\Columns\TextColumn::make('budget')
                    ->label('Ngân sách (Money)')
                    ->money('VND', locale: 'vi')
                    ->sortable()
                    ->summarize([
                        Sum::make()->label('Tổng ngân sách'),
                        Average::make()->label('Trung bình'),
                    ])
                    ->toggleable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Giá (Prefix/Suffix)')
                    ->prefix('$ ')
                    ->suffix(' USD')
                    ->sortable()
                    ->summarize([
                        Summarizer::make()
                            ->label('Giá thấp nhất')
                            ->using(fn (\Illuminate\Database\Query\Builder $query, string $attribute) => $query->min($attribute)),
                        Summarizer::make()
                            ->label('Giá cao nhất')
                            ->using(fn (\Illuminate\Database\Query\Builder $query, string $attribute) => $query->max($attribute)),
                    ])
                    ->toggleable(),

                // 3.6 Nhóm Inline Editable Columns
                Tables\Columns\ToggleColumn::make('is_approved_toggle')
                    ->label('Duyệt nhanh (ToggleColumn)')
                    ->getStateUsing(fn ($record) => $record->is_approved)
                    ->updateStateUsing(fn ($record, $state) => $record->update(['is_approved' => $state]))
                    ->toggleable(),

                Tables\Columns\CheckboxColumn::make('is_approved_check')
                    ->label('Duyệt nhanh (CheckboxColumn)')
                    ->getStateUsing(fn ($record) => $record->is_approved)
                    ->updateStateUsing(fn ($record, $state) => $record->update(['is_approved' => $state]))
                    ->toggleable(),

                Tables\Columns\TextInputColumn::make('rating')
                    ->label('Đánh giá (TextInputColumn)')
                    ->rules(['integer', 'min:0', 'max:100'])
                    ->toggleable(),

                // 3.7 Nhóm Date/Time
                Tables\Columns\TextColumn::make('registered_date')
                    ->label('Ngày đăng ký')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            // Enable default reordering by drag-and-drop
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            // Enable grouping
            ->groups([
                Group::make('category')
                    ->label('Danh mục'),
                Group::make('status')
                    ->label('Trạng thái'),
            ])
            ->defaultGroup('category')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Lọc theo trạng thái')
                    ->options([
                        'active' => 'Hoạt động',
                        'pending' => 'Đang chờ',
                        'inactive' => 'Tạm khóa',
                    ]),
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Lọc theo Phê duyệt')
                    ->boolean()
                    ->trueLabel('Đã phê duyệt')
                    ->falseLabel('Chưa phê duyệt'),
            ])
            // Actions ( Row Actions / SlideOver / Modal Actions )
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Xem chi tiết (Infolist)')
                        ->color('info')
                        ->icon('heroicon-o-eye')
                        ->slideOver(), // Open details in a slideOver panel!

                    Tables\Actions\EditAction::make()
                        ->label('Chỉnh sửa'),

                    Tables\Actions\DeleteAction::make()
                        ->label('Xóa')
                        ->requiresConfirmation()
                        ->modalHeading('Xóa bản ghi demo')
                        ->modalDescription('Bạn có chắc chắn muốn xóa bản ghi demo này không? Thao tác này sẽ xóa mềm dữ liệu khỏi DB.'),

                    // Custom Action with Custom Modal & Notification
                    Tables\Actions\Action::make('trigger_alert')
                        ->label('Kích hoạt cảnh báo (Custom Action)')
                        ->icon('heroicon-o-bell')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-exclamation-circle')
                        ->modalHeading('Test Notification & Confirmation')
                        ->modalDescription('Bấm nút Xác nhận để hiển thị thông báo góc trên màn hình thành công.')
                        ->action(function () {
                            \Filament\Notifications\Notification::make()
                                ->title('Thông báo Showcase thành công!')
                                ->body('Đã chạy custom action thành công trên Filament v3.')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('bulk_approve')
                        ->label('Duyệt hàng loạt')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->action(fn (\Illuminate\Support\Collection $records) => $records->each->update(['is_approved' => true]))
                        ->after(function () {
                            \Filament\Notifications\Notification::make()
                                ->title('Đã duyệt hàng loạt bản ghi!')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->emptyStateHeading('Không có dữ liệu Showcase')
            ->emptyStateDescription('Vui lòng chạy php artisan db:seed để nạp dữ liệu mẫu')
            ->emptyStateIcon('heroicon-o-circle-stack');
    }

    // 4. Infolist Showcase ( TextEntry, IconEntry, ImageEntry, ColorEntry, Repeatables )
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Tabs::make('Infolist Showcase')
                    ->tabs([
                        Infolists\Components\Tabs\Tab::make('Thông tin Hồ sơ')
                            ->icon('heroicon-o-user-circle')
                            ->schema([
                                Infolists\Components\Section::make('Thông tin cá nhân')
                                    ->schema([
                                        Infolists\Components\Grid::make(3)
                                            ->schema([
                                                Infolists\Components\ImageEntry::make('avatar_url')
                                                    ->label('Ảnh đại diện')
                                                    ->circular()
                                                    ->columnSpan(1),

                                                Infolists\Components\Grid::make(1)
                                                    ->schema([
                                                        Infolists\Components\TextEntry::make('name')
                                                            ->label('Họ và tên')
                                                            ->weight('bold')
                                                            ->size('lg'),
                                                        Infolists\Components\TextEntry::make('email')
                                                            ->label('Địa chỉ Email')
                                                            ->copyable()
                                                            ->icon('heroicon-m-envelope'),
                                                        Infolists\Components\TextEntry::make('phone')
                                                            ->label('Số điện thoại'),
                                                    ])
                                                    ->columnSpan(2),
                                            ]),
                                    ]),

                                Infolists\Components\Section::make('Trạng thái & Màu sắc')
                                    ->schema([
                                        Infolists\Components\Grid::make(3)
                                            ->schema([
                                                Infolists\Components\TextEntry::make('status')
                                                    ->label('Trạng thái (Badge)')
                                                    ->badge()
                                                    ->color(fn (string $state): string => match ($state) {
                                                        'active' => 'success',
                                                        'pending' => 'warning',
                                                        'inactive' => 'danger',
                                                        default => 'gray',
                                                    }),

                                                Infolists\Components\IconEntry::make('is_approved')
                                                    ->label('Trạng thái Phê duyệt')
                                                    ->boolean(),

                                                Infolists\Components\ColorEntry::make('color_hex')
                                                    ->label('Màu sắc được chọn'),
                                            ]),
                                    ]),
                            ]),

                        Infolists\Components\Tabs\Tab::make('Mô tả & Markdown')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Infolists\Components\Section::make('Tiểu sử tóm tắt (TextEntry)')
                                    ->schema([
                                        Infolists\Components\TextEntry::make('bio')
                                            ->label(false),
                                    ]),

                                Infolists\Components\Section::make('Nội dung chi tiết (MarkdownEntry)')
                                    ->schema([
                                        Infolists\Components\TextEntry::make('body_markdown')
                                            ->label(false)
                                            ->markdown(),
                                    ]),
                            ]),

                        Infolists\Components\Tabs\Tab::make('Dữ liệu Mảng & JSON')
                            ->icon('heroicon-o-cpu-chip')
                            ->schema([
                                Infolists\Components\Grid::make(2)
                                    ->schema([
                                        Infolists\Components\Section::make('Metadata cấu hình (JSON)')
                                            ->schema([
                                                Infolists\Components\KeyValueEntry::make('metadata')
                                                    ->label(false),
                                            ]),

                                        Infolists\Components\Section::make('Dữ liệu khóa học (RepeatableEntry)')
                                            ->schema([
                                                Infolists\Components\RepeatableEntry::make('repeater_data')
                                                    ->label(false)
                                                    ->schema([
                                                        Infolists\Components\TextEntry::make('title')
                                                            ->label('Khóa học')
                                                            ->weight('bold'),
                                                        Infolists\Components\TextEntry::make('duration')
                                                            ->label('Thời lượng'),
                                                    ])
                                                    ->columns(2),
                                            ]),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShowcaseItems::route('/'),
            'create' => Pages\CreateShowcaseItem::route('/create'),
            'edit' => Pages\EditShowcaseItem::route('/{record}/edit'),
        ];
    }
}

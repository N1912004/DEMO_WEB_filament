<x-filament-widgets::widget>
    <x-filament::section class="relative overflow-hidden bg-gradient-to-r from-amber-500 to-orange-600 dark:from-amber-600 dark:to-orange-700 text-white rounded-xl shadow-lg border-none p-6">
        <!-- Floating shapes for design aesthetics -->
        <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
        <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full bg-black/10 blur-xl pointer-events-none"></div>

        <div class="flex flex-col gap-y-4 relative z-10">
            <div class="flex items-center gap-x-3">
                <div class="p-2 bg-white/20 rounded-lg backdrop-blur-md">
                    <x-filament::icon
                        icon="heroicon-o-fire"
                        class="w-6 h-6 text-white animate-bounce"
                    />
                </div>
                <div>
                    <h3 class="text-lg font-bold tracking-tight">Custom Widget Showcase</h3>
                    <p class="text-xs text-white/80">Khả năng custom giao diện hoàn toàn tự do</p>
                </div>
            </div>

            <div class="text-sm leading-relaxed text-white/95">
                Đây là một Custom Widget được viết bằng Blade và tích hợp vào Dashboard hoặc các trang danh sách. Bạn có thể sử dụng bất kỳ thư viện CSS, Javascript, Tailwind, Alpine.js hoặc render các biểu đồ đặc thù tại đây!
            </div>

            <div class="flex items-center gap-x-2 mt-2">
                <a
                    href="https://filamentphp.com"
                    target="_blank"
                    class="inline-flex items-center gap-x-1 px-3 py-1.5 bg-white text-orange-700 font-semibold text-xs rounded-lg shadow hover:bg-orange-50 transition-colors cursor-pointer"
                >
                    <span>Tài liệu chính thức</span>
                    <x-filament::icon icon="heroicon-m-arrow-top-right-on-square" class="w-3.5 h-3.5" />
                </a>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

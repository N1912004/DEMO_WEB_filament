<?php

namespace App\Providers\Filament;

use App\Http\Middleware\SetLocale;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;

use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Schema;
use App\Models\MenuItem;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $dynamicNavigationItems = [];
        if (app()->bound('db') && Schema::hasTable('menu_items')) {
            try {
                $menuItems = MenuItem::where('is_active', true)->orderBy('sort')->get();
                foreach ($menuItems as $item) {
                    $dynamicNavigationItems[] = NavigationItem::make(fn () => app()->getLocale() === 'vi' ? $item->label_vi : $item->label_en)
                        ->url($item->url)
                        ->icon($item->icon)
                        ->group(fn () => $item->group ? (app()->getLocale() === 'vi' ? ($item->group === 'Clinic Management' ? 'Quản lý phòng khám' : ($item->group === 'External Links' ? 'Liên kết ngoài' : $item->group)) : $item->group) : null)
                        ->sort($item->sort)
                        ->visible(fn () => blank($item->permission) || auth()->user()?->can($item->permission));
                }
            } catch (\Exception $e) {
                // Prevent crash if DB is not ready
            }
        }

        return $panel
            ->navigationItems($dynamicNavigationItems)
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('filament.components.locale-switcher'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SetLocale::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}


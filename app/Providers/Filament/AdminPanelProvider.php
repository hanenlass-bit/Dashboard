<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->globalSearch(false)
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->userMenuItems([
                'account_name' => MenuItem::make()
                    ->label(fn () => auth()->user()?->name ?? 'User')
                    ->icon('heroicon-o-user')
                    ->url('#'),

                'account_email' => MenuItem::make()
                    ->label(fn () => auth()->user()?->email ?? '-')
                    ->icon('heroicon-o-envelope')
                    ->url('#'),

                'account_role' => MenuItem::make()
                    ->label(function () {
                        $role = auth()->user()?->getRoleNames()->first();

                        return match ($role) {
                            'admin' => 'Admin',
                            'managing_director' => 'Managing Director',
                            'developer' => 'Developer',
                            'project_manager' => 'Project Manager',
                            'viewer' => 'Viewer',
                            default => 'User',
                        };
                    })
                    ->icon('heroicon-o-identification')
                    ->url('#'),

                'profile' => MenuItem::make()
                    ->label('Profile Settings')
                    ->url(fn (): string => \App\Filament\Pages\ProfileSettings::getUrl())
                    ->icon('heroicon-o-cog-6-tooth'),

                'logout' => MenuItem::make()
                    ->label('Sign out')
                    ->icon('heroicon-o-arrow-left-on-rectangle'),
            ])
            ->brandName('')
            ->brandLogo(asset('images/logo-dark.svg'))
            ->darkModeBrandLogo(asset('images/logo-light.svg'))
            ->favicon(asset('images/favicon.ico'))
            ->brandLogoHeight('2rem')
            ->colors([
                'primary' => Color::Slate,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                function (): string {
                    $theme = Auth::check() ? (Auth::user()->theme ?? 'system') : 'system';

                    return <<<HTML
<script>
    (function () {
        const theme = '{$theme}';
        const root = document.documentElement;

        localStorage.setItem('theme', theme);

        if (theme === 'dark') {
            root.classList.add('dark');
        } else if (theme === 'light') {
            root.classList.remove('dark');
        } else {
            if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                root.classList.add('dark');
            } else {
                root.classList.remove('dark');
            }
        }
    })();
</script>
HTML;
                }
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => <<<HTML
<style>
    .fi-user-menu .fi-dropdown-list-item:nth-child(-n+3),
    .fi-user-menu .fi-dropdown-list-item:nth-child(-n+3) a,
    .fi-user-menu .fi-dropdown-list-item:nth-child(-n+3) button {
        pointer-events: none !important;
        cursor: default !important;
    }

    .fi-user-menu .fi-dropdown-list-item:nth-child(-n+3) a:hover,
    .fi-user-menu .fi-dropdown-list-item:nth-child(-n+3) button:hover {
        background: transparent !important;
    }

    .fi-user-menu .fi-dropdown-list-item:nth-child(4) {
        border-top: 1px solid rgba(156, 163, 175, 0.25);
        margin-top: 0.35rem;
        padding-top: 0.35rem;
    }
</style>
HTML
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \Filament\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \Filament\Widgets\AccountWidget::class,
                \App\Filament\Widgets\ProjectStats::class,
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
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
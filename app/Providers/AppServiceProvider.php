<?php

namespace App\Providers;

use App\Listeners\RecordAdminAccess;
use App\Services\CompanyService;
use App\Services\NavigationService;
use App\Services\PageContentService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Satu instance per permintaan: isi halaman Umum dibaca navbar, footer, dan CTA tanpa query berulang.
        $this->app->singleton(PageContentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Hanya panel admin yang memakai paginasi; tampilannya mengikuti tema admin.
        Paginator::defaultView('pagination.admin');
        Paginator::defaultSimpleView('pagination.admin');

        // Riwayat aktivitas mencatat masuk dan keluar admin.
        Event::listen(Login::class, [RecordAdminAccess::class, 'login']);
        Event::listen(Logout::class, [RecordAdminAccess::class, 'logout']);

        // Logo perusahaan (bisa diganti admin) untuk logo dan favicon di halaman publik, login, dan admin.
        View::composer(['components.ui.application-logo', 'components.ui.favicon'], function ($view): void {
            $view->with('logoUrl', app(PageContentService::class)->resolve('general')->image('logo'));
        });

        // Data terstruktur perusahaan (JSON-LD) untuk mesin pencari.
        View::composer('components.web.organization-schema', function ($view): void {
            $view->with('schema', app(CompanyService::class)->organizationSchema());
        });

        // Data bersama untuk layout dan halaman publik, dibaca lewat Service (bukan config langsung di view).
        View::composer(['layouts.public', 'web.*'], function ($view): void {
            $route = request()->route();

            $view->with([
                'company' => app(CompanyService::class)->profile(),
                'general' => app(PageContentService::class)->resolve('general'),
                'menu' => app(NavigationService::class)->menu($route?->getName(), $route?->parameter('category')),
            ]);
        });
    }
}

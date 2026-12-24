<?php

namespace App\Providers;

use App\Models\Mandala;
use App\Models\Notifikasi;
use App\Models\Volunteer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('partials.paginasi');

        View::composer(['dashboard-pengurus', 'pengurus.*'], function (ViewInstance $view): void {
            if (session('auth_role') !== 'mandala' || ! session('auth_id')) {
                return;
            }

            $mandala = Mandala::query()->find(session('auth_id'));
            $view->with([
                'headerProfile' => $mandala,
                'headerNotifications' => Notifikasi::query()
                    ->where('Penerima_Tipe', 'mandala')
                    ->where('Penerima_ID', session('auth_id'))
                    ->latest('created_at')
                    ->limit(5)
                    ->get(),
                'headerUnreadCount' => Notifikasi::query()
                    ->where('Penerima_Tipe', 'mandala')
                    ->where('Penerima_ID', session('auth_id'))
                    ->whereNull('Dibaca_Pada')
                    ->count(),
            ]);
        });

        View::composer(['dashboard', 'volunteer.*'], function (ViewInstance $view): void {
            if (session('auth_role') !== 'volunteer' || ! session('auth_id')) {
                return;
            }

            $volunteer = Volunteer::query()->find(session('auth_id'));
            $view->with([
                'headerProfile' => $volunteer,
                'headerNotifications' => Notifikasi::query()
                    ->where('Penerima_Tipe', 'volunteer')
                    ->where('Penerima_ID', session('auth_id'))
                    ->latest('created_at')
                    ->limit(5)
                    ->get(),
                'headerUnreadCount' => Notifikasi::query()
                    ->where('Penerima_Tipe', 'volunteer')
                    ->where('Penerima_ID', session('auth_id'))
                    ->whereNull('Dibaca_Pada')
                    ->count(),
            ]);
        });
    }
}

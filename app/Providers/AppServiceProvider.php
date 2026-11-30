<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Paksa HTTPS di production / InfinityFree jika request atau URL menggunakan HTTPS
        if (config('app.env') === 'production' || str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $unreadCount = Notification::where('user_id', $user->id)
                    ->where('is_read', false)
                    ->count();

                $headerNotifications = Notification::where('user_id', $user->id)
                    ->latest()
                    ->take(5)
                    ->get();

                $view->with('unreadNotificationsCount', $unreadCount)
                     ->with('headerNotifications', $headerNotifications);
            } else {
                $view->with('unreadNotificationsCount', 0)
                     ->with('headerNotifications', collect());
            }
        });
    }
}

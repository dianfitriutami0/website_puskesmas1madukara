<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Jalankan hanya pada halaman publik (bukan halaman admin atau console)
        if (!app()->runningInConsole() && !request()->is('admin*')) {
            $now = Carbon::now('Asia/Jakarta');
            $todayKey = 'visitors_day_' . $now->format('Y-m-d');
            $yesterdayKey = 'visitors_day_' . $now->copy()->subDay()->format('Y-m-d');
            $monthKey = 'visitors_month_' . $now->format('Y-m');
            $totalKey = 'visitors_total';

            // Cek IP pengunjung agar refresh berkali-kali dalam 1 jam tidak dihitung ganda
            $visitorSessionKey = 'visited_' . md5(request()->ip() . $now->format('Y-m-d-H'));

            if (!Cache::has($visitorSessionKey)) {
                Cache::put($visitorSessionKey, true, now()->addHour());

                Cache::put($todayKey, Cache::get($todayKey, 0) + 1, now()->addDays(3));
                Cache::put($monthKey, Cache::get($monthKey, 0) + 1, now()->addDays(35));
                Cache::forever($totalKey, Cache::get($totalKey, 0) + 1);
            }

            // Kirim data statistik ke footer
            View::composer('partials.public-footer', function ($view) use ($todayKey, $yesterdayKey, $monthKey, $totalKey) {
                $view->with('visitorStats', [
                    'today'     => Cache::get($todayKey, 1),
                    'yesterday' => Cache::get($yesterdayKey, 0),
                    'month'     => Cache::get($monthKey, 1),
                    'total'     => Cache::get($totalKey, 1),
                ]);
            });
        }
    }
}
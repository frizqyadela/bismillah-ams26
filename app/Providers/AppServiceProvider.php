<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function boot(): void
    {
        if (!app()->runningInConsole()) {
            \App\Models\FasePeriode::where('tanggal_tutup', '<', now())
                                ->where('status', '!=', 'selesai')
                                ->update(['status' => 'selesai']);

            \App\Models\FasePeriode::where('tanggal_buka', '<=', now())
                                ->where('tanggal_tutup', '>=', now())
                                ->where('status', '!=', 'aktif')
                                ->update(['status' => 'aktif']);
        }
    }
}

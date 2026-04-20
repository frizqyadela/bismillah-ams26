<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    
    public function boot(): void
    {
        if (!app()->runningInConsole()) {
            
            if (!cache()->has('fase_updated_today')) {
                
                \App\Models\FasePeriode::where('tanggal_tutup', '<', now())
                                        ->where('status', '!=', 'selesai')
                                        ->update(['status' => 'selesai']);

                \App\Models\FasePeriode::where('tanggal_buka', '<=', now())
                                        ->where('tanggal_tutup', '>=', now())
                                        ->where('status', '!=', 'aktif')
                                        ->update(['status' => 'aktif']);

                cache()->put('fase_updated_today', true, now()->endOfDay());
            }
        }
    }
}

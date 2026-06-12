<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Barang;
use App\Observers\BarangObserver;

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
        // Register observers
        Barang::observe(BarangObserver::class);

        view()->composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $count = \App\Models\Peminjaman::where('status', 'dipinjam')
                    ->when(auth()->user()->role !== 'admin', function($q) {
                        return $q->where('user_id', auth()->id());
                    })
                    ->count();
                $view->with('borrowed_count', $count);
            }
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Services\KomisiService;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::share('balanceAmount', function () {
            if (Auth::check()) {
                return Auth::user()->balanceAmount;
            }
            return null;
        });

        View::composer('*', function ($view) {

            $saldoKomisi = 0;

            if (Auth::check() && Auth::user()->hasRole('agent')) {
                $saldoKomisi = app(KomisiService::class)->saldoTersedia(Auth::id());
            }

            $view->with('saldoKomisi', $saldoKomisi);
        });
    }

    public function register()
    {
        //
    }
}
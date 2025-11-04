<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ExceptionServiceProvider extends ServiceProvider
{
    public function register()
    {
        // ❌ MENYETOP Laravel dari memakai ExceptionRenderer modern
        $this->app->bind(
            \Illuminate\Foundation\Exceptions\ExceptionRenderer::class,
            function () {
                return null;
            }
        );
    }

    public function boot()
    {
        //
    }
}

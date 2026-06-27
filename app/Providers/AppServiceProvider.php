<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // Blade directive untuk format Rupiah konsisten (tunda hingga compiler tersedia)
        $registerRupiah = function () {
            Blade::directive('rupiah', function ($expression) {
                return "<?php echo 'Rp ' . number_format((float)($expression), 2, ',', '.'); ?>";
            });
        };
        if ($this->app->bound('blade.compiler')) {
            $registerRupiah();
        } else {
            $this->app->afterResolving('blade.compiler', $registerRupiah);
        }

    }
}

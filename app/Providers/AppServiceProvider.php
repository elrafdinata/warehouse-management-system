<?php

namespace App\Providers;

use App\Helpers\WmsHelper;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Super admin bypass
        Gate::before(function ($user, $ability) {
            return $user->hasRole('administrator') ? true : null;
        });

        // Blade directive: @canSeeValues ... @endCanSeeValues
        Blade::if('canSeeValues', function () {
            return WmsHelper::canSeeValues();
        });

        // Blade directive: @values($number) → format atau sembunyikan
        Blade::directive('values', function ($expression) {
            return "<?php echo App\Helpers\WmsHelper::formatValue($expression); ?>";
        });

        Blade::directive('price', function ($expression) {
            return "<?php echo App\Helpers\WmsHelper::formatPrice($expression); ?>";
        });
    }
}

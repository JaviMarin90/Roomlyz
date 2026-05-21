<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Forzar HTTPS en producción
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Directiva @nonce para inyectar el nonce CSP en <script> y <style>
        Blade::directive('nonce', function () {
            return '<?php echo "nonce=\"".app(\'csp_nonce\')."\""; ?>';
        });
    }
}

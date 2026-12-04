<?php

namespace App\Providers;

use App\Http\Controllers\Testing\EndToEndController;
use Carbon\CarbonImmutable;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Mime\Address;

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
        $this->configureDefaults();

        if ($this->app->environment('e2e')) {
            $this->configureEndToEndTesting();
        }
    }

    /**
     * Expose the Playwright helper routes and record every sent email so tests can follow links in them.
     */
    protected function configureEndToEndTesting(): void
    {
        Route::middleware('web')->group(base_path('routes/e2e.php'));

        Event::listen(function (MessageSent $event): void {
            File::append(EndToEndController::mailLogPath(), json_encode([
                'to' => array_map(fn (Address $address) => mb_strtolower($address->getAddress()), $event->message->getTo()),
                'subject' => $event->message->getSubject(),
                'html' => $event->message->getHtmlBody(),
            ]).PHP_EOL);
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}

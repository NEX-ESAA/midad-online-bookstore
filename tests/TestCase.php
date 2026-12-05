<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\SetRequestForConsole;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Request;

abstract class TestCase extends BaseTestCase
{
    /** Locale the app boots with; Multira registers the routes under this prefix. */
    protected string $locale = 'ar';

    /** Every test starts from the demo data (seeded once, then each test runs in a rolled-back transaction). */
    protected bool $seed = true;

    /**
     * Multira reads the locale from the first URL segment while routes are registered,
     * so boot the test app on a "/{locale}" request. Then route('home') gives "/ar".
     */
    public function createApplication()
    {
        $app = require Application::inferBasePath().'/bootstrap/app.php';
        $app->afterBootstrapping(SetRequestForConsole::class, function ($app) {
            $app->instance('request', Request::create(config('app.url').'/'.$this->locale));
        });
        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}

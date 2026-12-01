<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Modules\CmsFrontend\Support\Weather;
use Tests\TestCase;

/** Header temperature (Support\Weather): no database, the Open-Meteo call is faked. */
final class WeatherTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array', 'cmsfrontend.weather' => [
            'enabled' => true, 'label' => 'Cần Thơ', 'latitude' => 10.0341, 'longitude' => 105.7882, 'cache_minutes' => 30,
        ]]);
        Cache::flush();
    }

    public function test_rounded_temperature_is_returned_and_cached(): void
    {
        Http::fake(['api.open-meteo.com/*' => Http::response(['current' => ['temperature_2m' => 29.6]])]);

        $this->assertSame(['label' => 'Cần Thơ', 'temperature' => 30], Weather::current());
        $this->assertSame(['label' => 'Cần Thơ', 'temperature' => 30], Weather::current());
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => str_contains($request->url(), 'latitude=10.0341') && str_contains($request->url(), 'current=temperature_2m'));
    }

    public function test_failure_hides_the_temperature_and_is_not_retried_on_every_request(): void
    {
        Http::fake(['api.open-meteo.com/*' => Http::response('down', 503)]);

        $this->assertNull(Weather::current());
        $this->assertNull(Weather::current());
        Http::assertSentCount(1);
    }

    public function test_disabled_makes_no_call(): void
    {
        config(['cmsfrontend.weather.enabled' => false]);
        Http::fake();

        $this->assertNull(Weather::current());
        Http::assertNothingSent();
    }
}

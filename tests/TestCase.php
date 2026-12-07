<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Routes are registered with a language prefix (/ar, /en) decided when the app boots.
     * Tests boot in English; call inLocale('ar') at the very start of a test to use Arabic
     * (before seeding, since the app and its database transaction are rebuilt).
     */
    protected function setUp(): void
    {
        $this->setRoutingLocale('en');

        parent::setUp();
    }

    protected function inLocale(string $locale): static
    {
        $this->setRoutingLocale($locale);
        $this->refreshApplication();
        $this->setUpTraits();

        return $this;
    }

    private function setRoutingLocale(string $locale): void
    {
        putenv("ROUTING_LOCALE={$locale}");
        $_ENV['ROUTING_LOCALE'] = $_SERVER['ROUTING_LOCALE'] = $locale;
    }
}

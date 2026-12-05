<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Boots the app on the /en prefix to check the English side. */
class LocaleTest extends TestCase
{
    use RefreshDatabase;

    protected string $locale = 'en';

    public function test_english_pages_are_ltr_and_translate_categories(): void
    {
        $this->get('/en')->assertOk()->assertSee('dir="ltr"', false)->assertSee('Computer Science')->assertSee('Bestsellers');
        $this->get('/en/categories/medicine')->assertOk()->assertSee('Medicine');
    }
}

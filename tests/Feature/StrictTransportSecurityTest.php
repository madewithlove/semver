<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

final class StrictTransportSecurityTest extends TestCase
{
    public function test_responses_tell_browsers_to_stick_to_https(): void
    {
        Route::get('/header-test', fn () => 'ok');

        $this->get('/header-test')
            ->assertOk()
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

final class SecurityHeadersTest extends TestCase
{
    public function test_responses_send_the_security_headers(): void
    {
        Route::get('/header-test', fn () => 'ok');

        $this->get('/header-test')
            ->assertOk()
            ->assertHeader('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'self'");
    }

    public function test_a_response_keeps_its_own_policy(): void
    {
        Route::get('/header-test', fn () => response('ok')->header('Content-Security-Policy', "default-src 'none'"));

        $this->get('/header-test')->assertHeader('Content-Security-Policy', "default-src 'none'");
    }
}

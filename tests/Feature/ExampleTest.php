<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_every_tool_page_loads(): void
    {
        foreach (['qr-generator', 'json-formatter', 'password-generator', 'base64-encoder', 'hash-generator', 'text-case-converter', 'sitemap-generator', 'url-encoder'] as $tool) {
            $this->get("/tools/{$tool}")->assertOk();
        }
    }

    public function test_cache_clearing_page_is_gone(): void
    {
        $this->get('/clear-cache-deploy')->assertNotFound();
    }
}

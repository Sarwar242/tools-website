<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ToolUsage;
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

    public function test_every_browser_tool_is_counted(): void
    {
        foreach (ToolUsage::BROWSER_TOOLS as $tool) {
            $this->get('/tools/' . str_replace('_', '-', $tool))->assertSee("countToolUse?.('{$tool}')", false);
            $this->postJson('/api/v1/usage', ['tool' => $tool])->assertNoContent();
        }
        $this->assertSame(count(ToolUsage::BROWSER_TOOLS), ToolUsage::count());

        // Same visitor every time, so one user
        $this->get('/tools')->assertViewHas('stats', fn ($stats) => $stats['total_usage'] === 6 && $stats['monthly_users'] === 1);
    }

    public function test_unknown_tools_are_not_counted(): void
    {
        $this->postJson('/api/v1/usage', ['tool' => 'made_up'])->assertUnprocessable();
        $this->assertSame(0, ToolUsage::count());
    }

    public function test_qr_and_hash_still_count_with_a_very_long_browser_name(): void
    {
        $agent = ['User-Agent' => str_repeat('x', 400)];
        $this->postJson('/tools/qr-generator', ['data' => 'hello'], $agent)->assertOk();
        $this->postJson('/api/v1/hash', ['input' => 'hello'], $agent)->assertOk();
        $this->assertSame([255, 255], ToolUsage::all()->map(fn ($use) => strlen($use->user_agent))->all());
    }

    public function test_a_failed_count_does_not_break_the_tool(): void
    {
        \Illuminate\Support\Facades\Schema::drop('tool_usage');
        $this->postJson('/tools/qr-generator', ['data' => 'hello'])->assertOk()->assertJson(['success' => true]);
    }

    public function test_cache_clearing_page_is_gone(): void
    {
        $this->get('/clear-cache-deploy')->assertNotFound();
    }

    public function test_ad_positions_show_no_placeholder_box(): void
    {
        foreach ([false, true] as $enabled) {
            config(['services.adsense.enabled' => $enabled]);
            foreach (['/tools', '/tools/json-formatter', '/tools/qr-generator'] as $page) {
                $html = $this->get($page)->assertOk()->assertDontSee('Advertisement Space')->getContent();
                $this->assertSame($enabled, str_contains($html, 'class="ad-space"'));
            }
        }
    }
}

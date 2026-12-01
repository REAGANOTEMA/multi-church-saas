<?php

namespace Tests\Feature;

use App\Models\Church;
use App\Models\Event;
use App\Models\Sermon;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class EmbedWidgetTest extends TestCase
{
    use RefreshDatabase;

    protected function makeChurch(): Church
    {
        $church = Church::create([
            'name' => 'Embed Church',
            'slug' => 'embed-church-'.Str::lower(Str::random(6)),
            'email' => 'embed@example.test',
            'status' => 'active',
            'verified_at' => now(),
            'currency' => 'UGX',
        ]);
        $plan = SubscriptionPlan::create(['name' => 'Test', 'slug' => 'test-'.Str::lower(Str::random(6)), 'price' => 0, 'currency' => 'UGX', 'interval' => 'monthly', 'is_active' => true]);
        Subscription::create(['church_id' => $church->id, 'plan_id' => $plan->id, 'status' => 'active', 'starts_at' => now()->subDay(), 'ends_at' => now()->addMonth()]);
        return $church;
    }

    public function test_embed_giving_widget_renders_with_frame_headers(): void
    {
        $church = $this->makeChurch();
        $response = $this->get(route('embed.giving', $church));
        $response->assertOk();
        $response->assertSee('Give');
        $response->assertSee('embed_token');
        $this->assertStringNotContainsString('SAMEORIGIN', (string) $response->headers->get('X-Frame-Options'));
        $this->assertStringContainsString('*', (string) $response->headers->get('Content-Security-Policy'));
    }

    public function test_embed_sermons_and_events_render_discoverable_content(): void
    {
        $church = $this->makeChurch();
        Sermon::withoutGlobalScopes()->create(['church_id' => $church->id, 'title' => 'Embedded Sermon', 'slug' => 'embedded-sermon', 'status' => 'published', 'published_at' => now()->subDay()]);
        Event::withoutGlobalScopes()->create(['church_id' => $church->id, 'title' => 'Embedded Event', 'slug' => 'embedded-event', 'status' => 'published', 'starts_at' => now()->addDay(), 'is_online' => true, 'currency' => 'UGX']);

        $this->get(route('embed.sermons', $church))->assertOk()->assertSee('Embedded Sermon');
        $this->get(route('embed.events', $church))->assertOk()->assertSee('Embedded Event');
    }

    public function test_embed_script_returns_js_loader(): void
    {
        $church = $this->makeChurch();
        $response = $this->get(route('embed.script', $church));
        $response->assertOk();
        $this->assertStringContainsString('application/javascript', $response->headers->get('Content-Type'));
        $response->assertSee('iframe', false);
        $response->assertSee('/embed/'.$church->slug, false);
    }
}

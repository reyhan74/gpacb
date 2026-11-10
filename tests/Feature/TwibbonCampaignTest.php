<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TwibbonCampaignTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_campaign_discovery_and_detail_are_available(): void
    {
        $campaign = \App\Models\TwibbonCampaign::create([
            'title' => 'Diklat SAR GPA', 'slug' => 'diklat-sar-gpa',
            'creator_name' => 'GPA', 'visibility' => 'public', 'is_active' => true,
        ]);
        $campaign->frames()->create([
            'name' => 'Placeholder', 'frame_path' => 'twibbon/placeholder.svg',
            'frame_width' => 1080, 'frame_height' => 1080,
            'photo_x' => 0, 'photo_y' => 0, 'photo_width' => 1080, 'photo_height' => 1080,
            'is_active' => true,
        ]);

        $this->get('/twibbon')->assertOk()->assertSee('Diklat SAR GPA');
        $this->get('/twibbon/diklat-sar-gpa')->assertOk()->assertSee('Pilih Foto Anda');
    }

    public function test_inactive_campaign_is_not_public(): void
    {
        \App\Models\TwibbonCampaign::create([
            'title' => 'Hidden', 'slug' => 'hidden', 'creator_name' => 'GPA',
            'visibility' => 'public', 'is_active' => false,
        ]);
        $this->get('/twibbon/hidden')->assertNotFound();
    }

    public function test_superadmin_can_create_campaign_and_non_superadmin_is_forbidden(): void
    {
        $payload = ['title' => 'New Campaign', 'slug' => 'new-campaign', 'creator_name' => 'GPA', 'visibility' => 'public', 'is_active' => '1'];
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/manage/twibbon')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'superadmin']))->post('/manage/twibbon', $payload)->assertRedirect('/manage/twibbon');
        $this->assertDatabaseHas('twibbon_campaigns', ['slug' => 'new-campaign']);
    }

    public function test_support_is_deduplicated(): void
    {
        $campaign = \App\Models\TwibbonCampaign::create([
            'title' => 'Support', 'slug' => 'support', 'creator_name' => 'GPA', 'visibility' => 'public', 'is_active' => true,
        ]);
        $this->withSession(['twibbon_visitor_token' => 'visitor-a'])->post('/twibbon/support/support')->assertOk();
        $this->withSession(['twibbon_visitor_token' => 'visitor-a'])->post('/twibbon/support/support')->assertOk();
        $this->assertDatabaseCount('twibbon_supports', 1);
        $this->assertSame(1, $campaign->fresh()->supporter_count);
    }
}

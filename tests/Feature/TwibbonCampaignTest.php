<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TwibbonCampaignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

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
        $this->actingAs(User::factory()->create(['role' => 'superadmin']))
            ->withHeader('X-CSRF-TOKEN', csrf_token())
            ->post('/manage/twibbon', $payload)->assertRedirect('/manage/twibbon');
        $this->assertDatabaseHas('twibbon_campaigns', ['slug' => 'new-campaign']);
    }

    public function test_private_campaign_requires_code_and_stores_only_hash(): void
    {
        $campaign = \App\Models\TwibbonCampaign::create([
            'title' => 'Private', 'slug' => 'private', 'creator_name' => 'GPA',
            'visibility' => 'private', 'access_code_hash' => password_hash('rahasia', PASSWORD_BCRYPT), 'is_active' => true,
        ]);

        $this->get('/twibbon/private')->assertStatus(403);
        $this->post('/twibbon/private/access', ['access_code' => 'salah'])->assertSessionHasErrors('access_code');
        $this->post('/twibbon/private/access', ['access_code' => 'rahasia'])->assertRedirect('/twibbon/private');
        $this->assertTrue(password_verify('rahasia', $campaign->fresh()->access_code_hash));
        $this->withSession(['twibbon_access_'.$campaign->id => true])->get('/twibbon/private')->assertOk();
    }

    public function test_admin_can_moderate_submission_and_view_analytics(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $campaign = \App\Models\TwibbonCampaign::create([
            'title' => 'Moderation', 'slug' => 'moderation', 'creator_name' => 'GPA', 'visibility' => 'public', 'is_active' => true,
        ]);
        $frame = $campaign->frames()->create(['name' => 'Placeholder', 'frame_path' => 'twibbon/placeholder.svg', 'frame_width' => 1080, 'frame_height' => 1080, 'photo_x' => 0, 'photo_y' => 0, 'photo_width' => 1080, 'photo_height' => 1080]);
        $submission = $campaign->submissions()->create(['twibbon_frame_id' => $frame->id, 'result_path' => 'missing.png', 'status' => 'pending']);
        \App\Models\TwibbonCampaignEvent::create(['twibbon_campaign_id' => $campaign->id, 'event_type' => 'visit']);
        $this->actingAs($admin)->patch('/manage/twibbon/'.$campaign->id.'/submissions/'.$submission->id, ['status' => 'approved'])->assertRedirect();
        $this->assertDatabaseHas('twibbon_submissions', ['id' => $submission->id, 'status' => 'approved']);
        $this->actingAs($admin)->get('/manage/twibbon/'.$campaign->id.'/analytics')->assertOk()->assertSee('Analytics');
    }

    public function test_support_is_deduplicated(): void
    {
        $campaign = \App\Models\TwibbonCampaign::create([
            'title' => 'Support', 'slug' => 'support', 'creator_name' => 'GPA', 'visibility' => 'public', 'is_active' => true,
        ]);
        $this->withSession(['twibbon_visitor_token' => 'visitor-a'])
            ->withHeader('X-CSRF-TOKEN', csrf_token())->post('/twibbon/support/support')->assertOk();
        $this->withSession(['twibbon_visitor_token' => 'visitor-a'])
            ->withHeader('X-CSRF-TOKEN', csrf_token())->post('/twibbon/support/support')->assertOk();
        $this->assertDatabaseCount('twibbon_supports', 1);
        $this->assertSame(1, $campaign->fresh()->supporter_count);
    }
}

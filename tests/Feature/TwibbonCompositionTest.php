<?php
namespace Tests\Feature;

use App\Models\{TwibbonCampaign,TwibbonSubmission,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TwibbonCompositionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);
    }

    public function test_valid_photo_is_composed_and_moderated_submission_is_hidden_until_approved(): void
    {
        Storage::fake('public');
        $campaign=TwibbonCampaign::create(['title'=>'Test','slug'=>'test','creator_name'=>'GPA','visibility'=>'public','is_active'=>true]);
        $frame=$campaign->frames()->create(['name'=>'Frame','frame_path'=>'twibbon/placeholder.svg','frame_width'=>100,'frame_height'=>100,'photo_x'=>0,'photo_y'=>0,'photo_width'=>100,'photo_height'=>100,'is_active'=>true]);
        $response=$this->post('/twibbon/test/compose',['frame_id'=>$frame->id,'photo'=>UploadedFile::fake()->image('photo.jpg',200,100)]);
        $response->assertStatus(201)->assertJsonPath('status','pending');
        $submission=TwibbonSubmission::first(); $this->assertSame('pending',$submission->status); Storage::disk('public')->assertExists($submission->result_path);
        $this->get('/twibbon/test/gallery')->assertOk()->assertDontSee($submission->result_path);
        $submission->update(['status'=>'approved']);
        $this->get('/twibbon/test/gallery')->assertOk()->assertSee($submission->result_path);
    }

    public function test_invalid_crop_coordinates_are_rejected(): void
    {
        $campaign=TwibbonCampaign::create(['title'=>'Test','slug'=>'test','creator_name'=>'GPA','visibility'=>'public','is_active'=>true]);
        $frame=$campaign->frames()->create(['name'=>'Frame','frame_path'=>'twibbon/placeholder.svg','frame_width'=>100,'frame_height'=>100,'photo_x'=>0,'photo_y'=>0,'photo_width'=>100,'photo_height'=>100,'is_active'=>true]);
        $this->post('/twibbon/test/compose',['frame_id'=>$frame->id,'photo'=>UploadedFile::fake()->image('photo.jpg'),'photo_width'=>-1])->assertSessionHasErrors('photo_width');
    }
}

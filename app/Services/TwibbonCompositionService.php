<?php
namespace App\Services;

use App\Models\{TwibbonCampaign,TwibbonFrame,TwibbonSubmission};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class TwibbonCompositionService
{
    public function compose(TwibbonCampaign $campaign, TwibbonFrame $frame, UploadedFile $photo, ?string $displayName = null): TwibbonSubmission
    {
        if (! $campaign->is_active || ! $frame->is_active || $frame->twibbon_campaign_id !== $campaign->id) throw new RuntimeException('Campaign tidak aktif.');
        $source = match (strtolower($photo->getMimeType())) {
            'image/jpeg' => @imagecreatefromjpeg($photo->getRealPath()),
            'image/png' => @imagecreatefrompng($photo->getRealPath()),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($photo->getRealPath()) : false,
            default => false,
        };
        if (! $source) throw new RuntimeException('File gambar tidak valid.');
        $canvas = imagecreatetruecolor($frame->frame_width, $frame->frame_height);
        imagealphablending($canvas, false); imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127); imagefill($canvas, 0, 0, $transparent);
        $sw=imagesx($source); $sh=imagesy($source); $scale=max($frame->photo_width/$sw,$frame->photo_height/$sh);
        $dw=(int)round($sw*$scale); $dh=(int)round($sh*$scale); $dx=$frame->photo_x-(int)(($dw-$frame->photo_width)/2); $dy=$frame->photo_y-(int)(($dh-$frame->photo_height)/2);
        imagecopyresampled($canvas,$source,$dx,$dy,0,0,$dw,$dh,$sw,$sh);
        $framePath=Storage::disk('public')->path($frame->frame_path);
        if (is_file($framePath)) { $overlay=@imagecreatefrompng($framePath); if ($overlay) { imagealphablending($canvas,true); imagecopyresampled($canvas,$overlay,0,0,0,0,$frame->frame_width,$frame->frame_height,imagesx($overlay),imagesy($overlay)); imagedestroy($overlay); } }
        ob_start(); imagepng($canvas); $bytes=ob_get_clean(); imagedestroy($canvas); imagedestroy($source);
        $path='twibbon-results/'.$campaign->slug.'/'.Str::uuid().'.png'; Storage::disk('public')->put($path,$bytes);
        $campaign->increment('upload_count');
        return $campaign->submissions()->create(['twibbon_frame_id'=>$frame->id,'display_name'=>$displayName,'result_path'=>$path,'status'=>'pending']);
    }
}

<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\SoftDeletes;
class TwibbonSubmission extends Model {use SoftDeletes;protected $fillable=['twibbon_campaign_id','twibbon_frame_id','display_name','result_path','status','support_token_hash','download_count']; public function campaign():BelongsTo{return $this->belongsTo(TwibbonCampaign::class,'twibbon_campaign_id');} public function frame():BelongsTo{return $this->belongsTo(TwibbonFrame::class,'twibbon_frame_id');}}

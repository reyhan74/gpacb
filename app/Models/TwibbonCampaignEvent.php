<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TwibbonCampaignEvent extends Model {public $timestamps=false; protected $fillable=['twibbon_campaign_id','twibbon_submission_id','event_type','country_code','region_code','visitor_hash','created_at']; public function campaign():BelongsTo{return $this->belongsTo(TwibbonCampaign::class,'twibbon_campaign_id');}}

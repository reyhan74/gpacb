<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\SoftDeletes;
class TwibbonSupport extends Model {use SoftDeletes;protected $fillable=['twibbon_campaign_id','visitor_hash']; public function campaign():BelongsTo{return $this->belongsTo(TwibbonCampaign::class,'twibbon_campaign_id');}}

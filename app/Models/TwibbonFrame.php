<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;use Illuminate\Database\Eloquent\Relations\BelongsTo;use Illuminate\Database\Eloquent\SoftDeletes;
class TwibbonFrame extends Model {use SoftDeletes;protected $fillable=['twibbon_campaign_id','name','frame_path','frame_width','frame_height','photo_x','photo_y','photo_width','photo_height','sort_order','is_active'];protected function casts():array{return ['is_active'=>'boolean'];}public function campaign():BelongsTo{return $this->belongsTo(TwibbonCampaign::class,'twibbon_campaign_id');}}

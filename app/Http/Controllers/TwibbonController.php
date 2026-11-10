<?php
namespace App\Http\Controllers;
use App\Models\{TwibbonCampaign,TwibbonSupport};use Illuminate\Http\{Request,JsonResponse};use Illuminate\Support\Facades\DB;use Illuminate\Support\Str;
class TwibbonController extends Controller {
 public function index(Request $r){$q=TwibbonCampaign::query()->where('is_active',true)->where('visibility','public')->with('frames');if($r->filled('q'))$q->where('title','like','%'.$r->string('q').'%');return view('public.twibbon.index',['campaigns'=>$q->latest()->paginate(12)]);}
 public function show(TwibbonCampaign $twibbon){abort_unless($twibbon->is_active&&in_array($twibbon->visibility,['public','unlisted'],true),404);$twibbon->increment('visit_count');return view('public.twibbon.show',['campaign'=>$twibbon->load(['frames'=>fn($q)=>$q->where('is_active',true)->orderBy('sort_order')])]);}
 public function support(Request $r,TwibbonCampaign $twibbon):JsonResponse{$token=$r->session()->get('twibbon_visitor_token')??Str::uuid()->toString();$r->session()->put('twibbon_visitor_token',$token);$hash=hash_hmac('sha256',$twibbon->id.'|'.$token,(string)config('app.key'));$added=DB::transaction(function()use($twibbon,$hash){if(TwibbonSupport::where(['twibbon_campaign_id'=>$twibbon->id,'visitor_hash'=>$hash])->exists())return false;TwibbonSupport::create(['twibbon_campaign_id'=>$twibbon->id,'visitor_hash'=>$hash]);$twibbon->increment('supporter_count');return true;});return response()->json(['supported'=>$added,'supporter_count'=>$twibbon->fresh()->supporter_count]);}
}

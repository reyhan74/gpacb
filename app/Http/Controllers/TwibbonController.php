<?php
namespace App\Http\Controllers;

use App\Models\{TwibbonCampaign,TwibbonSupport,TwibbonSubmission,TwibbonCampaignEvent};
use App\Services\TwibbonCompositionService;
use Illuminate\Http\{Request,JsonResponse};
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Support\Str;

class TwibbonController extends Controller
{
    private function allowed(Request $request, TwibbonCampaign $campaign): bool
    {
        return $campaign->is_active && ($campaign->visibility !== 'private' || $request->session()->get('twibbon_access_'.$campaign->id) === true);
    }

    private function visitor(Request $request): string
    {
        $token = $request->session()->get('twibbon_visitor_token') ?? Str::uuid()->toString();
        $request->session()->put('twibbon_visitor_token', $token);
        return hash_hmac('sha256', $token, (string) config('app.key'));
    }

    public function index(Request $request)
    {
        $query=TwibbonCampaign::query()->where('is_active',true)->where('visibility','public')->with('frames');
        if($request->filled('q')) $query->where('title','like','%'.$request->string('q').'%');
        return view('public.twibbon.index',['campaigns'=>$query->latest()->paginate(12)->withQueryString()]);
    }

    public function show(Request $request, TwibbonCampaign $twibbon)
    {
        if (! $this->allowed($request, $twibbon)) {
            if ($twibbon->visibility === 'private') {
                return response()->view('public.twibbon.show', ['campaign' => $twibbon, 'requiresAccess' => true], 403);
            }
            abort(404);
        }
        $twibbon->increment('visit_count');
        TwibbonCampaignEvent::create(['twibbon_campaign_id'=>$twibbon->id,'event_type'=>'visit','visitor_hash'=>$this->visitor($request)]);
        return view('public.twibbon.show',['campaign'=>$twibbon->load(['frames'=>fn($q)=>$q->where('is_active',true)->orderBy('sort_order')])]);
    }

    public function access(Request $request, TwibbonCampaign $twibbon)
    {
        $data=$request->validate(['access_code'=>'required|string|max:100']);
        if ($twibbon->visibility !== 'private' || !password_verify($data['access_code'], (string) $twibbon->access_code_hash)) {
            return back()->withErrors(['access_code'=>'Kode akses tidak valid.']);
        }
        $request->session()->put('twibbon_access_'.$twibbon->id, true);
        return redirect()->route('twibbon.show', $twibbon->slug);
    }

    public function compose(Request $request,TwibbonCampaign $twibbon,TwibbonCompositionService $composer): JsonResponse
    {
        abort_unless($this->allowed($request, $twibbon),403);
        $data=$request->validate(['frame_id'=>'required|integer','photo'=>'required|file|mimes:jpg,jpeg,png,webp|image|max:10240','display_name'=>'nullable|string|max:100','photo_width'=>'nullable|integer|min:1']);
        $frame=$twibbon->frames()->whereKey($data['frame_id'])->where('is_active',true)->firstOrFail();
        $submission=$composer->compose($twibbon,$frame,$data['photo'],$data['display_name']??null);
        TwibbonCampaignEvent::create(['twibbon_campaign_id'=>$twibbon->id,'twibbon_submission_id'=>$submission->id,'event_type'=>'upload','visitor_hash'=>$this->visitor($request)]);
        return response()->json(['status'=>$submission->status,'id'=>$submission->id],201);
    }

    public function gallery(Request $request,TwibbonCampaign $twibbon)
    {
        abort_unless($this->allowed($request, $twibbon),403);
        return view('public.twibbon.gallery',['campaign'=>$twibbon,'submissions'=>$twibbon->submissions()->where('status','approved')->latest()->paginate(24)]);
    }

    public function download(Request $request,TwibbonCampaign $twibbon,TwibbonSubmission $submission)
    {
        abort_unless($this->allowed($request, $twibbon) && $submission->twibbon_campaign_id===$twibbon->id && $submission->status==='approved',404);
        abort_unless(Storage::disk('public')->exists($submission->result_path),404);
        $submission->increment('download_count'); $twibbon->increment('download_count');
        TwibbonCampaignEvent::create(['twibbon_campaign_id'=>$twibbon->id,'twibbon_submission_id'=>$submission->id,'event_type'=>'download','visitor_hash'=>$this->visitor($request)]);
        return Storage::disk('public')->download($submission->result_path,'twibbon-'.$twibbon->slug.'.png');
    }

    public function support(Request $request,TwibbonCampaign $twibbon):JsonResponse
    {
        abort_unless($this->allowed($request, $twibbon),403);
        $hash=hash_hmac('sha256',$twibbon->id.'|'.$this->visitor($request),(string)config('app.key'));
        $added=DB::transaction(function()use($twibbon,$hash){if(TwibbonSupport::where(['twibbon_campaign_id'=>$twibbon->id,'visitor_hash'=>$hash])->exists())return false; TwibbonSupport::create(['twibbon_campaign_id'=>$twibbon->id,'visitor_hash'=>$hash]);$twibbon->increment('supporter_count');return true;});
        if ($added) TwibbonCampaignEvent::create(['twibbon_campaign_id'=>$twibbon->id,'event_type'=>'support','visitor_hash'=>$this->visitor($request)]);
        return response()->json(['supported'=>$added,'supporter_count'=>$twibbon->fresh()->supporter_count]);
    }
}

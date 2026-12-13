<?php
namespace App\Http\Controllers;

use App\Models\{TwibbonCampaign, TwibbonSubmission};
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\Hash;

class TwibbonCampaignAdminController extends Controller
{
    private function perPage(Request $request, int $default = 15): int
    {
        $perPage = (int) $request->input('per_page', $default);

        return in_array($perPage, [10, 15, 25, 50, 100], true) ? $perPage : $default;
    }

    public function index(Request $request)
    {
        $perPage = $this->perPage($request);

        return view('manage.twibbon.index', [
            'campaigns' => TwibbonCampaign::latest()->paginate($perPage)->withQueryString(),
            'perPage' => $perPage,
        ]);
    }

    public function create(){return view('manage.twibbon.create');}
    public function store(Request $r):RedirectResponse
    {
        $data=$this->validated($r); $data['is_active']=$r->boolean('is_active');
        if ($r->filled('access_code')) $data['access_code_hash']=Hash::make($r->string('access_code'));
        unset($data['access_code']); $c=TwibbonCampaign::create($data);
        $c->frames()->create(['name'=>'Placeholder GPA (asset pending)','frame_path'=>'twibbon/placeholder.svg','frame_width'=>1080,'frame_height'=>1080,'photo_x'=>0,'photo_y'=>0,'photo_width'=>1080,'photo_height'=>1080]);
        return redirect('/manage/twibbon')->with('status','Campaign dibuat.');
    }
    public function edit(TwibbonCampaign $twibbon){return view('manage.twibbon.edit',['campaign'=>$twibbon]);}
    public function update(Request $r,TwibbonCampaign $twibbon):RedirectResponse
    {
        $data=$this->validated($r,$twibbon); $data['is_active']=$r->boolean('is_active');
        if ($r->filled('access_code')) $data['access_code_hash']=Hash::make($r->string('access_code'));
        unset($data['access_code']); $twibbon->update($data); return redirect('/manage/twibbon')->with('status','Campaign diperbarui.');
    }
    public function destroy(TwibbonCampaign $twibbon):RedirectResponse{$twibbon->delete();return redirect('/manage/twibbon');}
    public function toggle(TwibbonCampaign $twibbon):RedirectResponse{$twibbon->update(['is_active'=>!$twibbon->is_active]);return back();}
    public function submissions(Request $request, TwibbonCampaign $twibbon)
    {
        $perPage = $this->perPage($request);

        return view('manage.twibbon.submissions', [
            'campaign' => $twibbon,
            'submissions' => $twibbon->submissions()->latest()->paginate($perPage)->withQueryString(),
            'perPage' => $perPage,
        ]);
    }
    public function moderate(Request $r,TwibbonCampaign $twibbon,TwibbonSubmission $submission):RedirectResponse{abort_unless($submission->twibbon_campaign_id === $twibbon->id,404);$submission->update($r->validate(['status'=>'required|in:pending,approved,rejected']));return back();}
    public function analytics(TwibbonCampaign $twibbon){return view('manage.twibbon.analytics',['campaign'=>$twibbon,'events'=>$twibbon->events()->selectRaw('event_type, count(*) as total')->groupBy('event_type')->pluck('total','event_type')]);}
    private function validated(Request $r, ?TwibbonCampaign $campaign=null): array{return $r->validate(['title'=>'required|string|max:255','slug'=>'required|alpha_dash|unique:twibbon_campaigns,slug'.($campaign ? ','.$campaign->id : ''),'creator_name'=>'required|string|max:255','description'=>'nullable|string','visibility'=>'required|in:public,unlisted,private','access_code'=>'nullable|string|max:100','is_active'=>'nullable|boolean']);}
}

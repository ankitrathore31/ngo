<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Gallery;
use App\Models\beneficiarie;
use App\Models\Member;
use App\Models\academic_session;
use App\Models\Beneficiarie_Survey;
use App\Models\Category;
use App\Models\Document;
use App\Models\Donation;
use App\Models\Notice;
use App\Models\Working_Area;
use App\Models\Event;
use App\Models\HeadOrganization;
use App\Models\Job;
use App\Models\NOC;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\Project;
use App\Models\Staff;
use App\Models\Story;
use App\Models\StockNotice;
use App\Models\Training_Center;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeControlller extends Controller
{
    public function home()
    {
        $data = academic_session::all();
        $areaTypeCounts = Working_Area::select('area_type', DB::raw('count(*) as total'))
            ->groupBy('area_type')
            ->pluck('total', 'area_type');

        $allacti = Activity::count();
        $todayacti = Activity::whereDate('created_at', Carbon::today())->count();

        $allCategories = [
            "Public Program",
            "Government Program",
            "Education",
            "Environment",
            "Social Awareness Program",
            "Cultural Program",
            "Sanitation Program",
            "Health Program",
            "Poor Alleviation",
            "Women Empowerment",
            "Social Problem",
            "Peace Talks Program",
            "Skill Development",
            "Religious Program",
            "Agriculture Program",
            "Labour Tools Distribution",
            "Drinking Water",
            "Ration Distribution",
            "Disaster Management",
            "Economic Help",
            "Cow Service",
            "Animal Food",
            "Other Activities",
        ];

        // Fetch actual counts from DB
        $rawCounts = Activity::select('program_category', DB::raw('count(*) as total'))
            ->groupBy('program_category')
            ->pluck('total', 'program_category')
            ->toArray();

        // Merge with default categories
        $categoryCounts = [];
        foreach ($allCategories as $cat) {
            $categoryCounts[$cat] = $rawCounts[$cat] ?? 0;
        }

        return view('home.welcome', compact('data', 'areaTypeCounts', 'allacti', 'todayacti', 'categoryCounts'));
    }

    public function index()
    {
        $data = academic_session::all()->sortByDesc('session_date');

        Session::put('all_academic_session', $data);

        $areaTypeCounts = Working_Area::select('area_type', DB::raw('count(*) as total'))
            ->groupBy('area_type')
            ->pluck('total', 'area_type');

        $allacti = Activity::count();
        $todayacti = Activity::whereDate('created_at', Carbon::today())->count();

        $allCategories = [
            "Public Program",
            "Government Program",
            "Education",
            "Environment",
            "Social Awareness Program",
            "Cultural Program",
            "Sanitation Program",
            "Health Program",
            "Poor Alleviation",
            "Women Empowerment",
            "Social Problem",
            "Peace Talks Program",
            "Skill Development",
            "Religious Program",
            "Agriculture Program",
            "Labour Tools Distribution",
            "Drinking Water",
            "Ration Distribution",
            "Disaster Management",
            "Economic Help",
            "Cow Service",
            "Animal Food",
            "Other Activities",
        ];

        // Fetch actual counts from DB
        $rawCounts = Activity::select('program_category', DB::raw('count(*) as total'))
            ->groupBy('program_category')
            ->pluck('total', 'program_category')
            ->toArray();

        // Merge with default categories
        $categoryCounts = [];
        foreach ($allCategories as $cat) {
            $categoryCounts[$cat] = $rawCounts[$cat] ?? 0;
        }

        return view('home.welcome', compact('data', 'areaTypeCounts', 'allacti', 'todayacti', 'categoryCounts'));
    }

    public function activitypage(Request $request)
    {
        // Start query
        $query = Activity::orderBy('program_date', 'asc');

        if ($request->filled('session_filter')) {
            $query->where('session_date', $request->session_filter);
        }

        if ($request->program_category) {
            $query->where('program_category', $request->program_category);
        }

        if ($request->program_name) {
            $query->where('program_name', $request->program_name);
        }

        if ($request->filled('address_filter')) {
            $query->where('address', 'LIKE', '%' . $request->address_filter . '%');
        }

        $activity = $query->get();

        $categories = Category::orderBy('category', 'asc')->pluck('category');
        $allProjects = Project::select('name', 'category')->get();

        return view('home.activity.SocialActivity', compact('activity', 'categories', 'allProjects'));
    }


    public function viewreport($id)
    {
        $activity = Activity::findOrFail($id);

        return view('home.activity.ViewActivity', compact('activity'));
    }

    public function servicepage()
    {
        return view('home.pages.service');
    }

    public function aboutpage()
    {
        return view('home.pages.about_us');
    }

    public function eventpage(Request $request)
    {
        $query = Event::query();

        if ($request->session_filter) {
            $query->where('academic_session', $request->session_filter);
        }

        if ($request->category_filter) {
            $query->where('event_category', $request->category_filter);
        }

        $event = $query->orderBy('event_date', 'asc')->get();
        return view('home.event.event', compact('event'));
    }


    public function showEvent($id)
    {
        $event = Event::find($id);

        return view('home.event.show-event', compact('event'));
    }

    public function projectpage(Request $request)
    {
        $query = Project::query();

        if ($request->session_filter) {
            $query->where('academic_session', $request->session_filter);
        }
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        $project = $query->get();
        $data = academic_session::all();
        $category = Category::orderBy('category', 'asc')->get();
        return view('home.pages.project', compact('data', 'project', 'category'));
    }

    public function newspage()
    {
        $images = Gallery::where('gallery_type', 'news')->get();
        return view('home.gallery.newspaper', compact('images'));
    }

    public function photo()
    {
        $images = Gallery::where('gallery_type', 'gallery')->get();
        return view('home.gallery.gallery', compact('images'));
    }

    public function certificatepage()
    {
        return view('home.pages.certification');
    }

    public function rewardpage()
    {
        $images = Gallery::where('gallery_type', 'Reward')->get();
        return view('home.gallery.reward', compact('images'));
    }

    public function donatepage()
    {
        $categories = Category::pluck('category');
        return view('home.donation.donate', compact('categories'));
    }

    public function contactpage()
    {
        return view('home.pages.contact');
    }

    public function helpeducation()
    {
        return view('home.donation.help-education');
    }

    public function helpclothe()
    {
        return view('home.donation.help-clothe');
    }

    public function helpfood()
    {
        return view('home.donation.help-food');
    }

    public function helpenvironment()
    {
        return view('home.donation.help-environment');
    }

    public function notice()
    {
        $notice = Notice::where('status', 1)->latest()->first();
        return view('home.pages.notice', compact('notice'));
    }

    public function applictionStatus()
    {
        return view('home.status.application_status');
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'application_no' => 'required|string',
        ]);

        $application = null;

        if ($request) {
            $application = beneficiarie::where('application_no', $request->application_no)->first();
        } elseif ($request) {
            $application = Member::where('application_no', $request->application_no)->first();
        }

        if (!$application) {
            return back()->with('error', 'Application not found.')->withInput();
        }

        return view('home.status.show-application', compact('application'))->with('success', 'Application  found.');
    }

    public function certiStatus()
    {
        return view('home.status.certificate-verify');
    }

    public function facilitiesStatus()
    {
        return view('home.status.facilities-status');
    }

    public function showfacilities(Request $request)
    {
        $request->validate([
            'identity_no' => 'required',
        ]);

        $identityNo = str_replace(' ', '', $request->identity_no);

        $beneficiarie = Beneficiarie::withTrashed()
            ->with(['surveys' => function ($query) {
                $query->where(function ($q) {
                    $q->whereNotNull('survey_date')
                        ->orWhereNotNull('facilities');
                });
            }])
            ->where('identity_no', $identityNo)
            ->first();

        if (!$beneficiarie) {
            return back()->with('error', 'Facilities not found.')->withInput();
        }

        $firstSurvey = $beneficiarie->surveys->first();

        $surveys = Beneficiarie_Survey::where('beneficiarie_id', $beneficiarie->id)
            ->where('facilities_status', 1)
            ->where('status', 'Distributed')
            ->get();

        return view('home.status.show_facilities', compact('beneficiarie', 'firstSurvey', 'surveys'))
            ->with('success', 'Facilities found.');
    }

    public function showarea($text)
    {
        $area = Working_Area::where('area_type', $text)->orderBy('area', 'asc')->get();
        $totalarea = Working_Area::where('area_type', $text)->count();
        return view('home.pages.working-area', compact('area', 'text', 'totalarea'));
    }

    public function filterAreaCounts(Request $request)
    {
        $query = Working_Area::query();

        if ($request->has('session') && $request->session !== '') {
            $query->where('academic_session', $request->session);
        }

        $areaTypeCounts = $query->select('area_type', DB::raw('count(*) as total'))
            ->groupBy('area_type')
            ->pluck('total', 'area_type');

        return response()->json($areaTypeCounts);
    }

    public function eligibility()
    {
        return view('home.pages.eligibility');
    }

    public function groups($id, Request $request)
    {
        // Fetch the organization first if needed
        $organization = HeadOrganization::findOrFail($id);

        $query = Organization::where('headorg_id', $id);

        if ($request->filled('session')) {
            $query->where('session_date', $request->session);
        }

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('block')) {
            $query->where('block', 'like', '%' . $request->block . '%');
        }

        if ($request->filled('address')) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        $group = $query->get();
        $data = academic_session::all();

        return view('home.organization.show-group', compact('organization', 'group', 'data', 'id'));
    }


    public function OrgMemberListByOrganization($organization_id)
    {

        $organizationMembers = OrganizationMember::with('organization.headOrganization')
            ->where('organization_id', $organization_id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($member) {
                // Find member details from the possible tables
                $member->person = Beneficiarie::find($member->member_id)
                    ?? Staff::find($member->member_id)
                    ?? Member::find($member->member_id)
                    ?? Donation::find($member->member_id);
                return $member;
            });

        // Get organization details (optional)
        $organization = Organization::with('headOrganization')->findOrFail($organization_id);

        return view('home.organization.group-member-list', compact('organization', 'organizationMembers'));
    }

    public function demand()
    {
        return view('home.pages.demand');
    }

    public function Center(Request $request)
    {
        $query = Training_Center::query();

        if ($request->filled('session_filter')) {
            $query->where('session_date', $request->session_filter);
        }

        if ($request->filled('center_code')) {
            $query->where('center_code', $request->center_code);
        }

        if ($request->filled('center_name')) {
            $query->where('center_name', 'like', '%' . $request->center_name . '%');
        }

        $data = academic_session::all();
        $center = $query->orderBy('id', 'asc')->get(); // with pagination

        return view('home.center.center-list', compact('center', 'data'));
    }

    public function HomeJobList()
    {
        $jobs = Job::with('position')->latest()->get();
        return view('home.job.job-list', compact('jobs'));
    }

    public function document()
    {
        $forms = Document::with('uploader')
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->get();

        return view('home.pages.document', compact('forms'));
    }

    public function TrueStory(){
        $stories = Story::latest()->get();
        return view('home.gallery.story',compact('stories'));
    }

    public function NocIndex()
    {
        $nocs = NOC::orderBy('noc_date', 'asc')->get();
        return view('home.noc.index', compact('nocs'));
    }

    public function NocShow($id)
    {
        $noc = NOC::findOrFail($id);
        return view('home.noc.show', compact('noc'));
    }

    public function ShowStockNotice()
    {
        $stockNotices = StockNotice::with('items')
            ->where('status', 1)            // hidden notices (status = 0) are not shown
            ->where('notice_for', 'Home')   // only notices meant for the home website
            ->orderByDesc('notice_date')
            ->orderByDesc('id')
            // ->take(5)
            ->get();

        return view('home.pages.stock-notice', compact('stockNotices'));
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Event;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Subscription;
use App\Models\Team;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class MainController extends Controller
{
    function index()
    {
        $sliders = Slider::with('image')->latest()->take(3)->get();
        $services = Service::latest()->take(6)->get();
        $campaigns = Campaign::with(['image', 'category', 'donations'])
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();
        $allCampaigns = $this->activeCampaignOptions();
        $events = Event::latest()->take(3)->get();
        $teams = Team::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(6)->get();

        $stats = $this->stats();

        return view('front.index', compact(
            'sliders', 'services', 'campaigns', 'allCampaigns', 'events', 'teams', 'testimonials', 'stats'
        ));
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email:rfc|max:191',
        ]);

        $subscription = Subscription::firstOrCreate(['email' => strtolower($data['email'])]);

        flash()->success($subscription->wasRecentlyCreated ? __('front.subscribe_success') : __('front.subscribe_exists'));

        return back();
    }

    public function about()
    {
        $stats = $this->stats();
        $teams = Team::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(6)->get();

        return view('front.about', compact('stats', 'teams', 'testimonials'));
    }

    public function services()
    {
        $services = Service::latest()->get();
        $allCampaigns = $this->activeCampaignOptions();

        return view('front.services', compact('services', 'allCampaigns'));
    }

    public function donations(Request $request)
    {
        $categories = Category::whereHas('campaigns', fn ($q) => $q->where('status', 'active'))->get();
        $category = $categories->firstWhere('id', (int) $request->query('category'));

        $campaigns = Campaign::with(['image', 'category', 'donations'])
            ->where('status', 'active')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('front.donations', compact('campaigns', 'categories', 'category'));
    }

    public function events()
    {
        $events = Event::orderByDesc('date')->latest()->paginate(9);

        return view('front.events', compact('events'));
    }

    public function features()
    {
        $stats = $this->stats();
        $allCampaigns = $this->activeCampaignOptions();

        return view('front.features', compact('stats', 'allCampaigns'));
    }

    public function teams()
    {
        $teams = Team::latest()->get();

        return view('front.teams', compact('teams'));
    }

    public function testimonials()
    {
        $testimonials = Testimonial::latest()->get();

        return view('front.testimonials', compact('testimonials'));
    }

    public function credits()
    {
        $credits = config('photo_credits', []);

        return view('front.credits', compact('credits'));
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function contact_data(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email:rfc|max:191',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        Message::create($data);

        flash()->success(__('front.contact_success'));

        return redirect()->route('front.contact');
    }

    private function activeCampaignOptions()
    {
        return Campaign::where('status', 'active')->latest()->get(['id', 'title']);
    }

    private function stats(): array
    {
        $completed = Payment::where('status', 'completed');

        return [
            'campaigns' => Campaign::where('status', 'active')->count(),
            'raised' => (int) round((clone $completed)->sum('amount')),
            'donations' => (clone $completed)->count(),
            'donors' => (clone $completed)->whereNotNull('user_id')->distinct('user_id')->count('user_id'),
        ];
    }
}

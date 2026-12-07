<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Event;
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
        $allCampaigns = Campaign::where('status', 'active')->latest()->get(['id', 'title']);
        $events = Event::latest()->take(3)->get();
        $teams = Team::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(6)->get();

        $completed = Payment::where('status', 'completed');
        $stats = [
            'campaigns' => Campaign::where('status', 'active')->count(),
            'raised' => (int) round((clone $completed)->sum('amount')),
            'donations' => (clone $completed)->count(),
            'donors' => (clone $completed)->whereNotNull('user_id')->distinct('user_id')->count('user_id'),
        ];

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
        return view('front.about');
    }

    public function services()
    {
        return view('front.services');
    }

    public function donations()
    {
        return view('front.donations');
    }
    public function events()
    {
        return view('front.events');
    }

    public function features()
    {
        return view('front.features');
    }

    public function teams()
    {
        return view('front.teams');
    }

    public function testimonials()
    {
        return view('front.testimonials');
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
        dd($request->all());
    }
}

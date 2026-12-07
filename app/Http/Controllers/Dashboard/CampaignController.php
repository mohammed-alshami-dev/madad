<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Image;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campaigns = Campaign::with('image')->latest()->paginate(config('app.page_size'));
        return view('dashboard.campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $campaign = new Campaign();
        $categories = Category::select('id', 'title')->get();
        return view('dashboard.campaigns.create', compact('campaign', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // @dd($request->all());
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'content_en' => 'required',
            'content_ar' => 'required',
            'goal' => 'required|numeric|min:1|max:100000000',
            'status' => 'required|in:active,inactive',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|max:4096',
            'gallery' => 'nullable|array|max:12',
            'gallery.*' => 'image|max:4096',
        ]);

        $campaign = Campaign::create([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'content' => [
                'en' => $request->content_en,
                'ar' => $request->content_ar,
            ],
            'goal' => $request->goal,
            'status' => $request->status,
            'category_id' => $request->category_id,
        ]);

        $path = $request->file('image')->store('uploads/campaigns', 'custom');
        $campaign->image()->create([
            'path' => $path,
        ]);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $img) {
                $path = $img->store('uploads/campaigns', 'custom');
                $campaign->gallery()->create([
                    'path' => $path,
                    'type' => 'gallery',
                ]);
            }
        }
        // @dd($campaign->status);
        flash()->success(__('admin.added'));

        return redirect()
            ->route('dashboard.campaigns.index');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Campaign $campaign)
    {
        $categories = Category::select('id', 'title')->get();
        return view('dashboard.campaigns.edit', compact('campaign', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Campaign $campaign)
    {
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'content_en' => 'required',
            'content_ar' => 'required',
            'goal' => 'required|numeric|min:1|max:100000000',
            'status' => 'required|in:active,inactive',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:4096',
            'gallery' => 'nullable|array|max:12',
            'gallery.*' => 'image|max:4096',
        ]);

        $campaign->update([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'content' => [
                'en' => $request->content_en,
                'ar' => $request->content_ar,
            ],
            'goal' => $request->goal,
            'status' => $request->status,
            'category_id' => $request->category_id,
        ]);
        if ($request->hasFile('image')) {
            if ($campaign->image) {
                delete_upload($campaign->image->path);
            }
            $path = $request->file('image')->store('uploads/campaigns', 'custom');
            $campaign->image()->updateOrCreate([], [
                'path' => $path,
            ]);
        }

        // New gallery photos are added to the existing ones; single photos are removed from the edit form.
        foreach ($request->file('gallery', []) as $img) {
            $campaign->gallery()->create([
                'path' => $img->store('uploads/campaigns', 'custom'),
                'type' => 'gallery',
            ]);
        }

        flash()->success(__('admin.updated'));

        return redirect()
            ->route('dashboard.campaigns.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Campaign $campaign)
    {
        // Keep the donation history intact: a campaign that received money is closed, not deleted.
        if ($campaign->donations()->where('status', 'completed')->exists()) {
            flash()->error(__('admin.campaign_has_donations'));

            return redirect()->route('dashboard.campaigns.index');
        }

        foreach ($campaign->images as $image) {
            delete_upload($image->path);
            $image->delete();
        }
        $campaign->delete();

        flash()->success(__('admin.deleted'));

        return redirect()
            ->route('dashboard.campaigns.index');
    }

    function delete_image(Campaign $campaign, Image $image)
    {
        abort_unless(
            $image->imageable_type === Campaign::class && (int) $image->imageable_id === $campaign->id,
            404
        );

        delete_upload($image->path);
        $image->delete();
        return response()->json(['status' => true]);
    }
}

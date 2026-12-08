<?php

namespace App\Http\Controllers\Dashboard;

use App\Support\ImageStore;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Image;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('image')->latest()->paginate(config('app.page_size'));

        return view('dashboard.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $campaign = new Campaign();
        $categories = Category::select('id', 'title')->get();

        return view('dashboard.campaigns.create', compact('campaign', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(imageRequired: true));

        $campaign = Campaign::create($this->attributes($request));
        $campaign->image()->create(['path' => ImageStore::store($request->file('image'), 'uploads/campaigns')]);
        $this->addGallery($request, $campaign);

        flash()->success(__('admin.added'));

        return redirect()->route('dashboard.campaigns.index');
    }

    public function edit(Campaign $campaign)
    {
        $categories = Category::select('id', 'title')->get();

        return view('dashboard.campaigns.edit', compact('campaign', 'categories'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $request->validate($this->rules(imageRequired: false));

        $campaign->update($this->attributes($request));

        if ($request->hasFile('image')) {
            if ($campaign->image) {
                delete_upload($campaign->image->path);
            }
            $campaign->image()->updateOrCreate([], [
                'path' => ImageStore::store($request->file('image'), 'uploads/campaigns'),
            ]);
        }

        // New gallery photos are added to the existing ones; single photos are removed from the edit form.
        $this->addGallery($request, $campaign);

        flash()->success(__('admin.updated'));

        return redirect()->route('dashboard.campaigns.index');
    }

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

        return redirect()->route('dashboard.campaigns.index');
    }

    public function delete_image(Campaign $campaign, Image $image)
    {
        abort_unless(
            $image->imageable_type === Campaign::class && (int) $image->imageable_id === $campaign->id,
            404
        );

        delete_upload($image->path);
        $image->delete();

        return response()->json(['status' => true]);
    }

    private function rules(bool $imageRequired): array
    {
        return [
            'title_en' => 'required',
            'title_ar' => 'required',
            'content_en' => 'required',
            'content_ar' => 'required',
            'goal' => 'required|numeric|min:1|max:100000000',
            'unit_cost' => 'nullable|numeric|min:0.01|max:1000000|required_with:unit_label_en,unit_label_ar',
            'unit_label_en' => 'nullable|string|max:120|required_with:unit_cost',
            'unit_label_ar' => 'nullable|string|max:120|required_with:unit_cost',
            'status' => 'required|in:active,inactive',
            'category_id' => 'required|exists:categories,id',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|max:4096',
            'gallery' => 'nullable|array|max:12',
            'gallery.*' => 'image|max:4096',
        ];
    }

    private function attributes(Request $request): array
    {
        $hasUnit = $request->filled('unit_cost');

        return [
            'title' => ['en' => $request->title_en, 'ar' => $request->title_ar],
            'content' => ['en' => $request->content_en, 'ar' => $request->content_ar],
            'goal' => $request->goal,
            'unit_cost' => $hasUnit ? $request->unit_cost : null,
            'unit_label' => $hasUnit ? ['en' => $request->unit_label_en, 'ar' => $request->unit_label_ar] : null,
            'status' => $request->status,
            'category_id' => $request->category_id,
        ];
    }

    private function addGallery(Request $request, Campaign $campaign): void
    {
        foreach ($request->file('gallery', []) as $img) {
            $campaign->gallery()->create([
                'path' => ImageStore::store($img, 'uploads/campaigns'),
                'type' => 'gallery',
            ]);
        }
    }
}

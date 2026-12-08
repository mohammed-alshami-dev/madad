<?php

namespace App\Http\Controllers\Dashboard;

use App\Support\ImageStore;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(config('app.page_size'));
        return view('dashboard.testimonials.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $testimonial = new Testimonial();
        return view('dashboard.testimonials.create', compact('testimonial'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {

        //     title
        // position
        // review
        // rate
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'review' => 'required',
            'image' => 'required|image|max:4096',
        ]);

        $path = ImageStore::store($request->file('image'), 'uploads/testimonials');

        $testimonial = Testimonial::create([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'image' => $path,
            'position' => $request->position,
            'review' => $request->review,
            'rate' => $request->rate,
        ]);
        flash()->success(__('admin.added'));

        return redirect()
            ->route('dashboard.testimonials.index');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonial $testimonial)
    {
        return view('dashboard.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'review' => 'required',
            'image' => 'nullable|image|max:4096',
        ]);

        $testimonial->update([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'position' => $request->position,
            'review' => $request->review,
            'rate' => $request->rate,
        ]);
        if ($request->hasFile('image')) {
            delete_upload($testimonial->image);
            $path = ImageStore::store($request->file('image'), 'uploads/testimonials');
            $testimonial->update([
                'image' => $path ?? $testimonial->image,
            ]);
        }

        //    if ($request->hasFile('image')) {
        //         delete_upload($statistic->image);
        //         $path = ImageStore::store($request->file('image'), 'uploads/statistics');
        //         $statistic->update(['path' => $path]);
        //     }

        flash()->success(__('admin.updated'));

        return redirect()
            ->route('dashboard.testimonials.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimonial $testimonial)
    {
        delete_upload($testimonial->image);
        $testimonial->delete();

        flash()->success(__('admin.deleted'));

        return redirect()
            ->route('dashboard.testimonials.index');
    }
}

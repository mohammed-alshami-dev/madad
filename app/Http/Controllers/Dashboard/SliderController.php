<?php

namespace App\Http\Controllers\Dashboard;

use App\Support\ImageStore;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::with('image')->latest()->paginate(config('app.page_size'));
        return view('dashboard.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $slider = new Slider();
        return view('dashboard.sliders.create', compact('slider'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'content_en' => 'required',
            'content_ar' => 'required',
            'image' => 'required|image|max:4096',
        ]);

        $slider = Slider::create([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'content' => [
                'en' => $request->content_en,
                'ar' => $request->content_ar,
            ],
            'btn1_text' => [
                'en' => $request->btn1_text_en,
                'ar' => $request->btn1_text_ar,
            ],
            'btn1_link' => $request->btn1_link,
            'btn2_text' => [
                'en' => $request->btn2_text_en,
                'ar' => $request->btn2_text_ar
            ],
            'btn2_link' => $request->btn2_link,
        ]);
        $path = ImageStore::store($request->file('image'), 'uploads/sliders');
        $slider->image()->create([
            'path' => $path,
        ]);

        flash()->success(__('admin.added'));

        return redirect()
            ->route('dashboard.sliders.index');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('dashboard.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'content_en' => 'required',
            'content_ar' => 'required',
            'image' => 'nullable|image|max:4096',
        ]);

        $slider->update([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'content' => [
                'en' => $request->content_en,
                'ar' => $request->content_ar,
            ],
            'btn1_text' => [
                'en' => $request->btn1_text_en,
                'ar' => $request->btn1_text_ar,
            ],
            'btn1_link' => $request->btn1_link,
            'btn2_text' => [
                'en' => $request->btn2_text_en,
                'ar' => $request->btn2_text_ar
            ],
            'btn2_link' => $request->btn2_link,
        ]);
        if ($request->hasFile('image')) {
            if ($slider->image) {
                delete_upload($slider->image->path);
            }
            $path = ImageStore::store($request->file('image'), 'uploads/sliders');
            $slider->image()->updateOrCreate([], [
                'path' => $path,
            ]);
        }

        flash()->success(__('admin.updated'));

        return redirect()
            ->route('dashboard.sliders.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        if ($slider->image) {
            delete_upload($slider->image->path);
            $slider->image()->delete();
        }
        $slider->delete();

        flash()->success(__('admin.deleted'));

        return redirect()
            ->route('dashboard.sliders.index');
    }
}

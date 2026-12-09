<?php

namespace App\Http\Controllers\Dashboard;

use App\Support\ImageStore;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::latest()->paginate(config('app.page_size'));
        return view('dashboard.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $service = new Service();
        return view('dashboard.services.create', compact('service'));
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
            'icon_class' => ['nullable', 'required_without:icon', 'string', 'max:100', 'regex:/^[a-z0-9 -]+$/'],
            'icon' => 'nullable|required_without:icon_class|image|max:2048',
        ]);

        $path = $request->hasFile('icon')
            ? ImageStore::store($request->file('icon'), 'uploads/services')
            : trim($request->icon_class);

        $service = Service::create([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'content' => [
                'en' => $request->content_en,
                'ar' => $request->content_ar,
            ],
            'icon' => $path,
        ]);
        flash()->success(__('admin.added'));

        return redirect()
            ->route('dashboard.services.index');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('dashboard.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'content_en' => 'required',
            'content_ar' => 'required',
            'icon_class' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9 -]+$/'],
            'icon' => 'nullable|image|max:2048',
        ]);

        $service->update([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'content' => [
                'en' => $request->content_en,
                'ar' => $request->content_ar,
            ],
        ]);
        if ($request->hasFile('icon')) {
            delete_upload($service->icon);
            $service->update(['icon' => ImageStore::store($request->file('icon'), 'uploads/services')]);
        } elseif (filled($request->icon_class) && trim($request->icon_class) !== $service->icon) {
            delete_upload($service->icon);
            $service->update(['icon' => trim($request->icon_class)]);
        }

        //    if ($request->hasFile('icon')) {
        //         delete_upload($statistic->icon);
        //         $path = ImageStore::store($request->file('icon'), 'uploads/statistics');
        //         $statistic->update(['path' => $path]);
        //     }

        flash()->success(__('admin.updated'));

        return redirect()
            ->route('dashboard.services.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        delete_upload($service->icon);
        $service->delete();

        flash()->success(__('admin.deleted'));

        return redirect()
            ->route('dashboard.services.index');
    }
}

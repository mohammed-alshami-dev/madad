<?php

namespace App\Http\Controllers\Dashboard;

use App\Support\ImageStore;
use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statistics = Statistic::latest()->paginate(config('app.page_size'));
        return view('dashboard.statistics.index', compact('statistics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $statistic = new Statistic();
        return view('dashboard.statistics.create', compact('statistic'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        //         title
        //icon
        // number
        // icon
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'number' => 'required',
            'icon' => 'required|image|max:4096',
        ]);

        $path = ImageStore::store($request->file('icon'), 'uploads/statistics');

        $statistic = Statistic::create([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'number' => $request->number,
            'icon' => $path,
        ]);
        flash()->success(__('admin.added'));

        return redirect()
            ->route('dashboard.statistics.index');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Statistic $statistic)
    {
        return view('dashboard.statistics.edit', compact('statistic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Statistic $statistic)
    {
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'number' => 'required',
            'icon' => 'nullable|image|max:4096',
        ]);

        $statistic->update([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'number' => $request->number,
        ]);
        if ($request->hasFile('icon')) {
            delete_upload($statistic->icon);
            $path = ImageStore::store($request->file('icon'), 'uploads/statistics');
            $statistic->update([
                'icon' => $path ?? $statistic->icon,
            ]);
        }

        //    if ($request->hasFile('icon')) {
        //         delete_upload($statistic->icon);
        //         $path = ImageStore::store($request->file('icon'), 'uploads/statistics');
        //         $statistic->update(['path' => $path]);
        //     }

        flash()->success(__('admin.updated'));

        return redirect()
            ->route('dashboard.statistics.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Statistic $statistic)
    {
        delete_upload($statistic->icon);
        $statistic->delete();

        flash()->success(__('admin.deleted'));

        return redirect()
            ->route('dashboard.statistics.index');
    }
}

<?php

namespace App\Http\Controllers\Dashboard;

use App\Support\ImageStore;
use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::latest()->paginate(config('app.page_size'));
        return view('dashboard.teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $team = new Team();
        return view('dashboard.teams.create', compact('team'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {

        /*
    title
position
facebook
instagram
x
linkedIn
youTube
*/
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'position_en' => 'required',
            'position_ar' => 'required',
            'image' => 'required|image|max:4096',

        ]);

        $path = ImageStore::store($request->file('image'), 'uploads/teams');

        $team = Team::create([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'position' => [
                'en' => $request->position_en,
                'ar' => $request->position_ar,
            ],
            'image' => $path,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'x' => $request->x,
            'linkedIn' => $request->linkedIn,
            'youTube' => $request->youTube,
        ]);
        flash()->success(__('admin.added'));

        return redirect()
            ->route('dashboard.teams.index');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        return view('dashboard.teams.edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'position_en' => 'required',
            'position_ar' => 'required',
            'image' => 'nullable|image|max:4096',
        ]);

        $team->update([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'position' => [
                'en' => $request->position_en,
                'ar' => $request->position_ar,
            ],
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'x' => $request->x,
            'linkedIn' => $request->linkedIn,
            'youTube' => $request->youTube ?? '',
        ]);
        if ($request->hasFile('image')) {
            delete_upload($team->image);
            $path = ImageStore::store($request->file('image'), 'uploads/teams');
            $team->update([
                'image' => $path ?? $team->image,
            ]);
        }

        //    if ($request->hasFile('image')) {
        //         delete_upload($statistic->image);
        //         $path = ImageStore::store($request->file('image'), 'uploads/statistics');
        //         $statistic->update(['path' => $path]);
        //     }

        flash()->success(__('admin.updated'));

        return redirect()
            ->route('dashboard.teams.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        delete_upload($team->image);
        $team->delete();

        flash()->success(__('admin.deleted'));

        return redirect()
            ->route('dashboard.teams.index');
    }
}

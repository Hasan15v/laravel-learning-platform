<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Track;
use Illuminate\Http\Request;

class Trackcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tracks=Track::with('users')->orderBy('id','desc')->paginate(15);
        return view('admin.tracks.index',compact('tracks'));
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>['required','min:2','max:30'],
        ]);


        if(Track::create(['name'=>$request->name]))
        {
           return redirect('/tracks/index')->withstatus('Save Track Successfully');
        }
        else
        {
           return redirect('/tracks/index')->withstatus('Save Track Faild');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */

     public function FindId($id)
    {
        $tracks=Track::findOrFail($id);
        return view('admin.Tracks.edit',compact('tracks'));
    }
    public function update(Request $request, string $id)
    {

         $request->validate([
            'name'=>['required','min:2','max:30'],
        ]);

        if($request->has('name'))
        {
               $track = Track::findOrFail($id);
               $track->name=$request->name;
        }
        

        if($track->isDirty())
             {
            $track->save();
            return redirect('/tracks/index')->withStatus('Track successfully updated.');
        }
        else {
            return redirect('/tracks/index/')->withStatus('Nothing Changed.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Track::destroy($id);
         return redirect()->back()->with('Success','Delete Track has Successfully');
    }
}

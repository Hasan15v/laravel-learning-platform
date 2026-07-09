<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $videos =Video::orderBy('id','desc')->paginate(15);
        return view('admin.Videos.index',compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.Videos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|min:4|max:50',
            'link'=>'required|url',
            'course_id'=>'required|integer'
        ]);

        $video=Video::create($request->all());

        if($video)
        {
            return redirect('/Videos/index')->withstatus(__('Save Video Successfully'));
        }
        else
        {
           return redirect('/Videos/index')->withstatus(__('Save Video Faild'));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Video $video)
    {
       return view('Admin.Videos.show',compact('video'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Video $video)
    {
        return view('Admin.Videos.edit',compact('video'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Video $video)
    {
         $request->validate([
            'title'=>'required|min:4|max:50',
            'link'=>'required|url',
            'course_id'=>'required|integer'
        ]);


        if($video->update($request->all()))
        {
            return redirect('/Videos/index')->withstatus(__('Update Video Successfully'));
        }
        else
        {
           return redirect('/Videos/index')->withstatus(__('Update Video Faild'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Video $video)
    {
        $video->delete();
        return redirect('/Videos/index')->withstatus(__('Delete Video Successfully'));
    }
}

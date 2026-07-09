<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Photo;
use App\Models\Quizz;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses=Course::orderby('id','desc')->paginate(15);
        return view('admin.courses.index',compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rule=[
            'title'=>'required|min:5|max:50',
            'status'=>'required|integer|in:0,1',
            'link'=>'required|url',
            'track_id'=>'required|integer'
        ];

        $request->validate($rule);

        $course=Course::create($request->except('image'));

        if($course)
            {
                if($file=$request->file('image'))
                {
                     $filename = $file->getClientOriginalName();
                     $fileextension = $file->getClientOriginalExtension();
                     $file_to_store = time() . '_' . explode('.', $filename)[0] . '_.'.$fileextension;

                    if($file->move('image',$file_to_store))
                        {
                            Photo::create([
                                'filename'=>$file_to_store,
                                 'photoable_id' => $course->id,
                                 'photoable_type' => \App\Models\Course::class,
                            ]);
                        }

                }
             return  redirect('/Course/index')->withstatus(__('Save Course Successfully'));
            }
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('Admin.Courses.show',compact('course'));
    }

     public function createvideo(Course $course)
    {
        return view('Admin.Courses.createvideo',compact('course'));
    }

     public function createquiz(Course $course)
    {
        return view('Admin.Courses.createquiz',compact('course'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return view('Admin.Courses.edit',compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $rule=[
            'title'=>'required|min:5|max:50',
            'status'=>'required|integer|in:0,1',
            'link'=>'required|url',
            'track_id'=>'required|integer'
        ];

        $request->validate($rule);

        $course->update($request->all());
        
        if($file=$request->file('image'))
        {
                 
            $filename = $file->getClientOriginalName();
            $fileextension = $file->getClientOriginalExtension();
            $file_to_store = time() . '_' . explode('.', $filename)[0] . '_.'.$fileextension;

            
           
        if($file->move('image',$file_to_store))
            {
                if($course->photo)
                {
                    $photo=$course->photo;
                    $filename = $photo->filename;
                    unlink('images/'.$filename);

                    $photo->filename = $file_to_store;
                    $photo->save();
                }
                else
                {
                Photo::create([
                    'filename'=>$file_to_store,
                    'photoable_id' => $course->id,
                    'photoable_type' => \App\Models\Course::class,
                ]);
                }
            }

        }
        return  redirect('/Course/index')->withstatus(__('Update Course Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Course $course)
{
     if($course->photo)
    {
        $filename = $course->photo->filename;
        if(file_exists(public_path('image/'.$filename))) {
            unlink(public_path('image/'.$filename));
        }
        $course->photo->delete();  
    }

    $course->delete();
    
    return redirect('/Course/index')->with('success', 'Course successfully deleted.');
}
}

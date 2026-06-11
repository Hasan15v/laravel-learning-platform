<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\User;

class UserProfileController extends Controller
{
    public function show()
    {
        return view('Admin.user-profile');
    }

     public function index(User $model)
    {
          $users=User::where('Admin_ID',0)->orderBy('id','desc')->paginate(15);
          return view('admin.users.index',['users'=>$users]);

    }
    

  public function createuser()
    {
        return view('admin.users.create');
    }

    

    public function store(Request $req)
    {
        $attributes=$req->validate([
            'username'=>['required','max:255','min:2'],
            'email'=>['required','email','unique:users'],
            'password'=>['nullable','min:8','confirmed']
        ]);

       if(!empty($attributes['password']))
        {
           $attributes['password'] =bcrypt($attributes['password']);
        }

        User::create($attributes);

        return redirect('/users/index')->withstatus(__('User Add Compelet Successfully'));
    }

    public function FindId($id)
    {
        $user=User::findOrFail($id);
        return view('admin.users.edit',compact('user'));

    }
   public function update(Request $req, $id)
    {
        $user=User::findOrFail($id);

        $at=$req->validate([
            'username'=>['required','max:50','min:2'],
            'email'=>['required','email',Rule::unique('users')->ignore($id)],
            'password'=>['nullable','min:8','confirmed']
            ]);
            $user->update($at);

            return redirect('/users/index')->withStatus(__('User updated successfully'));

    }

     public function destroy($id)
    {
       User::findOrFail($id)->delete();
       return redirect('/dashboard')->with('success', 'User deleted successfully');
    }

}

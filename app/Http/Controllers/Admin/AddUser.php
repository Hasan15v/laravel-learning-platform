<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest as RequestsUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Http\Middleware\owner;


class AddUser extends Controller
{

    
    public function index(User $model)
    {
         $admin_id=Auth::user()->id;
          $users=User::where('Admin_ID',1)->whereNotIn('id',[$admin_id])->orderBy('id','asc')->paginate(15);
          return view('admin.admins.index',['users'=>$users]);

    }
   
    public function createadmin()
    {
        return view('admin.admins.create');
    }

    

    public function store(RequestsUserRequest $req,User $model)
    {
        $model->create($req->merge(['password' => Hash::make($req->get('password')),'Admin_ID'=>1])->all());
        return redirect('/admin/index')->withStatus(__('admin successfully created'));
    }

    public function FindId($id)
    {
        $admin=User::findOrFail($id);
        return view('admin.admins.edit',compact('admin'));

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

            return redirect('/admin/index')->withStatus(__('Admin updated successfully'));

    }

    public function destroy($id)
    {
       User::findOrFail($id)->delete();
       return redirect('/admin/index')->with('success', 'User deleted successfully');
    }

 

}

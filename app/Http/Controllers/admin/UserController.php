<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\model\Role;
use App\Model\User;
use App\model\Permission;

use App\Authorizable;

class UserController extends Controller
{
    use Authorizable;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->data['users'] = User::latest()->paginate(10);
        return view('admin.users.index',$this->data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->data['roles'] = DB::table('roles')->select('name','id')->get();
        return view('admin.users.form',$this->data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($request);
        $this->validate($request,[
            'name'=>'required|string|min:3|unique:users,name',
            'email'=>'required|string|min:3|email|unique:users',
            'password'=>'required|string|min:5',
            'role'=>''
        ]);
        $request['password'] = Hash::make($request->password);
        //dd($inputValidate['password']);
        DB::transaction(function() use($request){
            if($user = User::create($request->except('role','permission')))
            {
                $this->syncPermissions($request,$user);

                $request->session()->flash('pesan',"New user added");
            }
            else
            {
                 $request->session()->flash('pesan',"Unable to create user");   
            }
        });
        //User::create($inputValidate);
        return redirect()->route('users.index');
    }

    private function syncPermissions(Request $request, $user)
    {
        // Get submitted role
        $roles = $request->get('role',[]);
        $permission = $request->get('permission',[]);

        // Get the role
        $roles = Role::find($roles);

        // check for current role changes
        if($user->hasAllRoles($roles))
        {
            // reset all direct permissions for user
            $user->permission()->sync([]);
        }
        else
        {
            // handle permissions
            $user->syncPermissions($permission);
        }

        $user->syncRoles($roles);

        return $user;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        //$user = User::findOrFail($id);
        //$this->authorize('update',$user);
        $this->data['user'] = $user;
        $this->data['roles'] = DB::table('roles')->select('name','id')->get();
        $this->data['role'] = $user->roles->pluck('id')->first();
        //dd($this->data['role']);
        return view('admin.users.form',$this->data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        //$user = User::find($id);
        //$this->authorize('update',$user);
        $this->validate($request,[
            'name'=>'required|string|min:3|unique:users,name',
            'email'=>'required|string|min:3|email|unique:users,email,'.$user->id,
            'password'=>'required|string|min:5',
            'role'=>''
        ]);
        $inputValidate['password'] = Hash::make($request->password);

        DB::transaction(function() use($request,$user){
            $user->fill($request->except('roles','permission','password'));

            if($request->get('password'))
            {
                $user->password = Hash::make($request->password);
            }

            $user->save();
            $request->session()->flash('pesan',"User has been saved");
        });

        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        //$user = User::findOrFail($id);
        //$this->authorize('delete',$user);
        if($user->hasRole('admin'))
        {
           $request->session()->flash('pesan','Unable to remove an Admin user');
           return redirect('/admin/users'); 
        }
        $user->delete();
        //$request->session()->flash('pesan',"User has been deleted");
        return redirect()->route('users.index')->with('pesan','User has been delete');
    }
}

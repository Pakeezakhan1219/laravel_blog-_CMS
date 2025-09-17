<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use App\Models\Permission;


class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles=Role::all();
        return view('admin.roles.index' , compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([  //call method or access the value of object 
            'name' => ['required'],
        ]);


       Role::create([
         'name'=> Str::ucfirst(request('name')),    //assign key to value we use => this
         'slug' => Str::of(Str::lower(request('name')))->slug('-')
       ]);
       return back();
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
    public function edit(Role $role)
    {  $permissions=Permission::all();
       return view('admin.roles.edit' , compact('role', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {

         $role->name  = Str::ucfirst(request('name'));
        $role->slug = Str::of(request('name'))->slug('-');

        if($role->IsDirty('name')){
           Session::flash('updated-role' , 'The role has been updated!');
            $role->save();
        }
         else{
              Session::flash('updated-role' , 'Nothing to update!');
         }
     
      

      return redirect()->route('admin.roles');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
    $role->delete();
    Session::flash('delete-role' ,'The Role has been deleted');
    return back();
    }

      public function attach(Role $role){
    $role->permissions()->attach(request('permission'));
    return back();

    }
     public function detach(Role $role){
    $role->permissions()->detach(request('permission'));
    return back();

}
}

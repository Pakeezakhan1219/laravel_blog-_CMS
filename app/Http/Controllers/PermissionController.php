<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;


class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   $permissions=Permission::all();
       return view('admin.permissions.index', compact('permissions'));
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


       Permission::create([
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
    public function edit(Permission $permission)
    {
        $permissions=Permission::all();
       return view('admin.permissions.edit' , compact( 'permission'));
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request,Permission $permission)
    {

         $permission->name  = Str::ucfirst(request('name'));
        $permission->slug = Str::of(request('name'))->slug('-');

        if($permission->IsDirty('name')){
           Session::flash('updated-permission' , 'The Permission has been updated!');
            $permission->save();
        }
         else{
              Session::flash('updated-permission' , 'Nothing to update!');
         }
     
      

      return redirect()->route('admin.permissions');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
    Session::flash('delete-permission' ,'The Permission has been deleted!!');
    return back();
    }
}

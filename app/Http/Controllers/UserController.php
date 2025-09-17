<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {    $users = User::all();
        return view('admin.users.index' , compact('users'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show( User $user , Role $role)
    {    
            $roles = Role::all();
        return view('admin.users.profile', compact('user', 'roles'));
         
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
    public function update(User $user)
    {    
        $inputs = request()->validate([
           'username' => ['required', 'string', 'max:255', 'alpha_dash'],
            'name' =>['required','string', 'max:255'],
            'email' =>['required','email', 'max:255',],
            'avatar' =>['file'],
            'password' => ['nullable', 'min:6', 'confirmed', 'max:50'],
        ]);

        
        if(request('avatar')){

           $inputs['avatar'] = request('avatar')->store('images', 'public');

        }

       $user->update($inputs);
       return back();

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {  
    $user->delete();
    Session::flash('message' ,'The user has been deleted');
    return back();
    }

    public function attach(User $user){
    $user->roles()->attach(request('role'));
    return back();

    }

    public function dettach(User $user){
    $user->roles()->detach(request('role'));
    return back();

    }

}

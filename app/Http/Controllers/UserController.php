<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{

  protected $rules = [
             'name' => 'required|string|min:3,max:20',
             'email' => ['required','email','unique:users,email'],
             'password' => 'required'];
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $search = $request->input('search');

        if(!$search)
            {
          $users = DB::table('users')->paginate(50);
             
            } else {

           $users = DB::table('users')
            ->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->paginate(50);
               
            }

        $count = DB::table('users')->count();


        return view('users.index', compact('users','count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $validated =$request->validate($this->rules, [
            'name.required' => 'الإسم مطلوب'
         ]);

        $user = DB::table('users')->insert($validated);

        if($user)
            {

                Session::flash("success","User $request->name Has Been Added Successfully!");

                return redirect()->route('users.index');
            }


            return 'Failed to add user';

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
         $user = DB::table('users')->find($id);

        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validated = $request->validate([
    'name' => 'required',
    'email' => 'required|email|unique:users,email,' . $id,
], [
    'name.required' => 'الإسم مطلوب',
    'email.required' => 'البريد الإلكتروني مطلوب',
    'email.unique' => 'هذا البريد الإلكتروني مسجل بالفعل',
]);

         $user = DB::table('users')->where('id',$id)->update($validated);

         return redirect()->route('users.index')->with("success","User $validated[name] Updated Successfully!");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $user = DB::table('users')->find($id);

        $deleted = DB::table('users')->where('id', $id)->delete();

        if($deleted)
            {
                return redirect()->route('users.index')->with("success","User $user->name Deleted Successfully!");
            }
    }
}

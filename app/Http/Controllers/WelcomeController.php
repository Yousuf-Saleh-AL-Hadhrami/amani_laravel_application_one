<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WelcomeController extends Controller
{
    public function index($id = null)
    {

    $users = DB::table('users')->where('id',$id)->get();

    //   dump("Step 4 => Routes");
    //   dump("Step 5 => Controller");

        //  $names = ["Yousuf","Amani","Abdelbasit"];

        // return view('welcome', ['names' => $names]);
        return view('welcome',compact('users'));
        //  return view('welcome')->with('names');


    }

    public function users()
    {

    }
}

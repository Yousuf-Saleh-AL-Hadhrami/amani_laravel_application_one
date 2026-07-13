<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class WelcomeController extends Controller
{
    public function index()
    {

    $users = DB::table('users')->get();

    //   dump("Step 4 => Routes");
    //   dump("Step 5 => Controller");

        //  $names = ["Yousuf","Amani","Abdelbasit"];

        // return view('welcome', ['names' => $names]);
        return view('welcome',compact('users'));
        //  return view('welcome')->with('names');


    }

 public function registerInsession()
  {
    //   $session = app('session');

    //   $session->put(['value1' => 'Yousuf', 'value2' => 'Amani']);

    //   return $session->get('value1');


    Session::put(['value1' => 'Yousuf', 'value2' => 'Amani']);


    return Session::get('value2');


  }


 public function show(string $search)
{
    // استخدام الاقتباس المزدوج لقراءة قيمة المتغير داخل النص
    $user = DB::table('users')->whereAny([
        'name'
    ], 'like', "y%$search%")->get();

    return $user;
}

}

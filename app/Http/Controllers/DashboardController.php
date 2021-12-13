<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
       // if(auth()->user()->hasAnyRole('user type 1')){
       //   return redirect()->route('user-dashboard');
       // }else{
       //   return view('dashboard');
       // }

       // return view('dashboard');
       return redirect()->route('user-dashboard');

    }

    public function menu(Request $request)
    {
      $input = $request->all();
      $name = $input['name'];
      if($name == 'hr'){
        return view('hr.menu');
      }elseif($name == 'merchandising'){
        return view('merch.menu');
      }elseif($name == 'commercial'){
        return view('commercial.menu');
      }elseif($name == 'inventory'){
        return view('inventory.menu');
      }elseif($name == 'wash'){
        return view('wash.menu');
      }else{
        return "error";
      }
    }


    
}

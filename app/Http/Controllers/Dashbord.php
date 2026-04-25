<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\Mentor;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
class Dashbord extends Controller
{
    function sidebar(){
        return view('imp.sidebar');
    }

     function dashboard(){
        return view('dashboard');
    }

    
       //get data foradmin dashboard
       public function getUserData(){
        if(Auth::check() && Auth::user()->role=='admin'){
          $userTableData=User::where('role', '!=', 'admin')->where('status',0)->get();
            //   dd($userTableData);
              return view ('dashboard',compact('userTableData'));
        }
        abort(403);
        
       }
}
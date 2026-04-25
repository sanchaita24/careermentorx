<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Mentor extends Controller
{
  
//Mentor Dashbord  show
    public function mentorDashboard()
    {
       return view('mentor.dashboard');
    }
//Mentor profile show
    public function mentorProfile()
    {
         if (Auth::user()->role !== 'mentor') {
        return redirect('/dashboard')->with('error', 'Unauthorized Access!');
    }
       return view('mentor.profile');
    }
}
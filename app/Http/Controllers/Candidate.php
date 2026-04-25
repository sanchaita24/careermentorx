<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Candidate extends Controller
{
 
//Candidate Dashbord  show
     public function candidateDashboard()
    {
       return view('candidate.dashboard');
    }

    //Candidate Profile
     public function candidateProfile()
    {
      if (Auth::user()->role !== 'candidate') {
        return redirect('/dashboard')->with('error', 'Unauthorized Access!');
    }
       return view('candidate.profile');
    }
}
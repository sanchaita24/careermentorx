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
        return view('admin.dashboard');
    }
//Admin profile 
    public function admin_profile_page()
    {
     
       return view('admin.profile');
    }
    
       //get data foradmin dashboard
       public function getUserData(){
        if(Auth::check() && Auth::user()->role=='admin'){
            $userTableData = User::where('role','!=','admin')->where('status',0)->get();

                // count using collection
                $mentorCount = $userTableData->where('role','mentor')->count();
                $candidateCount = $userTableData->where('role','candidate')->count();
    
               return view('admin.dashboard', compact('userTableData','mentorCount','candidateCount'));
                                                
              
        }
        abort(403);
        
       }
           //Admin data view
            public function admin_view(Request $request){
                    if(Auth::check() && Auth::user()->role=='admin'){
                           $AdminView = User::where('phone', $request->phone)->first();

                              return response()->json($AdminView);
                    } 
                     abort(403);                                             
            }

                    
       //mento list foradmin
       public function admin_mentor_list(){
           if(Auth::check() && Auth::user()->role=='admin'){
                 $AdminMentorList = User::where('role','mentor')->where('status',0)->get();
                 return view('admin.mentor_list', compact('AdminMentorList'));
                                                             
        }
        abort(403);
         
       }
       
       //candidate list foradmin
       public function admin_candidate_list(){
           if(Auth::check() && Auth::user()->role=='admin'){
                 $AdminCandiatedList = User::where('role','candidate')->where('status',0)->get();
                 return view('admin.candidate_list', compact('AdminCandiatedList'));
                                                             
        }
        abort(403);
         
       }
}
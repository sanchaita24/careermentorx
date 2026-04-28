<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mentor;
use App\Models\Candidate;


use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;                      
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class RegistrationControll extends Controller
{
    public function registration_form():View
    {
       return view('registration');
    }
    
            public function getCountries()
        {
            $response = Http::withHeaders([
                'X-CSCAPI-KEY' => env('CSC_API_KEY')
            ])->get('https://api.countrystatecity.in/v1/countries');

            return response()->json($response->json());
        }

        public function getStates($code)
        {
            $response = Http::withHeaders([
                'X-CSCAPI-KEY' => env('CSC_API_KEY')
            ])->get("https://api.countrystatecity.in/v1/countries/$code/states");

            return response()->json($response->json());
        }

    public function insert_data(Request $req)
    {
        /** --------------------
         * USER VALIDATION
         * -------------------*/
        $validated = $req->validate([
            'name'          => 'required|string|min:3',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:2',
            'role'          => 'required|in:admin,candidate,mentor',
            'country'       => 'required|string',
            'state'         => 'required|string',
            'phone'         => 'required|string|max:15',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $role   = $validated['role'] ?? 'admin';
        $status = ($role === 'admin') ? 1 : 0;

        /** --------------------
         * PROFILE PHOTO
         * -------------------*/
        if($req->hasFile('profile_photo')){
                $photo = $req->file('profile_photo');
                $photoName = time().'_'.$photo->getClientOriginalName();
                $photo->move(public_path('uploads'), $photoName);
        }else{
            $photoName=null;
        }
        

        /** --------------------
         * CREATE USER (ELOQUENT)
         * -------------------*/
        $user = User::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'role'          => $role,
             'country'       => $validated['country'],
             'state'         => $validated['state'],

            'phone'         => $validated['phone'] ?? null,
            'status'        => $status,
            'profile_photo' => $photoName,
        ]);

        /** --------------------
         * MENTOR DATA
         * -------------------*/
        if ($role === 'mentor') {
            $this->storeMentor($req, $user);
        }

        /** --------------------
         * CANDIDATE DATA
         * -------------------*/
        if ($role === 'candidate') {
            $this->storeCandidate($req, $user);
        }

        // return back()->with('success', 'Registration successful');
         return redirect('/login');
    }

      /** ====================
       * STORE MENTOR
       * ====================*/
      private function storeMentor(Request $req, User $user): void
      {
         $data = $req->validate([
               'bio'              => 'required|string|min:30',
               'experience_years' => 'required|integer|min:1',
               'expertise'        => 'required|string',
               'mentor_resume'    => 'nullable|mimes:pdf,doc,docx',
               'hourly_rate'      => 'required|numeric|min:10',
         ]);

         $resumeName = null;

         if ($req->hasFile('mentor_resume')) {
               $resume = $req->file('mentor_resume');
               $resumeName = time().'_'.$resume->getClientOriginalName();
               $resume->move(public_path('uploads'), $resumeName);
         }

         Mentor::create([
               'user_id'          => $user->id,
               'bio'              => $data['bio'],
               'experience_years' => $data['experience_years'],
               'expertise'        => $data['expertise'],
               'resume'           => $resumeName,
               'verified'         => 0,
               'hourly_rate'      => $data['hourly_rate'],
         ]);
      }

      /** ====================
       * STORE CANDIDATE
       * ====================*/
      private function storeCandidate(Request $req, User $user): void
      {
         Candidate::create([
               'user_id'     => $user->id,
               'education'   => $req->input('education'),
               'skills'      => $req->input('skills'),
               'career_goal' => $req->input('career_goal'),
         ]);
      }
  


    public function login_form()
    {
       return view('login');
    }


    /**========
     * login
     ==========*/
            public function login_submit(Request $request)
        {

            $request->merge([
                'email'=>strtolower($request->email)
            ]);
            $credentials = $request->only('email', 'password');
          
            $user=User::where('email',$request->email)->first();

            if(!$user){
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid credentials'
                ]);
            }
            
            if (Auth::attempt($credentials)) {
                session([
                    'login_time'=>time(),
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'user_role' => $user->role
                ]);
               
              
                // return redirect("dashboard");
                return response()->json([
                    'status' => 1,
                    'message' => 'Login success',
                    'role'=>$user->role
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid credentials'
                ]);

                // return redirect("login");
            }
        }


        //logout
        public function logout(){
                Auth::logout();        // user logout
            session()->flush();    // session clear
            return redirect('/login');
            }

}
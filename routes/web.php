<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationControll;
use App\Http\Controllers\Mentor;
use App\Http\Controllers\Candidate;
use App\Http\Controllers\Dashbord;
//Middleware declared
use App\Http\Middleware\CheckRole;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

    // Route::get('/', function () {
    //     return view('welcome');
    // });

// registration
Route::get('/login',[RegistrationControll::class,'login_form'])->name('login');
Route::get("/", function () {
    if(Auth::check()){
        return redirect('/dashboard');
    }else{
         return redirect('/login');
    }
   
});

Route::post('/login',[RegistrationControll::class,'login_submit']);
Route::get('/registration',[RegistrationControll::class,'registration_form']);
Route::post('/register', [RegistrationControll::class, 'insert_data'])->name('register.submit');

Route::get('/logout', [RegistrationControll::class, 'logout'])->name('logout');
/* imp routes */
Route::get('/sidebar',[Dashbord::class,'sidebar']);

//Admin er auth check 
Route::middleware(['auth','CheckRole:admin'])->group(function(){
    Route::get('/dashboard',[Dashbord::class,'dashboard'])->middleware('auth');
    Route::get('/dashboard',[Dashbord::class,'getUserData']);
});


Route::get('/logout',[RegistrationControll::class,'logout'])->name('logout');

//mentor part

Route::middleware(['auth','CheckRole:mentor'])->prefix('mentor')->group(function(){
    Route::get('/dashboard', [Mentor::class, 'mentorDashboard'])->name('mentor.dashboard')->middleware('auth');
    Route::get('/profile', [Mentor::class, 'mentorProfile'])->name('mentor.profile')->middleware('auth');
});

//student
Route::middleware(['auth','CheckRole:candidate'])->prefix('candidate')->group(function(){
    Route::get('/dashboard', [Candidate::class, 'candidateDashboard'])->name('candidate.dashboard')->middleware('auth');
    Route::get('/profile', [Candidate::class, 'candidateProfile'])->name('candidate.profile')->middleware('auth');
});
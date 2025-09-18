<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    
    public function index() 
    {
         return view('pages.auth.login');
    }

    public function login(Request $request)
    {
       $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required']
        ]);
        $username = $request['username'];
        $usernameLogin = substr('00000000'.$username, strlen('00000000'.$username)-8 ,8);
        $user = User::where('IDAgen',$usernameLogin)->first();
        if($user) {
           if(Hash::check($request['password'],$user->Password)) {
                Auth::guard('web')->login($user);
                request()->session()->regenerate();
                 return redirect()->intended(route('dashboard.index'));
           }
           return back()->withErrors(['password' => 'wrong password']);
        }
        

    }

    public function coming_soon()
    {
        return view('pages.authentication.coming-soon');
    }   
    
    public function create_password_basic()
    {
        return view('pages.authentication.create-password-basic');
    }   

    public function create_password_cover()
    {
        return view('pages.authentication.create-password-cover');
    }   

    public function lockscreen_basic()
    {
        return view('pages.authentication.lockscreen-basic');
    }   

    public function lockscreen_cover()
    {
        return view('pages.authentication.lockscreen-cover');
    }   

    public function reset_password_basic()
    {
        return view('pages.authentication.reset-password-basic');
    }   

    public function reset_password_cover()
    {
        return view('pages.authentication.reset-password-cover');
    }   

    public function sign_in_basic()
    {
        return view('pages.authentication.sign-in-basic');
    }   

    public function sign_in_cover()
    {
        return view('pages.authentication.sign-in-cover');
    }   

    public function sign_up_basic()
    {
        return view('pages.authentication.sign-up-basic');
    }   

    public function sign_up_cover()
    {
        return view('pages.authentication.sign-up-cover');
    }   

    public function two_step_verification_basic()
    {
        return view('pages.authentication.two-step-verification-basic');
    }   
    
    public function two_step_verification_cover()
    {
        return view('pages.authentication.two-step-verification-cover');
    }   
    
    public function under_maintenance()
    {
        return view('pages.authentication.under-maintenance');
    }   

}

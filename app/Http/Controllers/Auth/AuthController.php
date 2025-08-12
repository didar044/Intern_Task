<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
      public function userLogin(){
       return view('auth.userLogin');
   }

   public function login(LoginRequest $request){

       $credentials = $request->validated();
       if(Auth::attempt($credentials)){
        return redirect('dashboards')->with('success', 'WelCome To Our Admin Panel');
       }
       return redirect()->back()->with('success', 'Email or Passwoard is wrong . plz try again');
   }

   public function userRegister(){
       return view('auth.userRegister');
   }

   public function userCreate(AuthRequest $request){
            $validated=$request->validated();
            $validated['password']=Hash::make($validated['password']);
            $user=User::create($validated);
            Auth::login($user);
            return redirect('dashboards')->with('success', 'Successfully Registered');
   }
   public function logout(){
     Auth::logout();
     return redirect('loginpage')->with('success','You have been logged out successfully. See you soon!');
   }
}

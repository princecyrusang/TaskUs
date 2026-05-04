<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function showForm(){
        return view('register');
    }

    public function handleRegistration(Request $request){
        $validated = $request->validate([
            'firstName' => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            'lastName' => 'required|alpha',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'passwordConfirmation' => 'required|same:password',
            'contactNo' => 'required|numeric|digits:11',
            'college' => 'required',
            'program' => 'required',
        ]);

        return redirect()->route('register.summary')->with('userData', $request->except('password', 'passwordConfirmation'));
    }
    
    public function showSummary(){
        if (!session('userData')){
            return redirect()->route('register.form');
        }
        return view('summary');
    }
}

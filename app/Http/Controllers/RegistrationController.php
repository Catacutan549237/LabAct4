<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    
    public function showForm()
    {
        
        return view('registration.register');
    }

    
    public function submitForm(Request $request)
    {
       
        $validatedData = $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|email|unique:users,email|max:255', 
            'password' => 'required|confirmed|min:8',
        ]);

      
        return view('registration.success', [
            'name'  => $validatedData['name'],
            'email' => $validatedData['email'],
        ]);
    }
}
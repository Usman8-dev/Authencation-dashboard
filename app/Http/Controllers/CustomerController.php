<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:my_customer,email',
            'password' => 'required|confirmed|min:6',
        ]);

        // $user = CustomerModel::create($data);

        $user = CustomerModel::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if ($user) {
            return redirect()->route('showLoginForm');
        }
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6', 
        ]);

        if (Auth::attempt($data)) {
            return redirect()->route('showDashboard');
        } else {
            return redirect()->route('showLoginForm');
        }
    }

    public function logout()
    {
       Auth::logout();
        return redirect()->route('showLoginForm');
        
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store()
    {
        // tode

        // dd(request());
        $validatedAttributes = request()->validate([
            'first_name' => ['required'],
            'surname' => ['required'],
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', Password::min(6)],
        ]);

        // dump("po walidacji");
        $user = User::create([
            'first_name' => $validatedAttributes['first_name'],
            'surname' => $validatedAttributes['surname'],
            'email' => $validatedAttributes['email'],
            'password' => Hash::make($validatedAttributes['password']),
            'type_id' => 3,
        ]);
        // dump("po stworzeniu");

        Auth::login($user);

        // dump("po logowaniu");
        return redirect('/');
    }
}

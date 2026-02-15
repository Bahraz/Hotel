<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    public function show()
    {
        // dd(Auth::user());
        return view('components.user-profile', [
            'authUser' => Auth::user(),
        ]);
    }

    public function update($id)
    {
        
        $user = User::findOrFail($id);
        if (request('password')) {
            $data = request()->validate([
                'first_name' => ['required'],
                'surname' => ['required'],
                'email' => ['required', 'email', 'max:254'],
                'password' => ['required', Password::min(6), 'confirmed'],
            ]);
        } else {
            $data = request()->validate([
                'first_name' => ['required'],
                'surname' => ['required'],
                'email' => ['required', 'email', 'max:254'],
            ]);
        }

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);

        if(Auth::user()['type_id']==1 && Auth::user()['user_id']!=$id){
        return redirect('/admin')->with("Zaktualizowano profil użytkownika");
        }
        

        return redirect('/')->with("Zaktualizowano profil użytkownika");

    }
}

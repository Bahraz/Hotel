<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class adminController extends Controller
{
    public function show(){
    return view('components.admin-user-list', ['users'=>User::all()]);
    }

    public function userEditPage($id){
        $user = User::findOrFail($id);
        // dd($user);
        return view('components.admin-user-edit', ['user'=>$user]);
    }
    
}

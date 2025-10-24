<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //

public function create(Request $request)
{


$request->validate([
    "name"=>"required",
    "email"=>"required",
    "password"=>"required"
]);


$user = User::create(
      ["name"=>$request->name,
    "email"=>$request->email,
    "password"=>Hash::make($request->password)]
);
return response()->json($user);

}


public function balance($id)
{

$user = User::findOrFail($id);
return response()->json(['balance'=>$user->balance]);
}

}

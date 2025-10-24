<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;

class TransactionController extends Controller
{
  public function add(Request $request)
{


$request->validate([
    "user_id"=>"required",
    "amount"=>"required",
    "type"=>"required",
      "description"=>"required",  
]);

$transaction = Transaction::create($request->all());
$user=User::find($request->user_id);


switch($request->type){
case 'deposit':$user->balance+=$request->amount; break;
case 'earn':$user->balance+=$request->amount; break;
case 'withdraw':$user->balance-=$request->amount; break;
case 'spend':$user->balance-=$request->amount; break;
}

$user->save();
return response()->json($transaction);


}


public function list($user_id){
$transaction = Transaction::where('user_id',$user_id)->get();
return response()->json($transaction);
}




}

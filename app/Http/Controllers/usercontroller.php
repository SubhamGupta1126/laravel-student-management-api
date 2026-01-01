<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\user;

class usercontroller extends Controller
{
    function signup(Request $request){
        $a = Validator::make($request->all(),[
            'name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if($a->fails()){
            return $a->errors();
        }else{
            $request->password = bcrypt($request->password);
            $b = user::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>$request->password
            ]);
            return "user signup successful";
        }
    }

    function login(Request $request){
        $a = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if($a->fails()){
            return $a->errors();
        }else{
            $user = user::where('email',$request->email)->first();
            if(!$user || !Hash::check($request->password,$user->password)){
                return "Wrong Email or Password";
            }else{
                $token = $user->createToken('myapp')->plainTextToken;
                return ["Token"=>$token,"Result"=>"Successful"];
            }
        }
    }
}

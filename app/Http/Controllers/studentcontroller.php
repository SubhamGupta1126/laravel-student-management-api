<?php

namespace App\Http\Controllers;
use App\Models\student;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class studentcontroller extends Controller
{
    function list(){
        return student::paginate(2);
    }

    function add(Request $request){
        $a = Validator::make($request->all(),[
            'name'=>'required|string',
            'age'=>'required|integer',
            'dept'=>'required'
        ]);
        if($a->fails()){
            return $a->errors();
        }else{
            $a = student::create([
                'name'=>$request->name,
                'age'=>$request->age,
                'dept'=>$request->dept
            ]);
            return "Student added successfuly";
        }
    }

    function search(Request $request){
        $a = student::where('dept','like',"%$request->dept%")->get();
        return $a;
    }

    function update(Request $request){
        $a = student::where('id',$request->id)->update($request->all());
        return "Record Updated Successfuly";
    }

    function delete(Request $request){
        $a = student::destroy($request->id);
        return "Record Deleted Successfuly";
    }
}

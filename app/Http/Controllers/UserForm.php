<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Multi_form;
class UserForm extends Controller
{
    public function index(){
        return view('form.step1');
    }

    public function poststep1(Request $request){
        $validation = $request->validate([
            'name'=>'required',
            'city'=>'required',
            'number'=>'required|min:10|max:10',     
        ]);

         session ([
            'name'=>$request->name,
            'city'=>$request->city,
            'number'=>$request->number,
        ]);
        
  if(session()){
      return redirect()->route('index')->with('success', 'Step 1 has been saved successfully!');
  }else{
  return redirect()->route('index')->with('error', 'Invalid Input !');
    }
}

    public function step2(){
        return view ('form.step2');
    }

    public function poststep2(Request $request){
        $validation = $request->validate([
             'country'=>'required|alpha',
             'subject'=>'required', 
        ]);

        session([
            'country'=>$request->country,
            'subject'=>$request->subject,
        ]);

        return redirect()->route('step2')->with('success','Step 2 form has been saved');
    }

     public function step3(){
        return view ('form.step3');
    }

    public function poststep3(Request $request){
        $validation = $request->validate([
             'pincode'=>'required|max:6|min:6',
             'age'=>'required|max:2|min:2', 
        ]);

        session([
            'pincode'=>$request->pincode,
            'age'=>$request->age,
        ]);

        return redirect()->route('step3')->with('success','Step 3 form has been saved');
    }


      public function step4(){
        return view ('form.step4');
    }

    public function poststep4(Request $request){
       
        Multi_form::create([
            'name'=> session('name'),
            'age'=> session('age'),
            'country'=> session('country'),
            'subject'=> session('subject'),
            'city'=> session('city'),
            'number'=> session('number'),
            'pincode'=> session('pincode'),
        ]);

       
 
    return redirect()->route('index')->with('success','Step 4 form has been saved ....Thank You');
     
    }

}

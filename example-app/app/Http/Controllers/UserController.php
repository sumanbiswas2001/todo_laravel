<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
  //  public function userdata(){
  //    return view('show');
  //  }

   public function insartdata(Request $request){
    $name=$request->name;
    $phone=$request->phone;
    $email=$request->email;
    $file=$request->file('image');

    $filename=date('Y-m-d_His').'-'.$file->getClientOriginalName();
    $file->move(public_path('upload'),$filename);


    $alldata=[
      'Name' => $name,
      'Email' =>$email,
      'Phone' =>$phone,
      'Image' =>$filename,

    ];
$id = DB::table('users')->insertGetId($alldata);

if ($id) {
    $rows = DB::table('users')->get();
    return redirect('home')->with('msg success', ' Data Isart success');
} else {
    return redirect('home')->with('msg', 'Something went wrong');
}


   }

   public function showprofile($id){
    $rows=DB::table('users')->where('Id',$id)->first();
      if ($rows) {
        return view('showrofile')->with('success', 'User deleted successfully!');
    } else {
        return redirect()->back()->with('error', 'User not found!');
    }
}

public function 

};


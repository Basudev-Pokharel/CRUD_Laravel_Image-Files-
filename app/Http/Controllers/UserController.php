<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $data=User::all();
    //    return $data;
       return view('home',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return "Create goes her";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
'image'=>'required'
        ]);
        $file=$request->image;
        $file_name=time().$file->getClientOriginalName();
        $path=$request->image->storeAs('image',$file_name,'public');
        if($path){
            User::create([
                'user_file'=>$path
            ]);
        }
        return redirect('/user')->with('status','File uploaded Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user=User::find($id);
        return view('update',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
      $user=User::find($id);
//delete
$image_path=public_path('storage/'.$user->user_file);
if(file_exists($image_path)){
    @unlink($image_path);
}
      //update
      if($request->hasFile('image')){
        $file_name=time().$request->image->getClientOriginalName();
        $path=$request->image->storeAs('image',$file_name,'public');
        $user->user_file=$path;
        $user->save();
        return redirect('/user')->with('status','Updated successfully');
      }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user=User::find($id);
        $user->delete();
        $path=public_path('storage/'.$user->user_file);
        if(file_exists($path)){
            @unlink($path);
        }
        return redirect('/user')->with('status','Deletion successfull');
    }
    
}

<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }

    public function login_post(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);


        $remember_me = isset($request->remember) ? true : false ;

        $user = User::where(['email' => $request->email])
            ->first();

                if (Auth::attempt($credentials,$remember_me)) {
                    
                    $token = $user->createToken('authToken')->plainTextToken;
                    session()->put('token', $token);
                 
                    return  redirect()->route('admin.home')->with([ 'user' => $user ]);
    
                }
                else{
                 
                     return redirect()->back()->withErrors(['message'=> 'الايميل أو كلمة المرور غير صحيحين'])->withInput();
        
                }
            }

    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('admin.login');
    }
    
    
    public function profile()
    {
        $admin = Auth::user();
        return view('auth.profile',['admin'=>$admin]);
    }
    
    public function updateBasicInfo(Request $request)
    {
        $request->validate([
            "username" => "required",
            "profileimg" => "mimes:png,jpg,jpeg|max:2000000",
        ]);
        
        auth()->user()->update([
           "name" => $request->username,    
        ]);
        
        if ($request->hasFile('profileimg')) {
            
            $image = $request->file('profileimg');
            $image_name = $image->hashName();
            $file_name = 'admins/'.date("Y").'/'.date("m").'/'.$image_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($image));
            $image_path = $file_name;
            
            auth()->user()->update([
               "profile_img" => $image_path,    
            ]);
        }
        
        return redirect()->back()->with('success','Change your info successfully');
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            "newpassword" => "string|min:8|max:190",
            "currentpassword" => "string|min:8|max:190",
            "confirmpassword" => "string|min:8|max:190",
        ]);
        
       
     
             if(Hash::check($request->currentpassword,auth()->user()->password)){
                 
                auth()->user()->update([
                    'password'=>Hash::make($request->newpassword)
                ]);
                
                Auth::logout();
                return redirect()->route('admin.login');
            }else{
                return redirect()->back()->with('success','Your current password not correct');
            }  
      
        
    }
   
    public function updateEmail(Request $request){
        
        $request->validate([
            'currentemail'=>"required|email|exists:users,email",
            'newemail'=>"required|email|unique:users,email,".auth()->user()->id
        ]);
        
        auth()->user()->update([
            'email'=>$request->newemail
        ]);
        
        return redirect()->back()->with('success','Successfully update email');
    }
    
}

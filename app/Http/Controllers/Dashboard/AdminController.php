<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AdminController extends Controller
{
    //
        //
        public function create()
        {
            if(!auth()->user()->can('add-admin'))abort(403);
            $roles = Role::all();
            $page_name = trans('dashboard.add_admin');
            return view('admins.create',["page_name"=>$page_name,'roles'=>$roles]);
        }

        public function show($id)
        {
            $admin = User::findOrFail($id);
            $table_name = __('dashboard.view_admin');
            return view('admins.view', ['admin'=>$admin,'table_name'=>$table_name]);
        }

        public function edit($id)
        {
            if(!auth()->user()->can('edit-admin'))abort(403);
            $admin = User::findOrFail($id);
            $roles_this = $admin->roles->pluck('name')->all();
            $roles = Role::all();
            $page_name = trans('dashboard.edit_admin');
            return view('admins.edit', ['admin'=>$admin,'page_name'=>$page_name,'roles_this'=>$roles_this,'roles'=>$roles]);
        }

        public function store(Request $request)
        {
            if(!auth()->user()->can('add-admin'))abort(403);
            // dd($request->name,$request->phone,$request->email,$request->password,$request->roles);
            $validated = $request->validate([
                    'name' => ['required', 'string', 'min:3'],
                    'email'         => ['required', 'email','unique:users,email,null,null,type,admin'],
                    'phone'         => ['required','unique:users,phone,null,null,type,admin'],
                    'password'      => ['required', 'string', 'min:8']
                ]
            );

            $user = User::create([
                'name' => [
                    "en" => $request->name,
                    "ar" => $request->name,
                ],
                "reference_id" => mt_rand(10000000, 99999999),
                "birth_date" => Carbon::now(),
                "type" => 'admin',
                "active" => '1',
                "is_verified" => '1',
                'phone' => $request->phone,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
            ]);

                $user->assignRole($request->roles);
                $user->save();

            return redirect()->route('admin.admins')->with('success', 'add admin successfully');

        }

        public function update(Request $request, $id)
        {
            if(!auth()->user()->can('edit-admin'))abort(403);
            $user = User::findOrFail($id);

            $request->validate([
                'email' => ['required',   Rule::unique('users','email')->where('type','admin')->ignore($user->id)],
                'name' => ['required', 'string', 'min:3'],
                'phone' => ['required', Rule::unique('users','phone')->where('type','admin')->ignore($user->id)],
            ]);

            // $r=$user->roles;
            $r = $user->roles->pluck('name')->all();
             //  dd( $roles);
            //  $user->syncRoles($r);
             foreach($r  as $rr){
               $user->removeRole($rr);
             }

            $user->assignRole($request->roles);
            
            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email'     => $request->email,
            ]);

            return redirect()->route('admin.admins')->with('success', 'edit admin successfully');
        }



        public function update_password(Request $request){
            $request->validate([
                'old_password'=>"required|string|min:8|max:190",
                'password'=>"required|string|confirmed|min:8|max:190"
            ]);
            if(Hash::check($request->old_password, auth()->user()->password)){
                auth()->user()->update([
                    'password'=>Hash::make($request->password)
                ]);
                return redirect()->back()->with('success','تم تغيير كلمة المرور بنجاح');
            }else{
                return redirect()->back()->withErrors('errors','كلمة المرور الحالية التي أدخلتها غير صحيحة');
            }
        }

        public function update_email(Request $request){
            $request->validate([
                'old_email'=>"required|email",
                'email'=>"required|email|confirmed|unique:users,email,".auth()->user()->id
            ]);
            auth()->user()->update([
                'email'=>$request->email
            ]);
            return redirect()->back()->with('success','تمت عملية تغيير البريد الالكتروني بنجاح');
        }

        public function destroy($id)
        {
            $user = User::findOrFail($id);
            if($user->delete())
            {
              return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);
            }
        }

           public function update_info(Request $request){
            //   dd($request->all());
            $admin = Auth::user();
            // dd($admin);
            // $validate =   $request->validate([
            //         'name'=>"required",
            //         'profile_img' => 'mimes:png,jpg,jpeg|max:2000000',
            //     ]);

                // dd($admin);

            if ($request->hasFile('image')) {

                    $image = $request->file('image');
                    $image_name = $image->getClientOriginalName();
                    $image->move(public_path('/images/admins'),$image_name);
                    $image_path = url("/images/admins/" . $image_name);
                    $admin->update([
                        'profile_img' => $image_path
                    ]);
            }

            $admin->update([
                'name' => [
                    "en" => $request->name,
                    "ar" => $request->name,
                ],
            ]);

            return redirect()->back()->with('success',trans('dashboard.edit_message'));
        }

        public function profile()
        {
            $admin = Auth::user();
            return view('auth.profile',['admin'=>$admin]);
        }

        public function updateToken(Request $request)
        {
            try{
                $request->user()->update(['fcm_token'=>$request->token]);
                return response()->json([
                    'success'=>true
                ]);
            }catch(\Exception $e){
                report($e);
                return response()->json([
                    'success'=>false
                ],500);
            }
        }

        public function get_notification()
        {
            //$notifications =  auth()->user()->unreadNotifications;
            $notifications = Auth::user()->unreadNotifications()->limit(3)->get();
            //$notification =  Notification::where(['notifiable_id'=>Auth::user()->id,'read_at'=>null])->limit(3)->get();
            $notifications_count = auth()->user()->unreadNotifications->count();
            return response()->json(['notifications'=> $notifications,'count'=>$notifications_count]);
        }
}

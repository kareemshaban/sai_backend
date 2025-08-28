<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Events\GeneralSendEvent;
use App\Events\PresenceChannelEvent;


class UserController extends Controller
{
    public function index(Request $request)
    {
        if(!auth()->user()->can('list-user'))abort(403);
        
        $page_name = trans('dashboard.users');

        if ($request->ajax()) {

            $data = User::where('type','user')->get();

            return DataTables::of($data)
                ->editColumn('name', function ($data) {
                    return $data->name;
                })
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('active',function($data){
                    if($data->active == "0")
                    {
                        return '<span class="badge bg-danger">'.trans('dashboard.blocked').'</span>';
                    }
                    else{
                        return '<span class="badge bg-primary">'.trans('dashboard.active').'</span>';
                    }
                })
                ->addIndexColumn()
                ->addColumn('reports',function($data){
                    //icon-checkbox-checked
                    $reports_btn = '<a href="'.route('admin.reports',["type"=>"user","id"=>$data->id]).'" class="badge bg-purble badge-pill">'.Report::where('type','user')->where('reportable_id',$data->id)->count().'</a>';
                    return $reports_btn;
                })
                ->addColumn('action', function($data){

                     $block_btn = auth()->user()->can('block-user') ? '
                        <a href="'. ($data->active == '1' ? route('admin.blocked.user',["id"=>$data->id,"type"=>"user"]) : route('admin.unblocked.user',["id"=>$data->id,"type"=>"user"])) .'" class="dropdown-item">
                        <i class="'. ($data->active == '1' ? "ph-user-minus me-2" : "ph-user-plus me-2") .' "></i>
                        '. ($data->active == '1' ? trans('dashboard.block-user') : trans('dashboard.unblock-user')) .'
                        </a>' : '';
            
                        $view_btn = auth()->user()->can('edit-user') ?  '<a href="" class="dropdown-item">
                        <i class="ph-eye
                        me-2"></i>
                        '.trans('dashboard.show').'
                        </a>' : '';
            
                        return '<div class="d-inline-flex">
                        <div class="dropdown">
                            <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ph-list"></i>
                            </a>
            
                            <div class="dropdown-menu dropdown-menu-end" style="">
            
                                '.$block_btn.'
                
                                '.$view_btn.'
            
                            </div>
                        </div>
                    </div>';
                  
                })
                ->rawColumns(['action','active','reports'])
                ->make(true);
        }

        return view('users.index',['page_name'=>$page_name ]);
    }
    
    
    public function usersV1(Request $request)
    {
        if(!auth()->user()->can('list-user'))abort(403);

            if ($request->ajax())
            {

                                $columns = array(
                                                    0 =>'id',
                                                    1 => 'reference_id',
                                                    2 => 'name',
                                                    3 => 'profile_img',
                                                    4 => 'phone',
                                                    5 =>  'created_at',
                                                    6 => 'active',
                                                    7 => 'reports',
                                                    8 => 'action',
                                                );

                                $totalData = User::count();

                                $totalFiltered = $totalData;

                                $limit = $request->input('length');
                                $start = $request->input('start');
                                $order = $columns[$request->input('order.0.column')];
                                $dir = $request->input('order.0.dir');

                                if(empty($request->input('search.value')))
                                {
                                    $posts = User::offset($start)
                                                ->limit($limit)
                                                ->orderBy($order,$dir)
                                                ->get();
                                }
                                else {
                                    $search = $request->input('search.value');

                                    $res = User::where('id','LIKE',"%{$search}%")
                                                ->OrWhere('reference_id','LIKE',"%{$search}%")
                                                ->OrWhere('name','LIKE',"%{$search}%")
                                                ->OrWhere('phone','LIKE',"%{$search}%");


                                    $posts =    $res
                                                    ->offset($start)
                                                    ->limit($limit)
                                                    ->orderBy($order,$dir)
                                                    ->get();

                                    $totalFiltered = $res->count();
                                }

                                $data = array();
                                if(!empty($posts))
                                {
                                    foreach ($posts as $post)
                                    {
                                        $show =  "";
                                        $edit =  "";

                                        $nestedData['id'] = $post->id;
                                        $nestedData['reference_id'] =  '<span class="bg-dark py-1 px-2 rounded"><span class="text-white">'.$post->reference_id.'</span></span>' ;
                                        $nestedData['name'] = mb_strimwidth($post->name, 0, 50, "...");

                                        $nestedData['profile_img'] =
                                                   '<div class="d-flex align-items-center">
                                                        <a href="#" class="mr-3">
                                                            <img src="'.$post->profile_img.'" width="32" height="32" alt="">
                                                        </a>
                                                    </div>';

                                        $nestedData['gold_value'] = $post->gold_value;
                                        $nestedData['phone'] = $post->phone;

                                        $nestedData['reports'] = '<a href="'.route('admin.reports',["type"=>"user","id"=>$post->id]).'" class="badge bg-purple badge-pill">'.Report::where('type','user')->where('reportable_id',$post->id)->count().'</a>';

                                        $nestedData['active'] = $post->active == "0" ? '<span class="badge bg-danger">'.trans('dashboard.blocked').'</span>'
                                        : '<span class="badge bg-primary" style="background-color:#78C4F1!important">'.trans('dashboard.active').'</span>';


                                            // $nestedData['body'] = substr(strip_tags($post->body),0,50)."...";
                                            $nestedData['created_at'] = date('j M Y h:i a',strtotime($post->created_at));



                                            $block_btn = ( auth()->user()->can('block-user') && auth()->user()->id != $post->id ) ? '
                                            <a id="user_'.$post->id.'" href="#" class="activate-btn dropdown-item">
                                            <i id="blocked-badge" class="'.($post->active == '1' ? "ph-user-minus me-2" : "ph-user-plus me-2") .' "></i>
                                            '. ($post->active == '1' ? trans('dashboard.block-user') : trans('dashboard.unblock-user')) .'
                                            </a>' : '';

                                            $view_btn = auth()->user()->can('edit-user') ?  '<a href="'.route('admin.user.show',["id"=>$post->id]).'" class="dropdown-item">
                                            <i class="ph-eye
                                            me-2"></i>
                                            '.trans('dashboard.show').'
                                            </a>' : '';

                                            $edit_gold_btn = auth()->user()->can('edit-user') ?  '<a id="val_'.$post->id.'" href="#" class="dropdown-item edit-btn">
                                            <i class="ph-note-pencil
                                            me-2"></i>
                                            '.trans('dashboard.add_gold').'
                                            </a> <input type="hidden" id="gold_val_user_'.$post->id.'" value="'.$post->gold_value.'">' : '';



                                        $actionBtn = '<div class="d-inline-flex">
                                            <div class="dropdown">
                                                <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ph-list"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-end" style="">'

                                                .$block_btn
                                                .$view_btn
                                                .$edit_gold_btn.

                                                '</div>
                                            </div>
                                        </div>';

                                        $nestedData['action'] =  $actionBtn;

                                        $data[] = $nestedData;
                                    }
                                }

                                $json_data = array(
                                            "draw"            => intval($request->input('draw')),
                                            "recordsTotal"    => intval($totalData),
                                            "recordsFiltered" => intval($totalFiltered),
                                            "data"            => $data
                                            );

                        return json_encode($json_data);
            }

        return view('users.index',["page_name"=>trans('dashboard.users')]);
    }


    public function admins(Request $request)
    {
       if(!auth()->user()->can('list-admin'))abort(403);
        $page_name = trans('dashboard.admins');
         
         $auth_id = auth()->user()->id;
         
        if ($request->ajax()) {

            $data = User::where('type','admin')->where('id','<>',$auth_id)->get();

            return DataTables::of($data)
                ->editColumn('name', function ($data) {
                    return $data->name;
                })
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('active',function($data){
                    if($data->active == "0")
                    {
                        return '<span class="badge bg-danger">'.trans('dashboard.blocked').'</span>';
                    }
                    else{
                        return '<span class="badge bg-primary">'.trans('dashboard.active').'</span>';
                    }
                })
                ->addIndexColumn()
                ->addColumn('action', function($data){

                    $blocked_btn_route = $data->active == 1 ? 'admin.blocked.user' : 'admin.unblocked.user';
                    $icon = $data->active == 1 ? 'ph ph-user-plus':'ph ph-user-minus';

                    $edit_btn = auth()->user()->can('edit-admin') ? '<a href="'.route('admin.admin.edit',$data->id).'" class="list-icons-item text-success mr-1"><i class="ph ph-pencil-line"></i></a>' : '';
                    $block_btn = auth()->user()->can('block-admin') ? '<a href="#" id="user_'.$data->id.'" class="activate-btn list-icons-item text-primary mr-1"><i class="'.$icon.'"></i></a>' : '';
                    $delete_btn = auth()->user()->can('delete-admin') ? '<a id="alert_'.$data->id.'" href="#" class="list-icons-item text-danger mr-1 delete-btn"><i class="ph ph-trash "></i></a>' : '';

                    $actionBtn = '<div class="list-icons">'
                    .$edit_btn.
                    $block_btn
                    .$delete_btn.
                    '</div>';

                    return $actionBtn;
                })
                ->rawColumns(['action','active'])
                ->make(true);
        }

        return view('admins.index',['page_name'=>$page_name ]);
    }


    public function blocked_user($id)
    {
         $user = User::findOrFail($id);
         if( $user->active == 1){
            $user->active = 0;
         }else{
            $user->active = 1;
         }

         $user->save();

         return response()->json(["success" => true,"active"=>$user->active,"message" => trans('dashboard.edit_message')]);
    }

    public function unblocked_user($id,$type)
    {
         $user = User::findOrFail($id);
         $user->active = 1;
         $user->save();
         if($type == "company")
         {
            $route_name = 'admin.companies';
         }
         elseif($type == "technical")
         {
            $route_name = 'admin.technicals';
         }
         elseif($type == 'user'){
            $route_name = 'admin.users';
         }
         else{
            $route_name = 'admin.admins';
         }

         return redirect()->route($route_name)->with('success',"unblocked user successfully");
    }

    public function destroy($id)
    {
        if(!auth()->user()->can('delete-user'))abort(403);

        $user = User::findOrFail($id);

        if($user->delete())
        {
            return response()->json(['message'=>trans('dashboard.delete_message')]);
        }
    }
    
    
    public function updateGoldValue(Request $request)
    {
        $user = User::findOrFail($request->id);
        
        if($user)
        {
            
            $user->increment('gold_value',$request->gold_value);
            
            //send event
            $data = [
               "user_id" =>  $user->id,
               "refrence_id" => $user->reference_id,
               "user_name" => $user->name,
               "gold_value" => $user->gold_value,
               "profile_img" => $user->profile_img
            ];
            
            broadcast(new PresenceChannelEvent($data,'user.'.$user->id,"update.goldvalue"))->toOthers();
                
            return response()->json(['success'=>true,'message'=>trans('dashboard.update_message')]);
        }
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $page_name = trans('dashboard.user_info');
        return view('users.view',['page_name'=>$page_name,'user'=>$user]);
    }
}

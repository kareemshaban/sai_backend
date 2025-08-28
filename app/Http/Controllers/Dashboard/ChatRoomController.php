<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ChatRoom;
use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;


class ChatRoomController extends Controller
{
    //
    public function index(Request $request)
    {
       if(!auth()->user()->can('list-chatroom'))abort(403);

        if ($request->ajax())
        {

                            $columns = array(
                                                0 =>'id',
                                                1 => 'reference_id',
                                                2 =>  'room_name',
                                                3 => 'country',
                                                4 => 'members_count',
                                                5 => 'created_at',
                                            );

                            $totalData = ChatRoom::count();

                            $totalFiltered = $totalData;

                            $limit = $request->input('length');
                            $start = $request->input('start');
                            $order = $columns[$request->input('order.0.column')];
                            $dir = $request->input('order.0.dir');

                            if(empty($request->input('search.value')))
                            {
                                $posts = ChatRoom::with('owner')->with('owner.country')->with('chat_tag')->with('roomLevel')->offset($start)
                                             ->limit($limit)
                                             ->orderBy($order,$dir)
                                             ->get();
                            }
                            else {
                                $search = $request->input('search.value');
                                
                                if(app()->getLocale() == 'ar')
                                {
                                     $res =  ChatRoom::with('owner')->with('owner.country')->with('chat_tag')->with('roomLevel')->where('id','LIKE',"%{$search}%")
                                                ->Orwhere('reference_id','LIKE',"%{$search}%")
                                                ->Orwhere('room_name','LIKE',"%{$search}%")
                                                ->OrWhereHas('owner',function($q) use($search){
                                                    $q->where('name->ar','LIKE',"%{$search}%")
                                                    ->OrWhereHas('country',function($q) use($search){
                                                        $q->where('name->ar','LIKE',"%{$search}%");
                                                    });
                                                 })
                                                 ->orWhereHas('chat_tag',function($q) use($search){
                                                     $q->where('name->ar','LIKE',"%{$search}%");
                                                 })
                                                 ->orWhereHas('roomLevel',function($q) use($search){
                                                     $q->where('name','LIKE',"%{$search}%");
                                                 });
                                }
                                else{
                                $res =  ChatRoom::with('owner')->with('owner.country')->with('chat_tag')->with('roomLevel')->where('id','LIKE',"%{$search}%")
                                                ->Orwhere('reference_id','LIKE',"%{$search}%")
                                                ->Orwhere('room_name','LIKE',"%{$search}%")
                                                ->OrWhereHas('owner',function($q) use($search){
                                                    $q->where('name','LIKE',"%{$search}%")
                                                    ->OrWhereHas('country',function($q) use($search){
                                                        $q->where('name','LIKE',"%{$search}%");
                                                    });
                                                 })
                                                 ->orWhereHas('chat_tag',function($q) use($search){
                                                     $q->where('name','LIKE',"%{$search}%");
                                                 })
                                                 ->orWhereHas('roomLevel',function($q) use($search){
                                                     $q->where('name','LIKE',"%{$search}%");
                                                 });
                                }
                                                 
                                $posts =       $res
                                                ->withCount('chatroom_members')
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
                                    $nestedData['room_name'] = mb_strimwidth($post->room_name, 0, 10, "...");
                                    
                                    $nestedData['room_level_id'] = $post->roomLevel->name;
                                    
                                    $nestedData['room_image'] =  '<div class="d-flex align-items-center">
                                                    <a href="#" class="mr-3">
                                                        <img src="'.$post->owner->profile_img.'" width="32" height="32" alt="">
                                                    </a>
                                                </div>';

                                    $nestedData['reports'] = '<a href="'.route('admin.reports',["type"=>"room","id"=>$post->id]).'" class="badge bg-danger rounded-pill">'.Report::where('type','room')->where('reportable_id',$post->id)->count().'</a>';

                                    $nestedData['total_gold'] = $post->total_gold;
                                    $tag = $post->chat_tag != null ? $post->chat_tag->name : "-";
                                    $nestedData['owner_id'] = $post->owner->name;
                                    $nestedData['tag_id'] = '<span class="badge bg-purple">'.'#'.$tag.'</span>' ;
                                    $nestedData['country'] = $post->owner->country != null ? $post->owner->country->name : "-";
                                    $nestedData['members_count'] = $post->chatroom_members_count == null ? 0 : $post->chatroom_members_count;
                                                

                                    // $nestedData['body'] = substr(strip_tags($post->body),0,50)."...";
                                    $nestedData['created_at'] = '<span class="fw-lighter">'.date('j M Y h:i a',strtotime($post->created_at)).'</span>' ;


                                    $view_btn = auth()->user()->can('view-chatroom') ? '<a href="'.route('admin.room.details',["id"=>$post->id]).'" class="text-primary">
                                    <i class="ph ph-eye me-2"></i>
                                    
                                    </a>' : '';

                                    $delete_btn = auth()->user()->can('delete-chatroom') ? '
                                    <a id="alert_'.$post->id.'" href="#" class="dropdown-item delete-btn text-danger">
                                      <i class="ph ph-trash me-2"></i>
                                    </a>' : '';


                                    $actionBtn = 
                                           '<div class="d-inline-flex">
											   '.$view_btn.'
                                               '.$delete_btn.'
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

        return view('rooms.index',["page_name"=>trans('dashboard.rooms')]);
    }
    
    public function roomDetails(Request $request,$room_id)
    {
        if(!auth()->user()->can('view-chatroom'))abort(403);


         $room = ChatRoom::where("id",$room_id)->withCount('chatroom_members')->withCount('chatroom_admins')->first();
         
        if ($request->ajax())
        {

                            $columns = array(
                                        
                                                0 => 'reference_id',
                                                1 => 'phone',
                                            );

                            $totalData = $room->chatroom_members->count();
                            
                            $user_ids = $room->chatroom_members->pluck('user_id');

                            $totalFiltered = $totalData;

                            $limit = $request->input('length');
                            $start = $request->input('start');
                            $order = $columns[$request->input('order.0.column')];
                            $dir = $request->input('order.0.dir');

                            if(empty($request->input('search.value')))
                            {
                                $posts = User::whereIn('id',$user_ids)
                                             ->offset($start)
                                             ->limit($limit)
                                             ->orderBy($order,$dir)
                                             ->get();
                            }
                            else {
                                $search = $request->input('search.value');

                                $posts =    User::whereIn('id',$user_ids)
                                                ->where('id','LIKE',"%{$search}%")
                                                ->Orwhere('reference_id','LIKE',"%{$search}%")
                                                ->Orwhere('name','LIKE',"%{$search}%")
                                                ->offset($start)
                                                ->limit($limit)
                                                ->orderBy($order,$dir)
                                                ->get();

                                $totalFiltered = User::whereIn('id',$user_ids)
                                                ->where('id','LIKE',"%{$search}%")
                                                ->Orwhere('reference_id','LIKE',"%{$search}%")
                                                ->Orwhere('name','LIKE',"%{$search}%")
                                                 ->count();
                            }

                            $data = array();
                            if(!empty($posts))
                            {
                                foreach ($posts as $post)
                                {
                                    $show =  "";
                                    $edit =  "";

                                    $nestedData['reference_id'] =  '<span class="bg-dark py-1 px-2 rounded"><span class="text-white">'.$post->reference_id.'</span></span>' ;
                                    
                                    $nestedData['details'] =  '<div class="d-flex align-items-center">
        											<a href="#" class="d-block me-3">
        												<img src="'.$post->profile_img .'" width="40" height="40" class="rounded-circle" alt="">
        											</a>
        
        											<div class="flex-fill">
        												<a href="#" class="fw-semibold">'.$post->name.'</a>
        												<div class="fs-sm text-muted">
        												'.$post->created_at.'
        												</div>
        											</div>
        										</div>';
                                      
                            
                                   $nestedData['phone'] = $post->phone; 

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
         
         
         return view('rooms.view',["page_name"=>trans('dashboard.room_details'),"room"=>$room]);
         
         
    }


    public function destroy($id){

        if(!auth()->user()->can('delete-chatroom'))abort(403);

        $room = ChatRoom::findOrFail($id);

        // if($category->subcategories->count()>0)
        // {
        //      return redirect()->route('admin.categories')->with('error',"can not delete this category");
        // }
        // else{

            if($room->delete())
            {
                return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);

            }
        // }
    }

}
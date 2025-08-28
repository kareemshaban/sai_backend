<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Country;
use App\Models\ChatRoom;
use App\Models\ChatRoomMember;
use App\Models\Tag;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\CountryResource;
use App\Http\Resources\ChatRoomCardResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\MyRoomResource;
use App\Http\Resources\TagResource;
use App\Http\Resources\ChatMemberCardResource;
use App\Http\Resources\FamouseRoomResource;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Session\Session;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
        
        $authorizationHeader = request()->header('Authorization');
        
        if(isset($authorizationHeader)) {
            $this->middleware('auth:sanctum');
            $this->middleware('user.active');
        }
    }
    
    
    public function discoveryPage()
    {
        $countries = Country::where('is_active',1)->orderBy('is_famous','desc')->orderBy('sort_order','desc')->get()->take(8);
        $tags = Tag::where('is_active',1)->orderBy('sort_order','asc')->get();
        
        $data = [
            "countries"=>CountryResource::collection($countries),
            "tags" => TagResource::collection($tags),
        ];
        
        return $this->helper->sendResponse($data,'discovery page');
    }

    public function getAllTags()
    {
        $tags = Tag::where('is_active',1)->orderBy('sort_order','asc')->get();

        return $this->helper->sendResponse(TagResource::collection($tags),'discovery page');
    }
    
    public function filterRoomDiscoveryPage(){
        
        $country_id = request('country_id');
        $tag_id = request('tag_id');
        $rooms = null;
        
        if(isset($country_id))
        {
            $rooms = ChatRoom::withCount('chatroom_members')
                            ->with('owner')
                            ->whereHas('owner',function($q) use($country_id){
                                $q->where('country_id',$country_id);
                            })
                            ->paginate(20)->withQueryString();
            
        }
        
        if(isset($tag_id)){
            $rooms = ChatRoom::withCount('chatroom_members')->where('tag_id',$tag_id)->paginate(20)->withQueryString();
        }
        
        return 
        
        $this->helper->sendResponseWithSuccess(["data" => ChatRoomCardResource::collection($rooms), "pagination" => new PaginationResource($rooms) ],"rooms results",true); 

        //ChatRoomCardResource
    }
    
    public function countriesList()
    {
        $countries = Country::where('is_active',1)->orderBy('is_famous','desc')->get(); 
        return $this->helper->sendResponse(CountryResource::collection($countries),'countries list');
    }
    
    public function famousRoomsOld()
    {
        $data_1 = DB::table('user_gifts')
        ->where('user_gifts.created_at','>=', Carbon::now()->subDay())
        ->join('gifts','user_gifts.gift_id','=','gifts.id')
        ->select('chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
        ->groupBy('chat_room_id')
        ->orderBy('total','desc');


        $arr = $data_1->pluck('chat_room_id');


        $rooms1 = DB::table('user_gifts')
        ->whereNotIn('chat_room_id',$arr)
        ->where('user_gifts.created_at','<', Carbon::now()->subDay())
        ->join('gifts','user_gifts.gift_id','=','gifts.id')
        ->select('chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
        ->groupBy('chat_room_id');

      

        $rooms2 = DB::table('chatrooms')
                  ->whereNotIn('chatrooms.id',$rooms1->pluck('chat_room_id'))
                  ->select('chatrooms.id as chat_room_id',DB::raw('chatrooms.online_users_count as total'))
                  ->groupBy('chatrooms.id');


         //$data_2 = $rooms1->paginate(20);
        $data_2 = $rooms1->union($rooms2)->orderBy('total','desc')->paginate(20);
    

         $data_1 = $data_1->get();
         

        return $this->helper->sendResponseWithSuccess(["rooms_1" => FamouseRoomResource::collection($data_1) , "rooms_2" => [ "data" => FamouseRoomResource::collection($data_2) , "pagination" => new PaginationResource($data_2) ] ],"famous rooms results",true); 

    }

    public function famousRooms()
    {
        // $data_1 = DB::table('user_gifts')
        // ->where('user_gifts.created_at','>=', Carbon::now()->subDay())
        // ->join('gifts','user_gifts.gift_id','=','gifts.id')
        // ->select('chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
        // ->groupBy('chat_room_id')
        // ->orderBy('total','desc');


        // $arr = $data_1->pluck('chat_room_id');


        $rooms1 = DB::table('user_gifts')
        ->where('user_gifts.created_at','<', Carbon::now()->subDay())
        ->Orwhere('user_gifts.created_at','>=', Carbon::now()->subDay())
        ->join('gifts','user_gifts.gift_id','=','gifts.id')
        ->select('chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
        ->groupBy('chat_room_id')
        ->orderBy('total','desc')
        ->pluck('chat_room_id')->toArray();


        $rooms2 = DB::table('chatrooms')
                ->select('chatrooms.id as chat_room_id','chatrooms.total_gold as total')
                ->orderBy('total','desc')
                ->pluck('chat_room_id')->toArray();

        $arr_total = $rooms1 + $rooms2;
        $orders_rooms = array_unique($arr_total);
        $sortedIds = implode(',', $orders_rooms);

        $data = ChatRoom::whereIn('id',$orders_rooms)->orderByRaw("FIELD(id, {$sortedIds})")->paginate(20);

        return $this->helper->sendResponseWithSuccess([ "data" => FamouseRoomResource::collection($data) , "pagination" => new PaginationResource($data)],"famous rooms results",true);
    }

    
   //public function save
    
    public function searchRoomsNUsers()
    {
       $searchTerm = request('term') ?? " ";
       $searchTerm = preg_replace( "/[^\x{0600}-\x{06FF}a-zA-Z0-9_.-]/u"," ", $searchTerm);
 
    
       
      
       $searchType = request('type');
       
       $data = [];
       $paginate_data = [];
       
       if($searchTerm != " "){

           if($searchType == 'user'){
               $users = User::select(['id','reference_id','profile_description','profile_img','name'])
                            ->withCount('posts')
                            ->where('reference_id', 'like', '%'.$searchTerm.'%')
                            ->orWhere(function($query) use($searchTerm){
                                
                                $query->where(DB::raw('LOWER(REPLACE(json_extract(`name`, "$.en")," ",""))'), 'like', '%'.str_replace(' ','',strtolower($searchTerm)).'%')
                                      ->Orwhere(DB::raw('LOWER(REPLACE(json_extract(`name`, "$.ar")," ",""))'), 'like', '%'.str_replace(' ','',strtolower($searchTerm)).'%');
                            })
                            ->orderBy('posts_count', 'desc')
                            ->paginate(15)->withQueryString();
                            
                        $data = UserResource::collection($users);    
                        $paginate_data = $users;
           }else{
               
               if($searchType == 'room')
               {
                  $rooms =  ChatRoom::with('chat_tag')
                                    ->withCount('chatroom_members')
                                    ->where('reference_id', 'like','%'.$searchTerm.'%')
                                    ->orWhere(function($query) use($searchTerm){
                                        $query->where(DB::raw('LOWER(REPLACE(`room_name`," ",""))'), 'like', '%'.str_replace(' ','',strtolower($searchTerm)).'%');
                                      })
                                    ->orderBy('chatroom_members_count', 'desc')
                                    ->paginate(15)->withQueryString();
                                    
                    $data =   ChatRoomCardResource::collection($rooms);   
                    $paginate_data = $rooms;
               }
           }
                    
                    
           return $this->helper->sendResponseWithSuccess(["data" => $data , "pagination" => new PaginationResource($paginate_data) ],"users search results",true); 
        }
        else{

             return $this->helper->sendResponseWithSuccess([ ],"no results",true); 
        }
    }
    
    public function test($room_id)
    {
             $user = Auth::user();
             $room = ChatRoom::find($room_id);
             $members =  $room->chatroom_admins->pluck('user_id');
             
             if($user->id == $room->owner->id)
             {
                 dd("jkjkjk");
                 return true;
             }
             
             else{
                return count($members) > 0 ? $members->contains($user->id) : false;
             }
    }
    
    //mine section room
    
    //my room
    public function getMyRoom()
    {
       $auth_user = Auth::user();
       $data = null;
       
       if($auth_user->chat_owner())
       {
           $data = new MyRoomResource($auth_user->chat_owner());
       }
       
       return $this->helper->sendResponseWithSuccess($data,"my room",true); 
    }
    
    //new room has auth
    public function newRoomsList()
    {
        $chat_rooms = ChatRoom::withCount('chatroom_members')
                               ->orderBy('created_at','desc')
                               ->orderBy('chatroom_members_count','desc')
                               ->paginate(20)->withQueryString();
        
       $data = ChatRoomCardResource::collection($chat_rooms);          
       
       return $this->helper->sendResponseWithSuccess(["data" => $data , "pagination" => new PaginationResource($chat_rooms) ],"new chat rooms",true); 

    }
    
    public function membersRoomsList()
    {
        $auth_user = Auth::user();
        $data = null;
        
        $chat_member_rooms = ChatRoomMember::with('chatroom')
                                        ->where('type','member')
                                        ->where('user_id',$auth_user->id)
                                        ->distinct('chat_room_id')
                                        ->paginate(20)->withQueryString();
                                
       
       if($chat_member_rooms->count() > 0)
       {
           $data = ChatMemberCardResource::collection($chat_member_rooms);
       }
       
       return $this->helper->sendResponseWithSuccess(["data" => $data , "pagination" => new PaginationResource($chat_member_rooms) ],"member rooms list",true); 
    }
    
    
    //with auth
    public function guestRoomsList()
    {
        if(auth()->check()){
            $auth_user = Auth::user();
            $data = null;
            $chat_guests_rooms =  ChatRoomMember::with('chatroom')
                                            ->where('type','guest')
                                            ->where('user_id',$auth_user->id)
                                            ->distinct('chat_room_id')
                                            ->paginate(20)
                                            ->withQueryString();
           
           if($chat_guests_rooms->count() > 0)
           {
               $data = ChatMemberCardResource::collection($chat_guests_rooms);
           }
       
        return $this->helper->sendResponseWithSuccess(["data" => $data , "pagination" => new PaginationResource($chat_guests_rooms) ],"member rooms list",true); 
      }
      else{
          
           $chat_rooms = ChatRoom::withCount('chatroom_members')
                       ->orderBy('created_at','desc')
                       ->orderBy('chatroom_members_count','desc')
                       ->take(6)
                       ->get();
                       
           $data = ChatRoomCardResource::collection($chat_rooms);                
                       
          return $this->helper->sendResponseWithSuccess($data,"rooms list",true); 

      }
    }
    
    
    
    public function popularRooms()
    {
        if(auth()->check())
        {
            $auth_user = Auth::user();
            
            $country = $auth_user->country_id;
            
            if($country != null){
            
                $chat_rooms = ChatRoom::withCount('chatroom_members')
                ->whereHas('owner',function($query) use($country) {
                    $query->where('country_id',$country); 
                })
                ->orderBy('total_gold','desc')
            
                ->paginate(20)->withQueryString();
            }
            else{
              $chat_rooms = ChatRoom::withCount('chatroom_members')
                   ->orderBy('total_gold','desc')
                
                   ->paginate(20)->withQueryString();
            }
            
            
        }
        else
        {
            $chat_rooms = ChatRoom::withCount('chatroom_members')
                      
                       ->orderBy('total_gold','desc')
                  
                       ->paginate(20)->withQueryString();
        }
        
        $data = ChatRoomCardResource::collection($chat_rooms);                
                       
        return $this->helper->sendResponseWithSuccess(["data" => $data , "pagination" => new PaginationResource($chat_rooms) ],"popular rooms list",true); 
    }

    public function popularRoomsV1()
    {
        $auth_user = Auth::user();
        $country = $auth_user->country_id;

       

        $data = $country != null ? DB::table('user_gifts')
        ->join('users','user_gifts.from_id','=','users.id')
        ->where('users.country_id','=',$country) : DB::table('user_gifts');

       

        $data = $country != null ? DB::table('chatrooms')
        ->join('users' ,'chatrooms.owner_id','=','users.id')
        ->where('users.country_id','=',$country) : DB::table('chatrooms');

        $data1 = $data->join('user_gifts' ,'chatrooms.id','=','user_gifts.chat_room_id');

        $rooms =  $data1->join('gifts','user_gifts.gift_id','=','gifts.id')
                  ->select('chatrooms.id as chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                  ->groupBy('chatrooms.id')
                  ->orderBy('total','desc');

      
          
        $rooms = $rooms->paginate(20); 

        $data3 = FamouseRoomResource::collection($rooms);                
                       
       return $this->helper->sendResponseWithSuccess(["data" => $data3 , "pagination" => new PaginationResource($rooms) ],"popular rooms list",true); 

    }


    public function buyCoins()
    {
        if(auth()->check())
        {
            $user = auth()->user();

            $session = new Session();
            $session->set('user',$user);
            return redirect()->route('coins.form')->with('user',$user);

        }else{
            //?no auth 
            return redirect()->route('coins.form');
        }
    }

}
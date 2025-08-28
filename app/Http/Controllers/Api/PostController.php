<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\PostCollectionResource;
use App\Http\Resources\PaginationResource;
use App\Models\User;
use App\Models\Post;
use App\Models\BlockedUser;
use App\Models\PostLike;
use App\Models\FriendRequest;
use App\Models\PostAttachment;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ProfileVisitorCollectionResource;
use App\Http\Resources\ProfileVisitorResource;
use App\Http\Resources\FriendRequestCollectionResource;
use App\Http\Resources\FriendRequestResource;
use App\Http\Resources\FriendSenderCollectionResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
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
    
    public function post(Request $request)
    {
        $auth_user = Auth::user();
        
         
        $validator = Validator::make($request->all(),[
         'content' => 'nullable|max:500',
         'images.*' => 'mimes:jpg,jpeg,png,svg,gif,webp',
         
        ],[
           "images.mime" => trans('api.mimes_image'),
        ]);
        
        if($validator->fails()){
            
            return $this->helper->sendError($validator->errors(),'validation errors', $code = 200);
        }


        try {
            DB::beginTransaction();
            // database queries here
            $post = Post::create([
                "user_id" => $auth_user->id,
                "content" => $request->content,
            ]);
            
            
            
            
            if($request->has('images')){
                
                //add image to post
                $images=$this->handlefileUpload($request);
                
                foreach($images as $image)
                {
                    $post_img = new PostAttachment();
                    $post_img->path = $image;
                    $post_img->post_id = $post->id;
                    $post_img->save();
                }
            }
            
            $video_path = null;
            $video_thumbnail_path = null;

            $video_path = null;
            $video_thumbnail_path = null;
            
            if($request->has('video')){

                if($request->has('video_thumbnail')){
                
                    $video_thumbnail = $request->file('video_thumbnail');
        
                    $path = Storage::disk('s3')->putFileAs('posts/videos/'.date("Y").'/'.date("m"),$video_thumbnail,$request->video_thumbnail->hashName());
                    $video_thumbnail_path = $path;

                }
                                    
                
                $video = $request->file('video');
           
                $path_v = Storage::disk('s3')->putFileAs('posts/videos/'.date("Y").'/'.date("m"),$video,$request->video->hashName());
                $video_path = $path_v;


                $post->update([
                    "video" => $video_path,
                    "video_thumbnail" => $video_thumbnail_path,
               ]);
                
            }

            if($request->has('mentions')){
                
                $mentions = $request->mentions;
                
                foreach($mentions as $m)
                {
                    $mentions = PostMention::create([
                       "post_id" => $post->id,
                       "user_id" => $m
                    ]); 
                    
                    //send notifications to mentions
                }
    
            }

                DB::commit();
                
                    $notify_data = [
                        "title_en" => __('api.new_post',[],'en'),
                        "title_ar" => __('api.new_post',[],'ar'),
                        "message_en" => __('api.new_post_message',[],'en'),
                        "message_ar" =>  __('api.new_post_message',[],'ar'),
                        "type" => "post",
                    ];
                    
                    DB::table('friend_requests')->orderBy('id')->where('sender_id',$auth_user->id)->where('is_accepted',1)->chunk(50, function ($friends) use($notify_data) {
                        foreach ($friends as $friend) {
                            
                            $user = User::find($friend->reciever_id);
                            
                            $notify_data['id'] = $friend->reciever_id;
                            $notify_data['image'] = $user->profile_img;
                            $notify_data['message_en'] = __('api.new_post_message',[],'en').' '.$user->name;
                            $notify_data['message_ar'] = __('api.new_post_message',[],'ar').' '.$user->name;
                            
                            $this->helper->sendNotification($notify_data,$friend->reciever_id);
                        }
                    });
         
        } catch (\PDOException $e) {
            // Woopsy
            DB::rollBack();
        }
        
       return $this->helper->sendResponseWithSuccess(null,trans('api.post_successfully'),true); 
    }
    
    public function handlefileUpload(Request $request){
            $fileNameToStore=null;
            $images=[];
            $name=array();


            if($request->hasfile('images'))
            {
                // echo "**********************";
                // var_dump($request->file('image'));


                    foreach($request->file('images') as $file)
                    {

                        if( $file )
                        {
                                $image_name = $file->hashName();
                                $file_name = 'posts/images/'.date("Y").'/'.date("m").'/'.$image_name; 
                
                                $s3 = Storage::disk('s3');
                                $s3->put($file_name, file_get_contents($file));
                                $name[] = $file_name;
                        }

                    }
            }


        return $name;
}

   
    public function sendFriendRequest(Request $request)
    {
        $friend_id = $request->friend_id;
        $auth_user = Auth::user();

        $friend_count = env('DEFAULT_FRIENDS_COUNT');

        $user = User::find($friend_id);

        if ($user) {

            $old_request = FriendRequest::where('sender_id', $auth_user->id)
                ->where('reciever_id', $user->id)
                ->first();

            if ($old_request) {

                return $this->helper->sendResponseWithSuccess(null, trans('api.old_friend_request'), false);
            } else {

                if ($auth_user->premium_category_user != null) {


                    $friends_privilege =  $auth_user->premium_category_user->premium_category->privileges->where('premium_privilege_id', 6)->first();



                    if ($friends_privilege != null) {
                        $friend_count =  $friends_privilege->value;
                    }
                }

                //check Follows count
                $requests_count  = FriendRequest::where('sender_id', $auth_user->id)->count();



                if ($requests_count >=  $friend_count) {
                    return $this->helper->sendResponseWithSuccess(null, trans('api.friends_count_message'), false);
                }

                //    $block_list = BlockedUser::where('user_id',$user->id)->pluck('blocked_id');

                //    $block_list = count($block_list) > 0 ? $block_list : [];

                $block_list = BlockedUser::whereIn('user_id', [$user->id, $auth_user->id])
                    ->whereIn('blocked_id', [$user->id, $auth_user->id])
                    ->first();

                if ($block_list) {
                    return $this->helper->sendResponseWithSuccess(null, trans('api.friend_block'), false);
                } else {

                    $friendRequest = FriendRequest::create([
                        "sender_id" =>  $auth_user->id,
                        "reciever_id" => $user->id
                    ]);

                    $follower=FriendRequest::where('sender_id', $user->id)
                ->where('reciever_id', $auth_user->id)
                ->first();
                if($follower){
                 $friendRequest->update([
              "is_accepted" => 1,
          ]);
           $follower->update([
              "is_accepted" => 1,
          ]);
                }



                    $data = [
                        "followers" => $friendRequest->reciever->followers_count(),
                    ];

                    //send notification to reciever_id

                          $notify_data = [
                    "title_en" => "{$auth_user->name} Follow you",
                    "title_ar" => "{$auth_user->name} تابعك",
                    "message_en" => "{$auth_user->name} Follow you",
                    "message_ar" => "{$auth_user->name} تابعك",
                    "image" => $auth_user->profile_img,
                    "type" => "profile",
                    "id" => (string) $auth_user->id,
                ];
                $this->helper->sendNotification($notify_data, $user->id);


                    return $this->helper->sendResponseWithSuccess($data, trans('api.send_request_successfully'), true);
                }
            }
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.not_found_user'), false);
        }
    }
    
   public function friendRequestList()
   {
       
        
        $auth_user = Auth::user();
        return $this->helper->sendResponseWithSuccess(new FriendRequestCollectionResource(FriendRequestResource::collection($auth_user->friend_requests())) ,"Follows list",true); 
   }
   
   public function removeAllRequests()
   {
       $auth_user = Auth::user();
       $friendRequest = FriendRequest::where('reciever_id',Auth::user()->id)->get();
   }
   
   public function friendsList()
   {
        $auth_user = Auth::user();

        $friends = FriendRequest::with('sender')->where('reciever_id',$auth_user->id)->where('is_accepted',1);

        if(request('term') != ""){
        $searchTerm = request('term') ?? " ";
        $searchTerm =  preg_replace( "/[^\x{0600}-\x{06FF}a-zA-Z0-9_.-]/u"," ", $searchTerm);

     
        
        if($searchTerm != " "){
            
            $friends = $friends->whereHas('sender',function($q) use($searchTerm) {
                                $q->where(DB::raw('LOWER(REPLACE(json_extract(`name`, "$.en")," ",""))'), 'like', '%'.str_replace(' ','',strtolower($searchTerm)).'%')
                                  ->Orwhere(DB::raw('REPLACE(json_extract(`name`, "$.ar")," ","")'), 'like', '%'.$searchTerm.'%')
                                  ->orWhere('reference_id','like','%'.$searchTerm.'%');
                            });
        
        
            $friend_count = $friends->count();
            $friends = $friends->paginate(20)->withQueryString();
            
            return $this->helper->sendResponseWithSuccess(["count"=>$friend_count,"list"=>new FriendRequestCollectionResource(FriendRequestResource::collection($friends))] ,"friends list",true); 
       }
       else{
             return $this->helper->sendResponseWithSuccess([ ],"no results",true); 
       }
      }else{

                
        $friend_count = $friends->count();
        $friends = $friends->paginate(20)->withQueryString();
        
        return $this->helper->sendResponseWithSuccess(["count"=>$friend_count,"list"=>new FriendRequestCollectionResource(FriendRequestResource::collection($friends))] ,"friends list",true);
        
      }
    }

    public function allFriends(){

        $auth_user = Auth::user();
        $friends = FriendRequest::with('sender')->where('reciever_id',$auth_user->id)->where('is_accepted',1);

        $friend_count = $friends->count();
        $friends = $friends->paginate(20)->withQueryString();

        return $this->helper->sendResponseWithSuccess(["count"=>$friend_count,"list"=>new FriendRequestCollectionResource(FriendRequestResource::collection($friends))] ,"friends list",true); 
   
    }
   
   public function acceptFriendRequest($id)
   {
      $friendRequest = FriendRequest::where('id',$id)->where('reciever_id',Auth::user()->id)->first();
      
      if($friendRequest)
      {
          $friendRequest->update([
              "is_accepted" => 1,
          ]);
            $newfriendRequest = FriendRequest::create([
                        "sender_id" =>  $friendRequest->reciever_id,
                        "reciever_id" => $friendRequest->sender_id
            ]);
             $newfriendRequest->update([
              "is_accepted" => 1,
          ]);
          
          
          //send notification to reciever 
        $user=Auth::user();
             $notify_data = [
                    "title_en" => 'Follow accepted',
                    "title_ar" => '  رد متابعة',
                    "message_en" => "{$user->name} Follow you And Accepted you a Friend",
                    "message_ar" => "قام برد المتابعة"."{$user->name}",
                    "image" => $user->profile_img,
                    "type" => "profile",
                    "id" => (string) $user->id,
                ];
                $this->helper->sendNotification($notify_data, $friendRequest->sender_id);
          
          return $this->helper->sendResponseWithSuccess(null,"accept Follow successfully",true); 
      }
      
      return $this->helper->sendResponseWithSuccess(null,"Follow not found",false); 
   }
   
   public function removeFriend($id)
   {
       $auth_user = Auth::user();
       $user = User::find($id);

       $friendRequest = FriendRequest::where('sender_id', $auth_user->id)
       ->where('reciever_id', $user->id)
       ->first();

        $friend = FriendRequest::where('reciever_id', $auth_user->id)
       ->where('sender_id', $user->id)
       ->first();

        if($friendRequest->reciever){
       $data = [
           "followers" => $friendRequest->reciever->followers_count() -1,
       ];}

       else{
        $data = [
            "followers" => 0,
        ];}
       

       if ($friendRequest) {
           $friendRequest->delete();
           
           if($friend)
           $friend->update(['is_accepted'=>0]);

           //send notification to reciever

             $notify_data = [
                    "title_en" => 'Follow Removed',
                    "title_ar" => 'تم الغاء المتابعة',
                    "message_en" => "{$auth_user->name} Removed you a Follow",
                    "message_ar" => "{$auth_user->name} ألغى لك طلب صداقة",
                    "image" => $auth_user->profile_img,
                    "type" => "profile",
                    "id" => (string) $auth_user->id,
                ];
               // $this->helper->sendNotification($notify_data, $user->id);

                // 
                 $notify_data = [
                    "title_en" => 'Follow Removed',
                    "title_ar" => 'تم الغاء المتابعة',
                    "message_en" => "{$user->name} Remove a Follow",
                    "message_ar" => "{$user->name} ألغيت  طلب صداقة",
                    "image" => $user->profile_img,
                    "type" => "profile",
                    "id" => (string) $user->id,
                ];
              //  $this->helper->sendNotification($notify_data, $friendRequest->reciver_id);

           return $this->helper->sendResponseWithSuccess( $data, "remove Follow successfully", true);
       }

       return $this->helper->sendResponseWithSuccess(null, "friend not found", false);
   }
   
   public function postsPage()
   {
    $filter = request()->query('filter');
    $user_id = request()->query('user_id');

    if(!isset($user_id)){
       if(auth()->check()){
             $auth_user = Auth::user();
             $friends = FriendRequest::where('sender_id',$auth_user->id)->where('is_accepted',1)->pluck('reciever_id');

             if(count($friends) > 0)
             {

                     $friend_posts = Post::whereIn('user_id',$friends)
                         ->withCount('likes')
                         ->with('mentions')
                         ->with('attachments')
                         ;


                      $posts = Post::withCount('likes')
                        ->with('mentions')
                        ->with('attachments')
                        ;


                   $results = $posts->union($friend_posts);


             }
             else{

                $results = Post::withCount('likes')
                ->with('mentions')
                ->with('attachments');
             }

       }
       else{
               $results = Post::withCount('likes')
                ->with('mentions')
                ->with('attachments');
       }

       if($filter == "most_liked")
       {
         $results  = $results->orderBy('likes_count','desc');
       }
       else if($filter == "oldest"){
        $results  = $results->orderBy('created_at','asc');
       }
       else{
          //latest
          $results  = $results->orderBy('created_at','desc');
       }

       }
       else{
        //?
            $results = Post::where('user_id',$user_id)->withCount('likes')
            ->with('mentions')
            ->with('attachments');
       }

       $results = $results->paginate(10)->withQueryString();

     return $this->helper->sendResponseWithSuccess(["data" => PostResource::collection($results), "pagination" => new PaginationResource($results) ],"posts page",true);

   }

    public function myPosts()
    {
            $user = Auth::user();

            $posts = Post::withCount('likes')
            ->where('user_id',$user->id)
            ->with('mentions')
            ->with('attachments')
            ->orderBy('created_at','desc')
            ->orderBy('likes_count','desc')
            ->paginate(10)->withQueryString(); 

            return $this->helper->sendResponseWithSuccess(["data" => PostResource::collection($posts), "pagination" => new PaginationResource($posts) ],"posts page",true); 
    }

   public function addLike($post_id)
   {
       $auth_user = Auth::user();
       $post = Post::find($post_id);
       
       $old_like = PostLike::where('user_id',$auth_user->id)
                            ->where('post_id',$post->id)
                            ->first();
       if(!$old_like){
           
            $post_like = PostLike::create([
               "user_id" => $auth_user->id,
               "post_id" => $post->id,
            ]);
        
         return $this->helper->sendResponseWithSuccess(null,"add like successfully",true); 
       }
       else{
          return $this->helper->sendResponseWithSuccess(null,trans('api.no_like_message'),true);
       }
   }
   
   public function removeLike($post_id)
   {
       $auth_user = Auth::user();
       $post = Post::find($post_id);
       
       $old_like = PostLike::where('user_id',$auth_user->id)
                            ->where('post_id',$post->id)
                        ->first();
                            
         if($old_like)
         {
             $old_like->delete();
             return $this->helper->sendResponseWithSuccess(null,"remove like successfully",true);
         }
         else{
                  return $this->helper->sendResponseWithSuccess(null,"no like",true);
         }
   }
   
   public function userSearchPage()
   {
            $searchTerm = request('term');
            
            $lang = request()->header('accept-language')!=null ? request()->header('accept-language') : "en";

       
            $users = User::select(['id','reference_id','profile_img','name'])
                        ->withCount('posts')
                        ->where('reference_id', 'like', '%'.$searchTerm.'%')
                        ->orWhere(function($query) use($searchTerm){

                            $query->where('name->en', 'like', '%'.$searchTerm.'%')
                                  ->orWhere('name->ar', 'like', '%'.$searchTerm.'%');
                        })
                        ->orderBy('posts_count', 'desc')
                        ->paginate(15)->withQueryString();    
                    
        return $this->helper->sendResponseWithSuccess(["data" => UserResource::collection($users), "pagination" => new PaginationResource($users) ],"users search results",true);  
   }

        //?delete post
        public function deletePost($id)
        {
            $auth_user = Auth::user();
    
            $post = Post::where('id',$id)
            ->where('user_id',$auth_user->id)
            ->first();
    
            if($post)
            {
                $post->delete();
    
                return $this->helper->sendResponseWithSuccess(null, trans('api.delete post successfully'), true);
    
            }else{
                return $this->helper->sendResponseWithSuccess(null, trans('api.cannot delete this post'), false);
            }
    
        }


        public function followers(Request $request){

            $auth_user=Auth::user();

            if($request->type=="friends"){
                $friends = FriendRequest::with('sender')
                
                ->where(function ($query) use ($auth_user) {
                    $query->where('reciever_id', $auth_user->id);
                })
                ->where('is_accepted',1);

                $friend_count = $friends->count();
                $friends = $friends->paginate(20)->withQueryString();
        
                return $this->helper->sendResponseWithSuccess(["count"=>$friend_count,"list"=>new FriendRequestCollectionResource(FriendRequestResource::collection($friends))] ,"friends list",true); 
           
            }
            else if($request->type=="followers"){
                $friends = FriendRequest::with('sender')->where('reciever_id',$auth_user->id);

                $friend_count = $friends->count();
                $friends = $friends->paginate(20)->withQueryString();
        
                return $this->helper->sendResponseWithSuccess(["count"=>$friend_count,"list"=>new FriendRequestCollectionResource(FriendRequestResource::collection($friends))] ,"friends list",true); 
           
            }

            else{
                $friends = FriendRequest::with('sender')->where('sender_id',$auth_user->id);

                $friend_count = $friends->count();
                $friends = $friends->paginate(20)->withQueryString();
        
                return $this->helper->sendResponseWithSuccess(["count"=>$friend_count,"list"=>new FriendSenderCollectionResource(FriendRequestResource::collection($friends))] ,"friends list",true); 
           
            }
        }
   

}
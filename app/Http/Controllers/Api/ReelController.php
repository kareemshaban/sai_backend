<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ChatRoomCardResource;
use App\Http\Resources\OneReelResource;
use App\Http\Resources\ReelResource;
use App\Http\Resources\UserList;
use App\Models\User;
use App\Models\BlockedUser;
use App\Models\FriendRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\ReelCommentResource;
use App\Models\ReelComment;
use App\Models\ReelMention;
use App\Models\ReelFile;

use App\Models\ReelLike;
use App\Models\ReelArchive;
use App\Models\ReelView;
use App\Models\ReelShare;
use App\Models\Reel;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Pusher\Pusher;
use Storage;

class ReelController extends Controller
{
    protected HelperController $helper;
    protected Pusher $pusher;

    public function __construct(HelperController $helper,Pusher $pusher)
    {
        $this->helper = $helper;
        $this->pusher = $pusher;
    }
    

    public function create(){

    }

    public function indexold(Request $request)
{
    $user = Auth::user();
    $query = Reel::query();

    if ($user&&$request->is_friend==1) { 

        
        $friendIds = FriendRequest::where('is_accepted', 1)
    ->where(function ($query) use ($user) {
        $query->where('reciever_id', $user->id)
              ->orWhere('sender_id', $user->id);
    })
    ->get()
    ->map(function ($request) use ($user) {
        return $request->sender_id == $user->id ? $request->reciever_id : $request->sender_id;
    })
    ->toArray();



        $query->where(function ($q) use ($friendIds, $user) {
            $q->wherein('view_state', ['all','friend']) 
              ->WhereIn('user_id', $friendIds) ;
        });

        if (!empty($friendIds)) {
            $query->wherein('user_id',$friendIds)->orderByRaw("FIELD(user_id, " . implode(',', $friendIds) . ") DESC");
        }
    }
    
    else if($user&&($request->is_freiend!=1)) { 
       $friendIds = FriendRequest::where('is_accepted', 1)
    ->where(function ($query) use ($user) {
        $query->where('reciever_id', $user->id)
              ->orWhere('sender_id', $user->id);
    })
    ->get()
    ->map(function ($request) use ($user) {
        return $request->sender_id == $user->id ? $request->reciever_id : $request->sender_id;
    })
    ->toArray();


        $query->where(function ($q) use ($friendIds, $user) {
        $q->where('view_state', 'all') // إرجاع كل شيء عندما يكون all
          ->orWhere(function ($q2) use ($friendIds) {
              $q2->where('view_state', 'friend') // إرجاع فقط الأصدقاء عندما يكون friend
                  ->whereIn('user_id', $friendIds);
          })
          ->orWhere('user_id', $user->id); // إظهار منشورات المستخدم نفسه دائمًا
    });
        if (!empty($friendIds)) {
            $query->orderByRaw("FIELD(user_id, " . implode(',', $friendIds) . ") DESC");
        }
    }
    
    
    else {
        $query->where('view_state', 'all');
    }

    $query->orderByDesc('created_at');

    $Reels = $query->paginate(10);

    return $this->helper->sendResponse([
        "data" => ReelResource::collection($Reels),
        "pagination" => new PaginationResource($Reels)
    ], 'Reels list');
}


public function index(Request $request)
{
    $user = Auth::user();
    $query = Reel::query();

    $friendIds = [];
    $followingIds = [];
    $allowedUserIds = [];

    if ($user) {
        $friendIds = FriendRequest::where('is_accepted', 1)
            ->where(function ($q) use ($user) {
                $q->where('reciever_id', $user->id)
                  ->orWhere('sender_id', $user->id);
            })
            ->get()
            ->map(function ($item) use ($user) {
                return $item->sender_id == $user->id ? $item->reciever_id : $item->sender_id;
            })
            ->toArray();

        $followingIds = FriendRequest::where('sender_id', $user->id)
            ->pluck('reciever_id')
            ->toArray();

        $allowedUserIds = array_unique(array_merge($friendIds, $followingIds));
    }

    if ($user) {
        if ($request->is_friend == 1) {
            if (!empty($allowedUserIds)) {
                $query->whereIn('reels.user_id', $allowedUserIds)
                      ->whereIn('reels.view_state', ['all', 'friend']);
            } else {
                $query->whereRaw('0 = 1');
            }
        } else {
            $query->where(function ($q) use ($allowedUserIds, $user) {
                $q->where('reels.view_state', 'all')
                  ->orWhere(function ($q2) use ($allowedUserIds) {
                      $q2->where('reels.view_state', 'friend')
                         ->whereIn('reels.user_id', $allowedUserIds);
                  })
                  ->orWhere('reels.user_id', $user->id);
            });
        }

        // الانضمام على جدول المشاهدات مع تحديد الأعمدة
        $query->leftJoin('reel_views as rv', function ($join) use ($user) {
            $join->on('reels.id', '=', 'rv.reel_id')
                 ->where('rv.user_id', '=', $user->id);
        });

        // ترتيب حسب المشاهدة
        $query->orderByRaw('CASE WHEN rv.id IS NULL THEN 0 ELSE 1 END ASC');

        if (!empty($allowedUserIds)) {
            $query->orderByRaw("FIELD(reels.user_id, " . implode(',', $allowedUserIds) . ") DESC");
        }

        $query->orderByDesc('reels.created_at');
    } 
    else {
        $query->where('reels.view_state', 'all')
              ->orderByDesc('reels.created_at');
    }

    // تحديد الأعمدة بسبب الـ join
    $reels = $query->select('reels.*')->paginate(10);

    return $this->helper->sendResponse([
        'data' => ReelResource::collection($reels),
        'pagination' => new PaginationResource($reels),
    ], 'Reels list');
}




    public function userReels($id, Request $request)
    {
    $user = Auth::user();
    $query = Reel::query()->where('user_id',$id);

    // تجهيز قوائم الأصدقاء والمتابعين
    $friendIds = [];
    $followingIds = [];

    if ($user) {
        // جلب الأصدقاء
        $friendIds = FriendRequest::where('is_accepted', 1)
            ->where(function ($q) use ($user) {
                $q->where('reciever_id', $user->id)
                  ->orWhere('sender_id', $user->id);
            })
            ->get()
            ->map(function ($item) use ($user) {
                return $item->sender_id == $user->id ? $item->reciever_id : $item->sender_id;
            })
            ->toArray();

        // جلب المتابعين
        $followingIds = FriendRequest::where('sender_id', $user->id)
            ->pluck('reciever_id')
            ->toArray();
    }

    // دمج الأصدقاء والمتابعين
    $allowedUserIds = array_unique(array_merge($friendIds, $followingIds));

    if ($user && $request->is_friend == 1) {
        // ✅ الحالة 1: فقط الريلز من الأصدقاء والمتابعين (view_state: all أو friend)
        if (!empty($allowedUserIds)) {
            $query->whereIn('user_id', $allowedUserIds)
                  ->whereIn('view_state', ['all', 'friend'])
                  ->orderByRaw("FIELD(user_id, " . implode(',', $allowedUserIds) . ") DESC");
        } else {
            // لا يوجد أصدقاء أو متابعين
            $query->whereRaw('0 = 1'); // نتيجة فارغة
        }

    } elseif ($user) {
        // ✅ الحالة 2: عرض ريلزات متنوعة (عامة + من أصدقاء/متابعين + منشورات المستخدم نفسه)
        $query->where(function ($q) use ($friendIds, $user) {
            $q->where('view_state', 'all')
              ->orWhere(function ($q2) use ($friendIds) {
                  $q2->where('view_state', 'friend')
                     ->whereIn('user_id', $friendIds);
              })
              ->orWhere('user_id', $user->id); // منشورات المستخدم نفسه
        });

        if (!empty($allowedUserIds)) {
            $query->orderByRaw("FIELD(user_id, " . implode(',', $allowedUserIds) . ") DESC");
        }

    } else {
        // ✅ الحالة 3: غير مسجل دخول → فقط الريلز العامة
        $query->where('view_state', 'all');
    }

    $query->orderByDesc('created_at');

    $reels = $query->paginate(10);

    return $this->helper->sendResponse([
        'data' => ReelResource::collection($reels),
        'pagination' => new PaginationResource($reels),
    ], 'Reels list');
}
    public function myReels($id, Request $request)
    {

        $user = Auth::user();


            
                $reels = REEL::where('user_id', $id)
                    ->orderByDesc('id')
                    ->paginate(10);
            
        
        return  $this->helper->sendResponse(["data" => ReelResource::collection($reels), "pagination" => new PaginationResource($reels)], 'reels list');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
          //  'video' => 'required|file|mimes:mp4,mov|max:10240', 

        ]);
        //
        if($validator->fails()){
            return $this->helper->sendError($validator->errors(),'validation errors', $code = 200);
        }

        else{
        $user=Auth::user();

        $Reel=new Reel();
        $Reel->user_id=$user->id;
        $Reel->view_state=$request->view_state;
        $Reel->is_comment=$request->is_comment;
        $Reel->location=$request->location;
        $Reel->link=$request->link;
        $Reel->description=$request->description;
        $Reel->tag=$request->tag;
        

        if($request->file('video')) {

            //
            $file=$request->file('video');
            $file_name = 'reels/'.date("Y").'/'.date("m").'/'.rand().'_'.time().($file->getClientOriginalExtension()); 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($file));
            $img_path = $s3->url($file_name);
            
           $Reel->video=$img_path;
           
            //
        }

        if($request->file('thumb')) {

            //
            $file=$request->file('thumb');
            $file_name = 'reels/'.date("Y").'/'.date("m").'/'.rand().'_'.time().'.webp'; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($file));
            $img_path = $s3->url($file_name);
            
           $Reel->thump=$s3->url($file_name);

            //
        }

        if ($request->file('music')) {
            $file = $request->file('music');
            $file_name = 'reels/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.' . ($file->getClientOriginalExtension());
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($file));
            $img_path = $s3->url($file_name);
            $Reel->music = $img_path;
           
        }
       
        $Reel->save();

        if ($request->media)
        foreach ($request->media as $media) {
            $file=$media['file'];


           if($media['type']=='image'){
           
            //
            $file_name = 'reels/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.webp';
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($file));
            $img_path = $s3->url($file_name);

            $story_file = new ReelFile();
            $story_file->file = $img_path;
            $story_file->reel_id = $Reel->id;
            $story_file->type = 'image';
            $story_file->save();
            //
           }
           else{
            $file_name = 'reels/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.' . ($file->getClientOriginalExtension());
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($file));
            $img_path = $s3->url($file_name);

            $thump_path=null;
   if(isset($media['thump'])){
            $thump=$media['thump'];
           
            $file_name = 'reels/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.webp';
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($thump));
            $thump_path = $s3->url($file_name);}

            $story_file = new ReelFile();
            $story_file->file = $img_path;
            $story_file->thump = $thump_path;
            $story_file->reel_id = $Reel->id;
            $story_file->type = 'video';
            $story_file->save();
           }

        }
          
        if($request->mention_users)
                foreach($request->mention_users as $user_id){
          // store mention 
          $mention=new ReelMention();

          $mention->from_id=$user->id;
          $mention->to_id=$user_id;
          $mention->reel_id=$Reel->id;
          $mention->save();
          
       $notify_data = [
           "title_en" => 'You were mentioned in a new Reel!',
           "title_ar" => ' تم ذكرك في ريل جديدة',
           "message_en" => "{$Reel->user->name} mentioned you in a new Reel. Watch it now before it disappears!",
           "message_ar" => " قام {$Reel->user->name} بذكرك في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "reel",
           "id" => (String) $Reel->id,
       ];

       $this->helper->sendNotification($notify_data,$user_id);
    }

        return $this->helper->sendResponseWithSuccess(null,trans('api.Reel added'),true);}

    }

    public function delete($id){

        $Reel=Reel::find($id);
        if($Reel){
            ReelFile::where('reel_id',$id)->delete();
            ReelComment::where('reel_id',$id)->delete();
            Reelshare::where('reel_id',$id)->delete();
            Reelview::where('reel_id',$id)->delete(); 
            ReelLike::where('reel_id',$id)->delete();
            ReelArchive::where('reel_id',$id)->delete();
            ReelMention::where('reel_id',$id)->delete();


            $Reel->delete();
            return $this->helper->sendResponseWithSuccess(null,trans('api.Reel deleted'),true);
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,trans('api.Reel not found'),false);
        }
    }

    public function show($id){
        $user=Auth::user();
     
        $Reel=Reel::find($id);
        if($Reel&&$user){

            //Reel view
            $Reel_view= ReelView::where('reel_id',$id)->where('user_id',$user->id)->first();
            if(!$Reel_view){
            $Reel_view=new ReelView();
            $Reel_view->reel_id=$Reel->id;
            $Reel_view->user_id=$user->id;
            $Reel_view->save();
        }

            return $this->helper->sendResponseWithSuccess(new OneReelResource($Reel),'',true);
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,trans('api.Reel not found'),false);
        }
    }

    //comment on Reel

    public function share($id){
     
        $user=Auth::user();
     
        $Reel=Reel::find($id);
        if($Reel){

            //Reel share
            $Reel_share=new ReelShare();
            $Reel_share->reel_id=$Reel->id;
            $Reel_share->user_id=$user->id;
            $Reel_share->save();

            $Reel->count_share++;
            $Reel->save();

            //send note
     $notify_data = [
           "title_en" => 'You were Share a Reel!',
           "title_ar" => 'تم مشاركة الريل',
           "message_en" => "{$user->name} Share you in a new Reel. Watch it now before it disappears!",
           "message_ar" => "قام {$Reel->user->name}  بمشاركة في ريل جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "reel",
           "id" => (String) $Reel->id,
       ];
    //      if($user->id!=$Reel->user_id)
    //    $this->helper->sendNotification($notify_data,$Reel->user_id);
            //end send note

            return $this->helper->sendResponseWithSuccess(new OneReelResource($Reel),'',true);
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,trans('api.Reel not found'),false);
        }

    }

    public function addComment($id,Request $request){

        $user=Auth::user();
     
        $Reel=Reel::find($id);
        if($Reel&&$Reel->is_comment==1){
            $storyUser=$Reel->user;
            if($storyUser->comment_setting=='all'||($storyUser->comment_setting=='private'&&$storyUser->is_friend($user->id)==1)){
            //Reel share
            $Reel_comment=new ReelComment();
            $Reel_comment->reel_id=$Reel->id;
            $Reel_comment->user_id=$user->id;
            $Reel_comment->comment=$request->comment;
            $Reel_comment->save();

            $notify_data = [
           "title_en" => 'Comment',
           "title_ar" => 'تعليق',
           "message_en" => "{$user->name} commented on your Real.",
           "message_ar" => "{$user->name} علق على المنشور الخاص بك!",
           "image" => $user->profile_img,
           "type" => "reel",
           "id" => (String) $Reel->id,
       ];
         if($user->id!=$Reel->user_id)
       $this->helper->sendNotification($notify_data,$Reel->user_id);

            return $this->helper->sendResponseWithSuccess(new ReelCommentResource($Reel_comment),'',true);
        }
    
    else{
        return $this->helper->sendResponseWithSuccess(null, __('api.The Comment is locked'), false);

    }
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,trans('api.Reel not found'),false);
        }
    }

    public function getComments($id){

        $comments=ReelComment::where('reel_id',$id)->paginate(10);

        if(count($comments)==0){
            return  $this->helper->sendResponse(null,'Reels list',true);

        }
        else{
            return  $this->helper->sendResponse(["data" => ReelCommentResource::collection($comments), "pagination" => new PaginationResource($comments) ],'Reels list',true);

        }


    }


    public function getViews($id){

        $comments=ReelView::where('reel_id',$id)->paginate(10);

        if(count($comments)==0){
            return  $this->helper->sendResponse(null,'Reels list',true);

        }
        else{
            return  $this->helper->sendResponse(["data" => ReelCommentResource::collection($comments), "pagination" => new PaginationResource($comments) ],'Reels list',true);

        }


    }


    public function archive(){

        $user=Auth::user();
        $archive=ReelArchive::where('user_id',$user->id)->pluck('reel_id')->all();
        $reels=Reel::wherein('id',$archive)->paginate(10);
        if(count($reels)==0){
            return  $this->helper->sendResponse(null,'Reels list',true);

        }
        else{
            return  $this->helper->sendResponse(["data" => ReelResource::collection($reels), "pagination" => new PaginationResource($reels) ],'Reels list',false);

        }


    }

    public function getUsersShare($id){

        $comments=ReelShare::where('reel_id',$id)->paginate(10);

        if(count($comments)==0){

        }
        else{
            return  $this->helper->sendResponse(["data" => ReelCommentResource::collection($comments), "pagination" => new PaginationResource($comments) ],'Reels list');

        }


    }

    public function getLikes($id){

        $comments=ReelLike::where('reel_id',$id)->paginate(10);

        if(count($comments)==0){
            return  $this->helper->sendResponse(null,'Reels list',false);

        }
        else{
            return  $this->helper->sendResponse(["data" => ReelCommentResource::collection($comments), "pagination" => new PaginationResource($comments) ],'Reels list',true);

        }


    }

    public function like($id){
        $user=Auth::user();
     
        $Reel=Reel::find($id);
        if($Reel){

            //Reel view
            $Reel_view= ReelLike::where('reel_id',$id)->where('user_id',$user->id)->first();
            if(!$Reel_view){
            $Reel_view=new ReelLike();
            $Reel_view->reel_id=$Reel->id;
            $Reel_view->user_id=$user->id;
            $Reel_view->save();

             $notify_data = [
           "title_en" => 'Reels Were Liked It.',
           "title_ar" => 'تم الاعجاب  بالريلز',
           "message_en" => "{$user->name} Like you in a new Reel. Watch it now before it disappears!",
           "message_ar" => "{$user->name} قام بالاعجاب   في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "reel",
           "id" => (String) $Reel->id,
       ];

    //     if($user->id!=$Reel->user_id)
    //    $this->helper->sendNotification($notify_data,$Reel->user_id);

        }
        else{
            $Reel_view->delete();

             $notify_data = [
           "title_en" => 'Reels were disliked on.',
           "title_ar" => 'تم الغاء الاعجاب على الريل',
           "message_en" => "{$user->name} DisLiked you in a new Reel. Watch it now before it disappears!",
           "message_ar" => " قام{$user->name} "." بالغاءالاعجاب  في ريل جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "reel",
           "id" => (String) $Reel->id,
       ];

     //  $this->helper->sendNotification($notify_data,$Reel->user_id);
            return $this->helper->sendResponseWithSuccess(new OneReelResource($Reel),'',true);

        }

            return $this->helper->sendResponseWithSuccess(new OneReelResource($Reel),'',true);
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,trans('api.Reel not found'),false);
        }
    }


    public function save($id){
        $user=Auth::user();
     
        $Reel=Reel::find($id);
        if($Reel){

            //Reel view
            $Reel_view= ReelArchive::where('reel_id',$id)->where('user_id',$user->id)->first();
            if(!$Reel_view){
            $Reel_view=new  ReelArchive();
            $Reel_view->reel_id=$Reel->id;
            $Reel_view->user_id=$user->id;
            $Reel_view->save();

             $notify_data = [
           "title_en" => 'Reels were Saved on.',
           "title_ar" => 'تم الحفظ الريل',
           "message_en" => "{$user->name} Saved you in a  Reel. Watch it now before it disappears!",
           "message_ar" => " قام".$user->name." بحفظ  في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "reel",
           "id" => (String) $Reel->id,
       ];
        // if($user->id!=$Reel->user_id)
      // $this->helper->sendNotification($notify_data,$Reel->user_id);
        }
        else{
            $Reel_view->delete();

              $notify_data = [
           "title_en" => 'Reels were UnSaved on.',
           "title_ar" => 'تم الغاء الحفظ الريلز',
           "message_en" => "{$user->name} UnSaved you in a  Reel. Watch it now before it disappears!",
           "message_ar" => "{$user->name} قام بالغاء حفظ  في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "reel",
           "id" => (String) $Reel->id,
       ];

      // $this->helper->sendNotification($notify_data,$Reel->user_id);
            return $this->helper->sendResponseWithSuccess(new OneReelResource($Reel),'',true);

        }

            return $this->helper->sendResponseWithSuccess(new OneReelResource($Reel),'',true);
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,trans('api.Reel not found'),false);
        }
    }


    public function mention($id,$user_id){
        $story=Reel::find($id);
 
        $user=Auth::user();
 
        if($story){

            // store mention 
            $mention=new ReelMention();

            $mention->from_id=$user->id;
            $mention->to_id=$user_id;
            $mention->reel_id=$story->id;
            $mention->save();
            
         $notify_data = [
             "title_en" => 'You were mentioned in a new Reel!',
             "title_ar" => ' تم ذكرك في مقطع جديد',
             "message_en" => "{$story->user->name} mentioned you in a new Reel. Watch it now before it disappears!",
             "message_ar" => " قام  {$story->user->name} بذكرك في مقطع جديدة. شاهدها الآن   !",
             "image" => $user->profile_img,
             "type" => "reel",
             "id" => $story->id,
         ];

          if($user->id!=$Reel->user_id)
         $this->helper->sendNotification($notify_data,$user_id);
         return $this->helper->sendResponseWithSuccess(null, '', true);
     } else {
         return $this->helper->sendResponseWithSuccess(null, trans('api.Reel not found'), false);
     }
     }


     //

     public function mentionList($id){
        $story=Reel::find($id);
 
        $user=Auth::user();
 
        if($story){

            // store mention 
            if($request->users)
            foreach($request->users as $user_id) {
            $mention=new ReelMention();

            $mention->from_id=$user->id;
            $mention->to_id=$user_id;
            $mention->reel_id=$story->id;
            $mention->save();
            
         $notify_data = [
             "title_en" => 'You were mentioned in a new Reel!',
             "title_ar" => ' تم ذكرك في مقطع جديد',
             "message_en" => "{$story->user->name} mentioned you in a new Reel. Watch it now before it disappears!",
             "message_ar" => "{$story->user->name} قام !"."بذكرك بمقطع جديد ",
             "image" => $user->profile_img,
             "type" => "reel",
             "id" => $story->id,
         ];
         if($user->id!=$Reel->user_id)
         $this->helper->sendNotification($notify_data,$user_id);
        }
         return $this->helper->sendResponseWithSuccess(null, '', true);
     } else {
         return $this->helper->sendResponseWithSuccess(null, trans('api.Reel not found'), false);
     }
     }

     //filter videos,tags,users
     public function filter($type, $search)
     {
         // البحث عن المستخدمين
         $users_id = User::where('name', 'like', '%' . $search . '%')
             ->orWhere('id', $search)
             ->orWhere('reference_id', $search)
             ->orWhere('profile_description', 'like', '%' . $search . '%')
             ->pluck('id')
             ->all();
     
         // تعريف المتغيرات الافتراضية لتجنب الأخطاء
         $reels = collect();
         $users = collect();
         $tags = [];
     
         if ($type == 'all') {
             $reels = Reel::whereIn('user_id', $users_id)
                 ->orWhere('description', 'like', '%' . $search . '%')
                 ->orWhereRaw("LOWER(tag) LIKE LOWER(?)", ['%' . strtolower($search) . '%'])
                 ->orderBy('id', 'desc')
                 ->get();
     
             $users = User::whereIn('id', $users_id)->get();
     
             $tags = Reel::whereIn('user_id', $users_id)
               ->where('view_state', 'all')
             ->orWhereRaw("LOWER(tag) LIKE LOWER(?)", ['%' . strtolower($search) . '%'])
             ->orWhereRaw("LOWER(description) LIKE LOWER(?)", ['%' . strtolower($search) . '%'])
                 ->orderBy('id', 'desc')
                 ->pluck('tag')
                 ->toArray();
     
             // التأكد من أن كل عنصر في `tags` هو مصفوفة صالحة
             if (!empty($tags)) {
                 $tags = array_merge(...array_map(fn($tag) => is_array($tag) ? $tag : (json_decode($tag, true) ?? []), $tags));
             }
         } elseif ($type == "video") {
             $reels = Reel::whereIn('user_id', $users_id)
                            ->where('view_state', 'all')

             ->orWhereRaw("LOWER(tag) LIKE LOWER(?)", ['%' . strtolower($search) . '%'])
             ->orWhereRaw("LOWER(description) LIKE LOWER(?)", ['%' . strtolower($search) . '%'])
                 ->orderBy('id', 'desc')
                 ->get();
         } elseif ($type == 'hash_tag') {
             $tags =Reel::whereIn('user_id', $users_id)
                            ->where('view_state', 'all')

             ->orWhereRaw("LOWER(tag) LIKE LOWER(?)", ['%' . strtolower($search) . '%'])
                 ->orderBy('id', 'desc')
                 ->pluck('tag')
                 ->toArray();
     
             if (!empty($tags)) {
                 $tags = array_merge(...array_map(fn($tag) => is_array($tag) ? $tag : (json_decode($tag, true) ?? []), $tags));
             }
         } elseif ($type == 'users') {
             $users = User::whereIn('id', $users_id)->get();
         }
     
         // تجهيز البيانات للإرسال
         $data = [
             'videos' => ReelResource::collection($reels),
             'hash_tags' => $tags,
             'users' => UserList::collection($users),
         ];
         
         return $this->helper->sendResponseWithSuccess($data, $type, true);
     }
     

     //

    }


    
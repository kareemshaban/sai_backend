<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ChatRoomCardResource;
use App\Http\Resources\OneStoryResource;
use App\Http\Resources\StoryResource;
use App\Models\User;
use App\Models\BlockedUser;
use App\Models\FriendRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\StoryCommentResource;
use App\Models\StoryComment;
use App\Models\StoryLike;
use App\Models\StoryView;
use App\Models\StoryShare;
use App\Models\StoryFile;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Pusher\Pusher;
use Storage;

class StoryController extends Controller
{
    protected HelperController $helper;
    protected Pusher $pusher;

    public function __construct(HelperController $helper, Pusher $pusher)
    {
        $this->helper = $helper;
        $this->pusher = $pusher;
    }


    public function create() {}


  public function index(Request $request)
{
    $user = Auth::user();
    $query = Story::where('expire_date', '>=', now());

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
            ->pluck('reciver_id')
            ->toArray();
    }

    $allowedUserIds = array_unique(array_merge($friendIds, $followingIds));

    if ($user && $request->is_friend == 1) {
        // ✅ الحالة 1: فقط من الأصدقاء والمتابعين (view_state: all أو friend)
        if (!empty($allowedUserIds)) {
            $query->whereIn('user_id', $allowedUserIds)
                  ->whereIn('view_state', ['all', 'friend'])
                  ->orderByRaw("FIELD(user_id, " . implode(',', $allowedUserIds) . ") DESC");
        } else {
            $query->whereRaw('0 = 1'); // لا يوجد نتائج
        }

    } elseif ($user) {
        // ✅ الحالة 2: عرض عامة + من الأصدقاء/المتابعين (view_state=friend) + منشورات المستخدم نفسه
        $query->where(function ($q) use ($allowedUserIds, $user) {
            $q->where('view_state', 'all')
              ->orWhere(function ($q2) use ($allowedUserIds) {
                  $q2->where('view_state', 'friend')
                      ->whereIn('user_id', $allowedUserIds);
              })
              ->orWhere('user_id', $user->id);
        });

        if (!empty($allowedUserIds)) {
            $query->orderByRaw("FIELD(user_id, " . implode(',', $allowedUserIds) . ") DESC");
        }

    } else {
        // ✅ الحالة 3: غير مسجل دخول → عرض الستوري العامة فقط
        $query->where('view_state', 'all');
    }

    $query->orderByDesc('created_at');

    $stories = $query->paginate(10);

    return $this->helper->sendResponse([
        "data" => StoryResource::collection($stories),
        "pagination" => new PaginationResource($stories)
    ], 'Stories list');
}

    public function userStories($id, Request $request)
    {
    $user = Auth::user();
    $query = Story::where('user_id',$id)->where('expire_date', '>=', now());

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

    $allowedUserIds = array_unique(array_merge($friendIds, $followingIds));

    if ($user && $request->is_friend == 1) {
        // ✅ الحالة 1: فقط من الأصدقاء والمتابعين (view_state: all أو friend)
        if (!empty($allowedUserIds)) {
            $query->whereIn('user_id', $allowedUserIds)
                  ->whereIn('view_state', ['all', 'friend'])
                  ->orderByRaw("FIELD(user_id, " . implode(',', $allowedUserIds) . ") DESC");
        } else {
            $query->whereRaw('0 = 1'); // لا يوجد نتائج
        }

    } elseif ($user) {
        // ✅ الحالة 2: عرض عامة + من الأصدقاء/المتابعين (view_state=friend) + منشورات المستخدم نفسه
        $query->where(function ($q) use ($allowedUserIds, $user) {
            $q->where('view_state', 'all')
              ->orWhere(function ($q2) use ($allowedUserIds) {
                  $q2->where('view_state', 'friend')
                      ->whereIn('user_id', $allowedUserIds);
              })
              ->orWhere('user_id', $user->id);
        });

        if (!empty($allowedUserIds)) {
            $query->orderByRaw("FIELD(user_id, " . implode(',', $allowedUserIds) . ") DESC");
        }

    } else {
        // ✅ الحالة 3: غير مسجل دخول → عرض الستوري العامة فقط
        $query->where('view_state', 'all');
    }

    $query->orderByDesc('created_at');

    $stories = $query->paginate(10);

    return $this->helper->sendResponse([
        "data" => StoryResource::collection($stories),
        "pagination" => new PaginationResource($stories)
    ], 'Stories list');
}



    public function storev2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'images.*' => 'required|file|mimes:jpg,jpeg,png,webp,svg,gif|max:10240',
            'videos.*' => 'required|file|mimes:mp4,mov|max:10240',

        ]);
        //
        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        } else {
            $user = Auth::user();

            $story = new Story();
            $story->user_id = $user->id;
            $story->view_state = $request->view_state;
            $story->is_comment = $request->is_comment;
            $story->location = $request->location;
            $story->description = $request->description;
            $story->link = $request->link;
            if ($request->file('music')) {
                $file = $request->file('music');
                $file_name = 'stories/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.' . ($file->getClientOriginalExtension());
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($file));
                $img_path = $s3->url($file_name);
                $story->music = $img_path;
               
            }

            $story->tag = $request->tag;
            $story->expire_date = now()->addHours(24);
            $story->save();

            if ($request->file('images'))
                foreach ($request->file('images') as $file) {
                    //
                    $file_name = 'stories/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.webp';
                    $s3 = Storage::disk('s3');
                    $s3->put($file_name, file_get_contents($file));
                    $img_path = $s3->url($file_name);

                    $story_file = new StoryFile();
                    $story_file->file = $img_path;
                    $story_file->story_id = $story->id;
                    $story_file->type = 'image';
                    $story_file->save();
                    //

                }
            if ($request->file('videos'))
                foreach ($request->file('videos') as $file) {
                    //
                    $file_name = 'stories/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.' . ($file->getClientOriginalExtension());
                    $s3 = Storage::disk('s3');
                    $s3->put($file_name, file_get_contents($file));
                    $img_path = $s3->url($file_name);

                    $story_file = new StoryFile();
                    $story_file->file = $img_path;
                    $story_file->story_id = $story->id;
                    $story_file->type = 'video';
                    $story_file->save();
                    //

                }

                //mentions 
                if($request->mention_users)
                foreach($request->mention_users as $user_id) {
                     $notify_data = [
                    "title_en" => 'You were mentioned in a new story!',
                    "title_ar" => ' تم ذكرك في قصة جديدة',
                    "message_en" => "{$story->user->name} mentioned you in a new story. Watch it now before it disappears!",
                    "message_ar" => "{$story->user->name} قام بذكرك في قصة جديدة. شاهدها الآن قبل أن تختفي!",
                    "image" => $user->profile_img,
                    "type" => "story",
                    "id" => (string) $story->id,
                ];
                 if($story->user_id!=$user->id)
                $this->helper->sendNotification($notify_data, $user_id);}
                //end mentions

            return $this->helper->sendResponseWithSuccess(null, trans('api.Story added'), true);
        }
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

        ]);
        //
        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        } else {
            $user = Auth::user();

            $story = new Story();
            $story->user_id = $user->id;
            $story->view_state = $request->view_state;
            $story->is_comment = $request->is_comment;
            $story->location = $request->location;
            $story->description = $request->description;
            $story->link = $request->link;
            if ($request->file('music')) {
                $file = $request->file('music');
                $file_name = 'stories/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.' . ($file->getClientOriginalExtension());
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($file));
                $img_path = $s3->url($file_name);
                $story->music = $img_path;
               
            }

            $story->tag = $request->tag;
            $story->expire_date = now()->addHours(24);
            $story->save();

            if ($request->media)
                foreach ($request->media as $media) {
                    $file=$media['file'];
                   

                   


                   if($media['type']=='image'){
                   
                    //
                    $file_name = 'stories/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.webp';
                    $s3 = Storage::disk('s3');
                    $s3->put($file_name, file_get_contents($file));
                    $img_path = $s3->url($file_name);

                    $story_file = new StoryFile();
                    $story_file->file = $img_path;
                    $story_file->story_id = $story->id;
                    $story_file->type = 'image';
                    $story_file->save();
                    //
                   }
                   else{
                    $file_name = 'stories/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.' . ($file->getClientOriginalExtension());
                    $s3 = Storage::disk('s3');
                    $s3->put($file_name, file_get_contents($file));
                    $img_path = $s3->url($file_name);

                    $thump_path=null;
           if(isset($media['thump'])){
                    $thump=$media['thump'];
                   
                    $file_name = 'stories/' . date("Y") . '/' . date("m") . '/' . rand() . '_' . time() . '.webp';
                    $s3 = Storage::disk('s3');
                    $s3->put($file_name, file_get_contents($thump));
                    $thump_path = $s3->url($file_name);}

                    $story_file = new StoryFile();
                    $story_file->file = $img_path;
                    $story_file->thump = $thump_path;
                    $story_file->story_id = $story->id;
                    $story_file->type = 'video';
                    $story_file->save();
                   }

                }
            // if ($request->file('videos'))
            //     foreach ($request->file('videos') as $file) {
            //         //
                   
            //         //

            //     }

                //mentions 
                if($request->mention_users)
                foreach($request->mention_users as $user_id) {
                     $notify_data = [
                    "title_en" => 'You were mentioned in a new story!',
                    "title_ar" => ' تم ذكرك في قصة جديدة',
                    "message_en" => "{$story->user->name} mentioned you in a new story. Watch it now before it disappears!",
                    "message_ar" => "{$story->user->name} قام بذكرك في قصة جديدة. شاهدها الآن قبل أن تختفي!",
                    "image" => $user->profile_img,
                    "type" => "story",
                    "id" => (string)$story->id,
                ];
                  if($story->user_id!=$user->id)
                $this->helper->sendNotification($notify_data, $user_id);}
                //end mentions

           
           
                return $this->helper->sendResponseWithSuccess(null, trans('api.Story added'), true);
        }
    }
    public function delete($id)
    {

        $story = Story::find($id);
        $ids=StoryFile::where('story_id', $id)->pluck('id')->all();
        if ($story) {
            StoryComment::wherein('story_id', $ids)->delete();
            Storyshare::wherein('story_id', $ids)->delete();
            Storyview::wherein('story_id', $ids)->delete();
            StoryFile::wherein('story_id', $ids)->delete();

            $story->delete();
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story deleted'), true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    public function delete_file($id)
    {

        $story = StoryFile::find($id);
        if ($story) {
            StoryComment::where('story_id', $id)->delete();
            Storyshare::where('story_id', $id)->delete();
            Storyview::where('story_id', $id)->delete();
            StoryFile::where('story_id', $id)->delete();

            $story->delete();

            $one_story=Story::find($story->story_id);
            if(StoryFile::where('story_id',$story->story_id)->count()==0){
            $one_story->delete();}
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story deleted'), true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    public function show($id)
    {
        $user = Auth::user();

        $story = StoryFile::find($id);
        if ($story && $user) {
            //story view
            $story_view = StoryView::where('story_id', $id)->where('user_id', $user->id)->first();
            if (!$story_view) {
                $story_view = new StoryView();
                $story_view->story_id = $story->id;
                $story_view->user_id = $user->id;
                $story_view->save();
            }

            return $this->helper->sendResponseWithSuccess(new OneStoryResource($story->story), '', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    public function showStory($id)
    {

        $story = Story::find($id);
        if ($story ) {
           $story->count_view++;
           $story->save();

            return $this->helper->sendResponseWithSuccess(new StoryResource($story), '', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    //comment on story

    public function share($id)
    {

        $user = Auth::user();

        $story = StoryFile::find($id);
        if ($story) {

            //story share
            $story_share = new StoryShare();
            $story_share->story_id = $story->id;
            $story_share->user_id = $user->id;
            $story_share->save();

            $story->count_share++;
            $story->save();

              $notify_data = [
           "title_en" => 'You were Share a Story!',
           "title_ar" => 'تم مشاركة القصة',
           "message_en" => "{$user->name} Share you in a new Story. Watch it now before it disappears!",
           "message_ar" => "{$user->name} قام بمشاركة في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "Story",
           "id" => (String) $story->id,
       ];
         if($user->id!=$story->user_id)
       $this->helper->sendNotification($notify_data,$story->story->user_id);

            return $this->helper->sendResponseWithSuccess(new OneStoryResource($story), '', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    public function addComment($id, Request $request)
    {

        $user = Auth::user();

        $story = StoryFile::find($id);
        $allStories=$story->story;
        if ($allStories && ($allStories->is_comment == 1)) {
            $storyUser=$allStories->user;
            if($storyUser->comment_setting=='all'||($storyUser->comment_setting=='private'&&$storyUser->is_friend($user->id)==1)){
            //story comment
            $story_comment = new StoryComment();
            $story_comment->story_id = $story->id;
            $story_comment->user_id = $user->id;
            $story_comment->comment = $request->comment;
            $story_comment->save();

            $notify_data = [
           "title_en" => 'Stories were commented on.',
           "title_ar" => 'تم التعليق على القصة',
           "message_en" => "{$user->name} Comment you in a new Story. Watch it now before it disappears!",
           "message_ar" => "{$user->name} قام بالتعليق  في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "Story",
           "id" => (String) $story->id,
       ];
          if($user->id!=$story->user_id)
       $this->helper->sendNotification($notify_data,$story->story->user_id);

            $comments = StoryComment::where('story_id', $id)->paginate(10);

            if (count($comments) == 0) {
                return $this->helper->sendResponseWithSuccess(null, '', true);
    
            } else {
                return  $this->helper->sendResponse(["data" => StoryCommentResource::collection($comments), "pagination" => new PaginationResource($comments)], 'Stories list');
            }
        }
        else{
            return $this->helper->sendResponseWithSuccess(null, __('api.The Comment is locked'), false);
  
        }
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    public function getComments($id)
    {

        $comments = StoryComment::where('story_id', $id)->paginate(10);

        if (count($comments) == 0) {
            return $this->helper->sendResponseWithSuccess(null, '', true);

        } else {
            return  $this->helper->sendResponse(["data" => StoryCommentResource::collection($comments), "pagination" => new PaginationResource($comments)], 'Stories list');
        }
    }


    public function getViews($id)
    {

        $comments = StoryView::where('story_id', $id)->paginate(10);

        if (count($comments) == 0) {
            return  $this->helper->sendResponse(null, 'Stories list', false);
        } else {
            return  $this->helper->sendResponse(["data" => StoryCommentResource::collection($comments), "pagination" => new PaginationResource($comments)], 'Stories list', false);
        }
    }

    public function getUsersShare($id)
    {

        $comments = StoryShare::where('story_id', $id)->paginate(10);

        if (count($comments) == 0) {
        } else {
            return  $this->helper->sendResponse(["data" => StoryCommentResource::collection($comments), "pagination" => new PaginationResource($comments)], 'Stories list');
        }
    }

    public function getLikes($id)
    {

        $comments = StoryLike::where('story_id', $id)->paginate(10);

        if (count($comments) == 0) {
        } else {
            return  $this->helper->sendResponse(["data" => StoryCommentResource::collection($comments), "pagination" => new PaginationResource($comments)], 'Stories list');
        }
    }

    public function like($id)
    {
        $user = Auth::user();

        $story = StoryFile::find($id);
        if ($story) {

            //story view
            $story_view = StoryLike::where('story_id', $id)->where('user_id', $user->id)->first();
            if (!$story_view) {
                $story_view = new StoryLike();
                $story_view->story_id = $story->id;
                $story_view->user_id = $user->id;
                $story_view->save();

                 $notify_data = [
           "title_en" => 'Stories Were Liked It.',
           "title_ar" => 'تم الاعجاب  بالقصة',
           "message_en" => "{$user->name} Like you in a new Story. Watch it now before it disappears!",
           "message_ar" => "{$user->name} قام بالاعجاب   في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "story",
           "id" => (String) $story->id,
       ];

       $this->helper->sendNotification($notify_data,$story->story->user_id);
            } else {

                $notify_data = [
           "title_en" => 'Stories were disliked on.',
           "title_ar" => 'تم الغاء الاعجاب على القصة',
           "message_en" => "{$user->name} DisLiked you in a new Story. Watch it now before it disappears!",
           "message_ar" => "{$user->name} قام بالغاءالاعجاب  في ريلز جديدة. شاهدها الآن قبل أن تختفي!",
           "image" => $user->profile_img,
           "type" => "story",
           "id" => (String) $story->id,
       ];

           if($story->user_id!=$user->id)
       $this->helper->sendNotification($notify_data,$story->user_id);


                $story_view->delete();
                return $this->helper->sendResponseWithSuccess(new OneStoryResource($story->story), '', true);
            }

            return $this->helper->sendResponseWithSuccess(new OneStoryResource($story->story), '', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    public function mention($id, $user_id)
    {
        $story = Story::find($id);

        $user = Auth::user();

        if ($story) {

            $notify_data = [
                "title_en" => 'You were mentioned in a new story!',
                "title_ar" => ' تم ذكرك في قصة جديدة',
                "message_en" => "{$story->user->name} mentioned you in a new story. Watch it now before it disappears!",
                "message_ar" => "{$story->user->name} قام بذكرك في قصة جديدة. شاهدها الآن قبل أن تختفي!",
                "image" => $user->profile_img,
                "type" => "story",
                "id" => (string)$story->id,
            ];

             if($story->user_id!=$user->id)
            $this->helper->sendNotification($notify_data, $user_id);

            return $this->helper->sendResponseWithSuccess(null, '', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }

    public function mentionList($id)
    {
        $story = Story::find($id);

        $user = Auth::user();

        if ($story) {
            if($request->users)
            foreach($request->users as $user) {
                 $notify_data = [
                "title_en" => 'You were mentioned in a new story!',
                "title_ar" => ' تم ذكرك في قصة جديدة',
                "message_en" => "{$story->user->name} mentioned you in a new story. Watch it now before it disappears!",
                "message_ar" => "{$story->user->name} قام بذكرك في قصة جديدة. شاهدها الآن قبل أن تختفي!",
                "image" => $user->profile_img,
                "type" => "story",
                "id" => (string)$story->id,
            ];

            $this->helper->sendNotification($notify_data, $user);}
            return $this->helper->sendResponseWithSuccess(null, '', true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, trans('api.Story not found'), false);
        }
    }
}

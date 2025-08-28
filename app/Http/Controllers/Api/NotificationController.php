<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\NotificationResource;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\NotificationCollectionResource;

class NotificationController extends Controller
{
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
      $this->helper = $helper;
    }

    public function getAllNotifications()
    {
       $data = DB::table('notifications')->where('notifiable_id',Auth::user()->id)->orderBy('created_at','desc')->paginate('10');
   
       return $this->helper->sendResponse(new NotificationCollectionResource(NotificationResource::collection($data)),'all notifications');
    }

    public function getNotificationsByType($type)
    {
        $notifications = DB::table('notifications')->where('notifiable_id',Auth::user()->id);
        
        if($type == "general"){
            $data = $notifications->whereRaw('JSON_CONTAINS(`data`, \'{"type":"general"}\')');
        }
        else if($type == "post")
        {
            $data = $notifications->whereRaw('JSON_CONTAINS(`data`, \'{"type":"post"}\')')
            ->OrWhereRaw('JSON_CONTAINS(`data`, \'{"type":"friend"}\')');
        }
        else{

        }

        $data = $data->orderBy('created_at','desc')->paginate('10');

        return $this->helper->sendResponse(new NotificationCollectionResource(NotificationResource::collection($data)),'all notifications');
    }

    public function deleteNotification(Request $request)
    {
        $id = $request->input('id');
        Auth::user()->notifications()->where('id', $id)->delete();
        return $this->helper->sendResponse([],'successfully delete notification');
    }

    public function deleteAllNotifications()
    {
        $notifications = Auth::user()->notifications()->delete();

        //  foreach($notifications as $notification)
        //  {
        //      $notification->delete();
        //  }

        return $this->helper->sendResponse([],'successfully delete all notification');
    }

    public function readAllNotification()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return $this->helper->sendResponse([],'successfully read notifications');
    }

    public function checkUnReadNotification()
    {
        $unread_count =  auth()->user()->unreadNotifications->count();
        return $this->helper->sendResponse(["unread_count"=>$unread_count],'unread count notifications');
    }
    
}

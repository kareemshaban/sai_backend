<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Jobs\PushNotificationJob;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\FirebasePushNotification;
use App\Notifications\UserNotification;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    //? push notification to multiple users

    public function pushNotificationMultipleUsers(Request $request)
    {
        $notification = [
            'notification_title' => $request->title,
            'notification_body' => $request->body,
        ];

        $data = [
            'image' => $request->image,
            'type' => $request->type,
            'id' => $request->id
        ];

        $userChunks = User::get()->pluck('fcm_token')->chunk(500);

        foreach($userChunks as $user)
        {
            dispatch(
                new PushNotificationJob(
                    $notification['notification_title'],
                    $notification['notification_body'],
                    $user->toArray(),
                    $data
            ));
        }
    }
    
    public function index()
    {
        $page_name = trans('dashboard.push_notification');
        return view('notifications.index',["page_name"=>$page_name]);
    }
    
    public function all_notifications(Request $request)
    {
        $page_name = trans('dashboard.all_notifications');
        
        if ($request->ajax()) {

            $data =  Auth::user()->notifications()->get();

            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('read_at', function ($data) {
                    return $data->read_at != null? '<span class="badge bg-primary">'.trans('dashboard.yes').'</span>' : '<span class="badge bg-danger">'.trans('dashboard.no').'</span>';
                })
                 ->editColumn('data', function ($data) {
                    return app()->getLocale() == "en" ? $data->data['title']['en'] : $data->data['title']['ar'];
                })
                ->addColumn('action', function($data){

                       
                    //
                        $route_name = "";
                        if($data->data['type'] == "redeem_request")
                        {
                            $route_name = route('admin.redeem.request.view',["id" => $data->data['id']]);
                        }
                        elseif($data->data['type'] == "order")
                        {
                            $route_name = route('admin.market.order.details',["id" => $data->data['id']]);
                        }
                        elseif($data->data['type'] == "product")
                        {
                            $route_name = route('admin.market.product.edit',["id" => $data->data['id']]);
                        }
                        else
                        {
                            $route_name = route('admin.room.details',[ "id" => $data->data['id'] ]);
                        }

                        // $route_name = $data->data['type'] == "redeem_request" ? route('admin.redeem.request.view',["id" => $data->data['id']]) : route('admin.room.details',[ "id" => $data->data['id'] ]);
                        $accept_btn = ( auth()->user()->can('push-notification') )? ' <a href="'.$route_name.'" target="__blank" class="list-icons-item "><i class="
                        ph-link"></i></a>' : '';
                        
                        
                        $view_btn = auth()->user()->can('push-notification') ? ' <a href="'.route('admin.view.notification',$data->id).'" class="list-icons-item "><i class="
                         text-teal  ph-eye"></i></a>' : '';
                        $delete_btn = auth()->user()->can('push-notification') ? '<a id="alert_'.$data->id.'" href="#" class="list-icons-item delete-btn" ><i class="text-danger ph-trash"></i></a>
                        </div>' : '';

                        $actionBtn = '<div class="list-icons">'
                        .$accept_btn
                        .$view_btn
                        .$delete_btn.
                        '</div>';

                    return $actionBtn;
                })
                ->rawColumns(['action','read_at'])
                ->make(true);
            }
        return view('notifications.all_notifications',['page_name'=>$page_name]);
    }
    
    
    
    public function sendTopicNotification(Request $request)
    {
        $SERVER_API_KEY = env('FIREBASE_API_KEY');
        $url = 'https://fcm.googleapis.com/fcm/send';
        // $FcmToken = User::whereNotNull('fcm_token')->where("type","<>","admin")->pluck('fcm_token')->chunk(500);
        
        $img_path = env('LOGO_PATH');
        
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $image_name = $image->getClientOriginalName();
            $file_name = 'notifications/'.date("Y").'/'.date("m").'/'.$image_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($image));
            $img_path = $s3->url($file_name);
        }
        
        
        $notify_data = [
            'body'=>$request->message_ar,
            'title'=>$request->title_ar,
            'image'=>$img_path,
                'data' => [
                 'image'=>$img_path,
                 'type' => "general",
                 "id" => null,
                ],
        ]; 
            
        $notification_model = [
           'body'=> ["en"=>$request->message_en,"ar"=>$request->message_ar],
           'title'=>["en"=>$request->title_en,"ar"=>$request->title_ar],
            'image'=>$img_path,
                'data' => [
                 'image'=>$img_path,
                 'type' => "general",
                 "id" => null,
                ],
        ];     
           
            
        $data = [
            "to" => "/topics/general",
            "notification" => $notify_data,
            'data' => [
             'image'=>$img_path,
             'type' => "general",
             "id" => null,
            ],
        ];
        
        $encodedData = json_encode($data);
    
        $headers = [
            'Authorization:key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];
    
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        // Disabling SSL Certificate support temporarly
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);        
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);

        //Execute post
        $result = curl_exec($ch);

        // dd($result);

        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }  


        //save general notification to all users
        // foreach($FcmTokens as $fcm)
        // {
        //     $user = User::where('fcm_token',$fcm)->first();
        //     $user->notify(new UserNotification($notification_model));
        // }

        //save general notification to all users
        DB::table('users')->orderBy('id')->where("type","<>","admin")
        ->where('fcm_token','<>',NULL)
        ->chunk(100, function ($users) use($notification_model) {
            foreach ($users as $user) {
                
                $user = User::find($user->id);
                $user->notify(new UserNotification($notification_model));
            }
        });
        

        return redirect()->back()->with('success',trans('dashboard.notification_send')); 
    }

    public function pushNotification($title,$message,$fcmTokens,$data)
    {
        $auth_user = Auth::user();
        
        Notification::send($this->user, new FirebasePushNotification($this->title, $this->body, [$this->user->fcm_token], $this->data));
    }
    
      public function view_notification($id)
      {
         $page_name = trans('dashboard.view_notification');
           
         $user = auth()->user();
         
         //markAsRead()
         $user->notifications()
                ->where('id', $id) 
                ->first()
                ->markAsRead();
                
         $notification =    $user->notifications()
                ->where('id', $id) 
                ->first();
                
        $notification_title ="";
        $notification_message ="";
        
        if(app()->getLocale() == "ar")
        {
           $notification_title =  $notification->data['title']['ar'];
           $notification_message = $notification->data['message']['ar'];
        }
        else{
           $notification_title =  $notification->data['title']['en'];
           $notification_message = $notification->data['message']['en'];  
        }
                
        return view('notifications.view',['page_name'=>$page_name,'notification_title'=>$notification_title,'notification_message'=>$notification_message]);        
      }
      
      public function delete_notification($id)
      {
            $user = auth()->user();
            $user->notifications()
                ->where('id', $id) // and/or ->where('type', $notificationType)
                ->delete();
                
            return response()->json(["message"=>"successfully delete notification"]);
      }
  
}

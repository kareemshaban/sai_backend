<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ChatRoom;
use App\Models\Gift;
use App\Models\Tag;
use Pusher\Pusher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //

    public function index()
    {
        $userCount = User::count();
        $chatCount = ChatRoom::count();
        $giftCount = Gift::count();
        $tagCount = Tag::count();
        
        return view('home',[
            "userCount" =>   $userCount,
            "chatCount" => $chatCount,
            "giftCount" => "$giftCount",
            "tagCount" => $tagCount,
        ]);
    }
    
    
    public function pusherIcfoConnection()
    {
        $app_id = env('PUSHER_APP_ID');
        $app_key = env('PUSHER_APP_KEY');
        $app_secret = env('PUSHER_APP_SECRET');

        $pusher = new Pusher($app_key,$app_secret,$app_id,['cluster' => env('PUSHER_APP_CLUSTER')]);

        $channels = $pusher->get( '/channels');
        $users = $pusher->get( '/channels/presence-channel.38/users');
        // $http_status_code = $response[ 'status' ];
        // $result = $response[ 'result' ];

        dd($channels,$users);
    }
    

}

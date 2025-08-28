<?php

namespace App\Handler;

use Illuminate\Support\Facades\Log;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;
use App\Models\RoomMic;
use App\Models\User;
// use Spatie\WebhookClient\ProcessWebhookJob;

//The class extends "ProcessWebhookJob" class as that is the class
//that will handle the job of processing our webhook before we have
//access to it.

class ProcessWebhook extends ProcessWebhookJob
{

    public function handle()
    {
        $dat = json_decode($this->webhookCall, true);
        $payload = $dat['payload'];
        $events =  $payload['events'];

        foreach($events as $event){
            $event_name = $event['name'];
            $channel = $event['channel'];

            $channel_prefix = explode(".",$channel)[0];

            if($event_name == "member_removed" && $channel_prefix == "presence-channel"){

                 $user_id = $event['user_id'];
                 $user = User::where('id',$user_id)->first();

                 if($user){

                    //?remove any reserved mic in any room
                    $has_mic = RoomMic::where('user_id',$user->id)->get();
                    if(count($has_mic) > 0)
                    {
                        foreach($has_mic as $mic){
                            $mic->delete();
                        }
                    }

                    //?update user status
                    $user->update([
                        "room_exist_id" => null,
                        "online_statue" => 0,
                    ]); 

                
                 }
            }
        }

     

        // $data = $dat['payload'];

        // if ($data['event'] == 'charge.success') {
        //   // take action since the charge was success
        //   // Create order
        //   // Sed email
        //   // Whatever you want
        //     Log::info($data);
        // }

        //Acknowledge you received the response
        http_response_code(200);
    }
}

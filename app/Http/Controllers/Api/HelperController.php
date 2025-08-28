<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Events\SystemChatEvent;
use Kutia\Larafirebase\Facades\Larafirebase;
use App\Notifications\UserNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HelperController extends Controller
{
    //
        /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];


        return response()->json($response, 200);
    }

    public function sendResponseWithSuccess($result,$message,$success)
    {
        $response = [
            'success' => $success,
            'data'    => $result,
            'message' => $message,
        ];


        return response()->json($response, 200);
    }


    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'errors' => $error,
            'message' => $errorMessages,
        ];


        return response()->json($response, $code);
    }
    
    public function sendSystemMessage(Request $request)
    {
        $user = Auth::user();
        
        $data = [
             "message" => $request->message ,
             "user_name" =>  $user->name,
             "profile_img" => $user->profile_img,
        ];
        
        broadcast(new SystemChatEvent($data))->toOthers();
        
        return response()->json(["message" => "successfully send message..."]);
    }
    
    // public function sendNotification($deviceToken)
    // {
    //     return Larafirebase::withTitle('Test Title')
    //         ->withBody('Test body')
    //         ->withImage('https://firebase.google.com/images/social.png')
    //         ->withIcon('https://seeklogo.com/images/F/firebase-logo-402F407EE0-seeklogo.com.png')
    //         ->withSound('default')
    //         ->withClickAction('https://www.google.com')
    //         ->withPriority('high')
    //         ->withAdditionalData([
    //             'color' => '#rrggbb',
    //             'badge' => 0,
    //         ])
    //         ->sendNotification($deviceToken);
    // }

 public function sendNotification($notify_data, $user_id)
{
    $log = Log::channel('custom_log'); // استخدام قناة اللوق المخصصة

    $SERVER_API_KEY = $this->generateOAuthToken(); // تأكد أن هذه الدالة ترجع OAuth 2.0 token
    $url = "https://fcm.googleapis.com/v1/projects/arab-live-271b4/messages:send";
    $user = User::find($user_id);

    if (!$user || !$user->fcm_token) {
        $log->warning("User not found or missing FCM token for ID: {$user_id}");
        return;
    }

    // تحديد اللغة
    $lang = $user->app_lang === "ar" ? "ar" : "en";

    // إعداد محتوى الإشعار
    $notification_data = [
        'title' => $notify_data["title_{$lang}"],
        'body'  => $notify_data["message_{$lang}"],
        'image' => $notify_data['image'],
    ];

    // إعداد البيانات المخصصة
    $data_payload = [
        'image' => $notify_data['image'],
        'type'  => $notify_data['type'],
        'id'    => $notify_data['id'],
    ];

    // إعداد البيانات بطريقة متوافقة مع FCM HTTP v1
    $data = [
        'message' => [
            'token' => $user->fcm_token,
            'notification' => $notification_data,
            'data' => $data_payload,
        ]
    ];

    $encodedData = json_encode($data);
    $log->info("Sending FCM notification to user ID {$user_id}", ['payload' => $data]);

    $headers = [
        'Authorization: Bearer ' . $SERVER_API_KEY,
        'Content-Type: application/json',
    ];

    // تنفيذ الطلب باستخدام cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); // لا تعطل التحقق من SSL في الإنتاج
    curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);

    $result = curl_exec($ch);

    if ($result === false) {
        $error = curl_error($ch);
        $log->error("FCM send failed for user ID {$user_id}: {$error}");
        throw new \Exception("FCM send failed: {$error}");
    }

    curl_close($ch);
    $log->info("FCM notification sent successfully to user ID {$user_id}");
    $log->info("FCM response: {$result}");

    // إرسال إشعار داخلي عبر Laravel Notifications
    $notification_model = [
        'title' => [
            "en" => $notify_data['title_en'],
            "ar" => $notify_data['title_ar'],
        ],
        'body' => [
            "en" => $notify_data['message_en'],
            "ar" => $notify_data['message_ar'],
        ],
        'data' => $data_payload,
    ];

    $user->notify(new UserNotification($notification_model));
    $log->info("UserNotification dispatched for user ID {$user_id}");
}

    public function sendNotificationtest()
{
    $SERVER_API_KEY = $this->generateOAuthToken();  // Ensure this generates the correct OAuth token
    $url = "https://fcm.googleapis.com/v1/projects/arab-live-271b4/messages:send";  // FCM API URL
    $user = User::find(326);  // Fetch the user (check if the ID is correct)

    // Check if the user exists
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    // Prepare notification data
    $notification_data = [
        'title' => 'test',
        'body' => 'test',
    ];

    // Prepare the payload for FCM
    $data = [
        'message' => [
            'token' => 'fKifbHM7Qp66Gjy6h8BA9m:APA91bEbK239sW_wOfybHlgyCBugqrTttp33kF-O-9Zwe9GDSBg2h4dYGx16aYj_kmYCCNSVuBOUYJfgBeu2OcVMRV4GNAb_mCWiaZuAEJFdyjmCrZlQULE',  // The FCM token of the user
            'notification' => $notification_data,  // The notification details
            'data' => [  // Custom data (optional)
                'image' => 'test',
                'type' => 'test',
                'id' => 'test',
            ],
        ]
    ];

    // Encode the data to JSON
    $encodedData = json_encode($data);

    // Set the headers for the request
    $headers = [
        'Authorization: Bearer ' . $SERVER_API_KEY,  // Use Bearer token for authorization
        'Content-Type: application/json',
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);

    // Execute the request
    $result = curl_exec($ch);

    // Check for any curl errors
    if ($result === FALSE) {
        die('Curl failed: ' . curl_error($ch));
    }

    // Output result for debugging
    dd($result);

    // Handle the result from the API (log, or return response)
    $response = json_decode($result, true);
    if (isset($response['error'])) {
        return response()->json(['error' => $response['error']], 500);
    }

    return response()->json(['success' => 'Notification sent successfully'], 200);
}

        


        // $user->notify(new UserNotification($notification_model));


      public function sendAdminNotification($notifyData)
      {

            $SERVER_API_KEY = $this->generateOAuthToken();
            $url = "https://fcm.googleapis.com/v1/projects/arab-live-271b4/messages:send";  // FCM API URL
            $FcmTokens = User::whereNotNull('fcm_token')->where('type','admin')->pluck('fcm_token')->all();
            
            
            $img_path = env('LOGO_PATH');


            $notify_data = [];

            if(app()->getLocale() == "ar")
            {
                $notify_data = [
                    'body'=>$notifyData['message_ar'],
                    'title'=>$notifyData['title_ar'],
                    'image'=>$img_path,
                        'data' => [
                         'image'=>$img_path,
                         'type' => $notifyData['type'],
                         'id' => $notifyData['id'],
                        ],
                ];
            }
            else{
                $notify_data = [
                    'body'=>$notifyData['message_en'],
                    'title'=>$notifyData['title_en'],
                    'image'=>$img_path,
                        'data' => [
                         'image'=>$img_path,
                         'type' => $notifyData['type'],
                         'id' => $notifyData['id'],
                        ],
                ];
            }


            $notification_model = [
              'body'=> ["en"=>$notifyData['message_en'],"ar"=>$notifyData['message_ar']],
                'title'=>["en"=>$notifyData['title_en'],"ar"=>$notifyData['title_ar']],
                'image'=>$img_path,
                    'data' => [
                     'image'=>$img_path,
                     'type' => $notifyData['type'],
                     'id' => $notifyData['id'],
                    ],
            ];

            $data = [
                "registration_ids" => $FcmTokens,
                "notification" => $notify_data,
                'data' => [
                 'image'=>$img_path,
                 'type' => $notifyData['type'],
                 'id' => $notifyData['id'],
                ],
            ];

            $encodedData = json_encode($data);

            $headers = [
                'Authorization: Bearer ' . $SERVER_API_KEY,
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
            //dd($result);

            if ($result === FALSE) {
                die('Curl failed: ' . curl_error($ch));
            }
            
          
            //save general notification to all users
            foreach($FcmTokens as $fcm)
            {
                $user = User::where('fcm_token',$fcm)->first();
                $user->notify(new UserNotification($notification_model));
            }

        }
        
        
        public function test_notify()
        {
            $notify_data = [
                 "title_en" => trans('api.create_room_title'),
                 "title_ar" => trans('api.create_room_title'),
                 "message_en" => trans('api.create_room_message'),
                 "message_ar" => trans('api.create_room_message'),
                 "type" => "room",
                 "id" => 1,
            ];
    
            $this->sendAdminNotification($notify_data);
        }

        public function sendWpOtp($code,$phone)
        {
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://graph.facebook.com/v18.0/218620691341999/messages',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{ "messaging_product": "whatsapp", "to": "'.$phone.'", "type": "template", "template": { "name": "sai_live", "language": { "code": "en" } ,
            "components": [
                {
                    "type": "button",
                    "sub_type": "url",
                    "index": 0,
                    "parameters": [
                    {
                        "type": "text",
                        "text": "'.$code.'"
                    }
                    ]
                },
                {
                    "type": "body",
                    "parameters": [
                        {
                            "type": "text",
                            "text": "'.$code.'"
                        }
                    ]
                }
                ]
            } }
            ',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer EAAXSKZBhWnzgBOxbsq3NPH3K6yWDC6snQB8AzAL4JPUzbrdeYT5UJrAnMfAZCgOWuczebnIo7cg1w5ZCo5kCDQASQV9tRkspiQVNPTTz1mweIf1LQHu1GJrY7KdrB6PPU3o1zZAfewMaP5m0jrcppubmyXZCfNdY4ViiuKDWpULlMS0vXFYln12ZAZCUKjwGeAzOGwTd1Wth7bhMLnF',
                'Cookie: ps_l=0; ps_n=0'
            ),
            ));

            $response = curl_exec($curl);
            


            curl_close($curl);
        }


        public function sendAdminNotificationV1($notifyData,$role,$permission)
        {
            $SERVER_API_KEY = $this->generateOAuthToken();
            $url = "https://fcm.googleapis.com/v1/projects/arab-live-271b4/messages:send";  // FCM API URL

            $FcmTokens =  User::whereNotNull('fcm_token')->where('type','admin')
                ->whereHas('roles',function($q) use($role,$permission) {
                    $q->where('name',$role)
                    ->whereHas('permissions',function($q) use($permission){
                        $q->where('name',$permission);
                    });
                })
                ->pluck('fcm_token')->all();



            $img_path = env('LOGO_PATH');


            $notify_data = [];

              if(app()->getLocale() == "ar")
              {
                  $notify_data = [
                      'body'=>$notifyData['message_ar'],
                      'title'=>$notifyData['title_ar'],
                      'image'=>$img_path,
                          'data' => [
                           'image'=>$img_path,
                           'type' => $notifyData['type'],
                           'id' => $notifyData['id'],
                          ],

                  ];
              }
              else{
                  $notify_data = [
                      'body'=>$notifyData['message_en'],
                      'title'=>$notifyData['title_en'],
                      'image'=>$img_path,
                          'data' => [
                           'image'=>$img_path,
                           'type' => $notifyData['type'],
                           'id' => $notifyData['id'],
                          ],

                  ];
              }


              $notification_model = [
                'body'=> ["en"=>$notifyData['message_en'],"ar"=>$notifyData['message_ar']],
                  'title'=>["en"=>$notifyData['title_en'],"ar"=>$notifyData['title_ar']],
                  'image'=>$img_path,
                      'data' => [
                       'image'=>$img_path,
                       'type' => $notifyData['type'],
                       'id' => $notifyData['id'],
                      ],
              ];

              $data = [
                  "registration_ids" => $FcmTokens,
                  "notification" => $notify_data,
                  'data' => [
                   'image'=>$img_path,
                   'type' => $notifyData['type'],
                   'id' => $notifyData['id'],
                   'sound' => 'dashboard_notification.mp3',
                  ],
              ];

              $encodedData = json_encode($data);

              $headers = [
                  'Authorization: Bearer ' . $SERVER_API_KEY,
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



              if ($result === FALSE) {
                  die('Curl failed: ' . curl_error($ch));
              }


              //save general notification to all users
              foreach($FcmTokens as $fcm)
              {
                  $user = User::where('fcm_token',$fcm)->first();
                  $user->notify(new UserNotification($notification_model));
              }

        }

       public function sendOTPTaqnyatMessage($phone, $code)
{
    $phone = str_replace("+", "", $phone);

    // استخراج مفتاح الدولة (أول 3 أرقام غالباً)
    $countryCode = substr($phone, 0, 3);

    // تعيين اسم المرسل حسب البلد
    $sender = match ($countryCode) {
        '974' => 'mabarkEST', // قطر
        '965' => 'mabarkEST', // الكويت
        '968' => 'mabarkEST', // عمان
        '962' => 'mabarkEST', // الأردن
        '966' => 'SAi-it', // السعودية
        default => 'mabarkEST', // باقي الدول
    };

    $apiURL = 'https://api.taqnyat.sa/v1/messages';

    $postInput = [
        "recipients" => [
            $phone,
        ],
        "body" => "Your verification code : " . $code . " For login SAI",
        "sender" => 'Sai.live',
    ];

    $headers = [
        'Content-Type' => 'application/json',
        'Authorization' => 'c83bf5aba341ba32d829fcda4f11cfed',
    ];

    $response = Http::withHeaders($headers)->post($apiURL, $postInput);

    $statusCode = $response->status();
    $responseBody = json_decode($response->getBody(), true);
 $log = Log::channel('custom_log');
 $log->info($responseBody);
    // optional: log response or handle errors
}



        public function sendOTPTaqnyatMessageV1(Request $request)
        {
            $phone = str_replace("+", "", $request->phone);

            $apiURL = 'https://api.taqnyat.sa/v1/messages';

            $postInput = [
                "recipients"=> [
                    $request->phone,
                ],
                "body" => "Welcome To SaiLive App Your Code is : ".$request->code,
                "sender" => "sai.live"
            ];

            $headers = [
                'Content-Type' => 'application/json',
                'Authorization' => 'c83bf5aba341ba32d829fcda4f11cfed',
            ];

            $response = Http::withHeaders($headers)->post($apiURL, $postInput);

            $statusCode = $response->status();
            $responseBody = json_decode($response->getBody(), true);

            return $responseBody;
        }

        //send messages by mail
        public function sendCodeByMail($email,$message){

        }

        function base64UrlEncode($text)
{
    return str_replace(
        ['+', '/', '='],
        ['-', '_', ''],
        base64_encode($text)
    );
}

function generateOAuthToken()
{
    // Read service account details
    $authConfigString = file_get_contents(asset("arab-live-271b4-firebase-adminsdk-4hqfc-17b5395ff9.json"));

    // Parse service account details
    $authConfig = json_decode($authConfigString);

    // Read private key from service account details
    $secret = openssl_get_privatekey($authConfig->private_key);

    // Create the token header
    $header = json_encode([
        'typ' => 'JWT',
        'alg' => 'RS256'
    ]);

    // Get seconds since 1 January 1970
    $time = time();

    // Allow 1 minute time deviation between client en server (not sure if this is necessary)
    $start = $time - 60;
    $end = $start + 3600;

    // Create payload
    $payload = json_encode([
        "iss" => $authConfig->client_email,
        "scope" => "https://www.googleapis.com/auth/firebase.messaging",
        "aud" => "https://oauth2.googleapis.com/token",
        "exp" => $end,
        "iat" => $start
    ]);

    // Encode Header
    $base64UrlHeader = $this->base64UrlEncode($header);

    // Encode Payload
    $base64UrlPayload = $this->base64UrlEncode($payload);

    // Create Signature Hash
    $result = openssl_sign($base64UrlHeader . "." . $base64UrlPayload, $signature, $secret, OPENSSL_ALGO_SHA256);

    // Encode Signature to Base64Url String
    $base64UrlSignature = $this->base64UrlEncode($signature);

    // Create JWT
    $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;

    //-----Request token, with an http post request------
    $options = array('http' => array(
        'method'  => 'POST',
        'content' => 'grant_type=urn:ietf:params:oauth:grant-type:jwt-bearer&assertion=' . $jwt,
        'header'  => "Content-Type: application/x-www-form-urlencoded"
    ));
    $context  = stream_context_create($options);
    $responseText = file_get_contents("https://oauth2.googleapis.com/token", false, $context);

    $response = json_decode($responseText);

    return $response->access_token;
}

    
    

}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProfileShowResource;
use App\Http\Resources\ChatRoomCardResource;
use App\Models\User;
use App\Models\Setting;
use App\Models\Page;
use App\Models\RoomGame;
use App\Models\BlockedUser;
use App\Models\FriendRequest;
use App\Models\CommonQuestion;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ProfileVisitorCollectionResource;
use App\Http\Resources\ProfileVisitorResource;
use App\Http\Resources\ChatMemberCardResource;
use App\Http\Resources\BlockUserResource;
use App\Http\Resources\UserGiftResource;
use App\Http\Resources\PageResource;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\QuestionResource;
use App\Http\Resources\OnlineUserResource;
use Illuminate\Http\Request;
use App\Models\ChatRoomMember;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\FollowerResource;
use App\Models\BalanceGamePlayer;
use App\Models\GamePlayer;
use Illuminate\Support\Facades\Log;
use Pusher\Pusher;
use Illuminate\Support\Facades\Cache;

class BaishunController extends Controller
{

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    
    }

    public function getTokenSS(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_id' => 'required|integer',
            'user_id' => 'required|string',
            'code' => 'required|string',
            'signature' => 'required|string',
            'signature_nonce' => 'required|string',
            'timestamp' => 'required|integer',
        ]);
        $log = Log::channel('custom_log');
        if ($validator->fails()) {
          $log->warning("Validtior eroor");
            return response()->json([
                'code' => 1080,
                'message' => 'failed',
                'unique_id' => null,
                'data' => [
                    'ss_token' => null,
                    'expire_date' => null,
                ],
            ]);
        }

        $user = User::find($request->user_id);
        if (!$user) {
              $log->warning("user eroor");
            return response()->json([
                'code' => 1080,
                'message' => 'failed user not found',
                'unique_id' => null,
                'data' => [
                    'ss_token' => null,
                    'expire_date' => null,
                ],
            ]);
        }


        $payload = [
            'app_id' => $request->app_id,
            'user_id' => $request->user_id,
            'issued_at' => time(),
            'expire_date' => time() + 3600 * 24 * 7
        ];


        $ss_token = base64_encode(json_encode($payload));
        $user->ss_token = $ss_token;
        $user->save();
  $log->warning("token generet");
        return response()->json([
            'code' => 0,
            'message' => 'succeed',
            'unique_id' => uniqid(),
            'data' => [
                'ss_token' => $ss_token,
                'expire_date' => $payload['expire_date'] * 1000,
            ],
        ]);
    }

    public function getUserInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_id' => 'required|integer',
            'user_id' => 'required|string',
            'ss_token' => 'required|string',
            'client_ip' => 'nullable|string',
            'game_id' => 'required|integer',
            'signature' => 'required|string',
            'signature_nonce' => 'required|string',
            'timestamp' => 'required|integer',
        ]);

        $log = Log::channel('custom_log');
$log->warning("get info");
        if ($validator->fails()) {
            return response()->json([
                'code' => 1080,
                'message' => 'failed',
                'unique_id' => null,
                'data' => [
                    'ss_token' => null,
                    'expire_date' => null,
                ],
            ]);
        }

        $tokenPayload = json_decode(base64_decode($request->ss_token), true);

        if (!$tokenPayload || $tokenPayload['user_id'] !== $request->user_id) {
            return response()->json([
                'code' => 1010,
                'message' => 'Invalid ss_token',
            ], 400);
        }

        if (time() > $tokenPayload['expire_date']) {
            return response()->json([
                'code' => 1011,
                'message' => 'ss_token expired',
            ], 400);
        }

        $user = User::where('id', $request->user_id)->where('ss_token', $request->ss_token)->first();
        if (!$user) {
            return response()->json([
                'code' => 1011,
                'message' => 'ss_token expired',
            ], 400);
        }
        $userData = [
            'user_id' => (string) $user->id,
            'user_name' => (string) $user->name,
            'user_avatar' => (string) $user->profile_img,
            'balance' => $user->gold_value,

            'balance_list' => [
                [
                    'name' => 'Coin',
                    'currency_type' => 1,
                    'currency_amount' =>$user->gold_value,
                ],

            ],
            'user_type' => 1,
            'release_cond' => 0,
        ];
$log->warning($userData);

        return response()->json([
            'code' => 0,
            'message' => 'succeed',
            'unique_id' => uniqid(),
            'data' => $userData,
        ]);
    }

    public function updateSSToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_id' => 'required|integer',
            'user_id' => 'required|string',
            'ss_token' => 'required|string',
            'signature' => 'required|string',
            'signature_nonce' => 'required|string',
            'timestamp' => 'required|integer',
        ]);
        $log = Log::channel('custom_log');
$log->warning("update token");
        if ($validator->fails()) {
            return response()->json([
                'code' => 1080,
                'message' => 'failed',
                'unique_id' => null,
                'data' => [
                    'ss_token' => null,
                    'expire_date' => null,
                ],
            ]);
        }
        $tokenPayload = json_decode(base64_decode($request->ss_token), true);

        if (!$tokenPayload || $tokenPayload['user_id'] !== $request->user_id) {
            return response()->json([
                'code' => 1010,
                'message' => 'Invalid ss_token',
            ], 400);
        }

        $now = time();
        $expireAt = $tokenPayload['expire_date'] ?? 0;

        if ($expireAt > $now + 3600) {
            return response()->json([
                'code' => 1012,
                'message' => 'ss_token still valid, no need to update',
            ], 400);
        }

        $newPayload = [
            'app_id' => $request->app_id,
            'user_id' => $request->user_id,
            'issued_at' => $now,
            'expire_date' => $now + 3600 * 24 * 7,
        ];

        $newSSToken = base64_encode(json_encode($newPayload));
        $user=User::find($request->user_id);
        if(!$user){
            return response()->json([
                'code' => 1012,
                'message' => 'ss_token still valid, no need to update',
            ], 400);
        }
        $user->ss_token=$newSSToken;
        $user->save();

        return response()->json([
            'code' => 0,
            'message' => 'succeed',
            'unique_id' => uniqid(),
            'data' => [
                'ss_token' => $newSSToken,
                'expire_date' => $newPayload['expire_date'] * 1000,
            ],
        ]);
    }

    //
    public function changeBalance(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'app_id' => 'required|integer',
            'user_id' => 'required|string',
            'ss_token' => 'required|string',
            'currency_diff' => 'required|integer',
            'diff_msg' => 'required|string',
            'game_id' => 'required|integer',
            'room_id' => 'required|string',
            'game_round_id' => 'nullable|string',
            'order_id' => 'required|string',
            'change_time_at' => 'required|integer',
            'extend' => 'nullable|string',
            'msg_type' => 'nullable|string',
            'currency_type' => 'nullable|integer',
            'signature' => 'required|string',
            'signature_nonce' => 'required|string',
            'timestamp' => 'required|integer',
        ]);
                $log = Log::channel('custom_log');
$log->warning("change balance");
         if ($validator->fails()) {
            return response()->json([
                'code' => 1080,
                'message' => 'failed',
                'unique_id' => null,
                'data' => [
                    'ss_token' => null,
                    'expire_date' => null,
                ],
            ]);
        }
            $log->warning("change balance");
        $user=User::find($request->user_id);
        if(!$user){
           return response()->json([
                'code' => 1080,
                'message' => 'failed',
                'unique_id' => null,
                'data' => [
                    'ss_token' => null,
                    'expire_date' => null,
                ],
            ]);  
        }
        
         $userId = $request->user_id;
     

         {
           

            $userBalance = DB::table('users')
                ->where('id', $userId)
                // ->lockForUpdate()  
                ->first();

            if (!$userBalance) {
                return response()->json([
                    'code' => 1015,
                    'message' => 'User balance not found',
                ], 404);
            }

            $newBalance = $userBalance->gold_value + $request->currency_diff;
            $user->gold_value=$newBalance;
            $user->save();
            $user->addChargeGolds($request->currency_diff);

            if ($newBalance < 0) {
                return response()->json([
                    'code' => 1008,
                    'message' => 'Insufficient balance',
                ], 400);
            }

            $player=GamePlayer::where('user_id', $userId)
            ->where('room_id', $request->room_id)
            ->where('game_id', $request->game_id)
                ->first();
                if(!$player){
                    $player=new GamePlayer();
                    $player->user_id=$request->user_id;
                    $player->room_id=$request->room_id;
                    $player->game_id=$request->game_id;
                    $player->game_round_id=$request->game_round_id;
                    $player->order_id=$request->order_id;
                   
                }
                 $player->game_round_id=$request->game_round_id;
                 $player->order_id=$request->order_id;
                 $player->game_round_id=$request->game_round_id;
                 $player->balance+=$request->currency_diff;
                $player->save();

                $playerBalance=new BalanceGamePlayer();
                    $playerBalance->player_game_id=$player->id;
                    $playerBalance->game_round_id=$request->game_round_id;
                    $playerBalance->diff_msg=$request->diff_msg;
                    $playerBalance->save();
                  


            
            return response()->json([
                'code' => 0,
                'message' => 'succeed',
                'unique_id' => uniqid(),
                'data' => [
                    'currency_balance' => $user->gold_value,
                ],
            ]);
        } {
            // $lock->release();
        }
    }

     //app request this api to got the game list
    public function getGameList(Request $request)
    {
       
        $uid=$request->user_id;
        $params   = $request->all();
        $gameList = [
          
            
           [
                "id"   => 1077,
                "name" => "FRUITPARTY",
                "icon" => "https://game-center-test.jieyou.shop/game-icons/537a45446f71fa59b4cc5cd8e19aa917.png",
                "url"  => "https://game-center-test.jieyou.shop/game-packages/common-web/fruit-party/1.0.5/web-mobile/index.html",
                'active'=> RoomGame::where('room_id',$request->room_id)->where('game_id',1077)->first()?1:0
            ],
            [
                "id"   => 2001,
                "name" => "LUDO",
                "icon" => "https://game-center-test.jieyou.shop/game-icons/d265c6a01cabc1758bb6a2223088002a.png",
                "url"  => "https://game-center-test.jieyou.shop/game-packages/common-web/ludo/1.7.8/web-mobile/index.html",
                'active'=> RoomGame::where('room_id',$request->room_id)->where('game_id',2001)->first()?1:0
            ],
            //do more games
        ];
        //room_id client post
        $config   = $this->getConfig($request->room_id, $uid);
        $data     = [
            "config"    => $config,
            "game_list" => $gameList
        ];
        //dd($data);
        return response()->json(["data" => $data]);

    }

      public function getConfig($roomId, $uid)
    {

        $code = md5(time() . $uid);
        Cache::put('baishun_code_' . $code, $code, 3600);
        $config = [
            "appChannel" => "sailive",//baishun_appchannel game Config Vars from the game pannel
            "appId"      => "5715775013",////baishun_appid game Config Vars from the game pannel
            "userId"     => strval($uid),
            "code"       => $code,
            "roomId"     => 229,
            "gameMode"   => 2,
            "language"   => 2,
            "gameConfig" => [
                "sceneMode"    => 0,
                "currencyIcon" => "https://lklklive.com/lklkcoin.png",//TODO changge your Coins icon
            ],
            "gsp"        => 101,
        ];
        return $config;

    }

    public function activeGameRoom(Request $request){
        $user=Auth::user();
        $admin=ChatRoomMember::where('chat_room_id',$request->room_id)->where('user_id',$user->id)->wherenotin('type',['guest','member'])->first();
        if(!$admin){
             return $this->helper->sendResponseWithSuccess(null,'this info not found',false);
        }
        if($request->games){
            foreach($request->games as $game){
                $RoomGame=new RoomGame();
                $RoomGame->room_id=$request->room_id;
                $RoomGame->game_id=$game;
                $RoomGame->save();
            }
        }
        $data=  [
          
            
            [
                "id"   => 1077,
                "name" => "FRUITPARTY",
                "icon" => "https://game-center-test.jieyou.shop/game-icons/537a45446f71fa59b4cc5cd8e19aa917.png",
                "url"  => "https://game-center-test.jieyou.shop/game-packages/common-web/fruit-party/1.0.5/web-mobile/index.html",
                'active'=> RoomGame::where('room_id',$request->room_id)->where('game_id',1077)->first()?1:0
            ],
            [
                "id"   => 2001,
                "name" => "LUDO",
                "icon" => "https://game-center-test.jieyou.shop/game-icons/d265c6a01cabc1758bb6a2223088002a.png",
                "url"  => "https://game-center-test.jieyou.shop/game-packages/common-web/ludo/1.7.8/web-mobile/index.html",
                'active'=> RoomGame::where('room_id',$request->room_id)->where('game_id',2001)->first()?1:0
            ],
            //do more games
        ];

      return $this->helper->sendResponseWithSuccess($data,'this info not found',true);  



    }

     public function removeGameRoom(Request $request){
        $user=Auth::user();
        $admin=ChatRoomMember::where('chat_room_id',$request->room_id)->where('user_id',$user->id)->wherenotin('type',['guest','member'])->first();
        if(!$admin){
             return $this->helper->sendResponseWithSuccess(null,'this info not found',false);
        }
       RoomGame::where('room_id',$request->room_id)->wherein('game_id',$request->games)->delete();
       $data=  [
          
            
            [
                "id"   => 1077,
                "name" => "FRUITPARTY",
                "icon" => "https://game-center-test.jieyou.shop/game-icons/537a45446f71fa59b4cc5cd8e19aa917.png",
                "url"  => "https://game-center-test.jieyou.shop/game-packages/common-web/fruit-party/1.0.5/web-mobile/index.html",
                'active'=> RoomGame::where('room_id',$request->room_id)->where('game_id',1077)->first()?1:0
            ],
            [
                "id"   => 2001,
                "name" => "LUDO",
                "icon" => "https://game-center-test.jieyou.shop/game-icons/d265c6a01cabc1758bb6a2223088002a.png",
                "url"  => "https://game-center-test.jieyou.shop/game-packages/common-web/ludo/1.7.8/web-mobile/index.html",
                'active'=> RoomGame::where('room_id',$request->room_id)->where('game_id',2001)->first()?1:0
            ],
            //do more games
        ];

      return $this->helper->sendResponseWithSuccess($data,'',false);  

    }
}

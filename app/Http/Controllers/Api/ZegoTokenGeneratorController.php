<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use ZEGO\ZegoErrorCodes;
use ZEGO\ZegoServerAssistant;
use Illuminate\Http\Request;

class ZegoTokenGeneratorController extends Controller
{

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }
    


    public function generateZegoToken(Request $request)
    {
        $appId = env('ZEGO_APP_ID');
        $userId = $request->user_id;
        $secret = env('ZEOG_SECRET_KEY');
        //$appId, $userId, $secret, $effectiveTimeInSeconds, $payload
        $payload = json_encode( array([
            "room_id" => $request->room_id
        ]));

        $token = ZegoServerAssistant::generateToken04($appId,$userId,$secret,3600,$payload);
        
        if( $token->code == ZegoErrorCodes::success ){
        
            return $this->helper->sendResponseWithSuccess([
                "zego-token" => $token->token
            ],"Zego token",true); 
        }

        return $this->helper->sendResponseWithSuccess([
            "zego-token" => null
        ],"faild generate token",false); 
    }
}

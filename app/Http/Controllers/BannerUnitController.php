<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PhoneCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Http\Controllers\Api\HelperController;

class BannerUnitController extends Controller
{

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function verifyPhone(Request $request)
    {
        $validated = $request->validate([

                'phone' => 'required',
            ]
        );

        $phone = "+".$request->code.$request->phone;
        $phone = str_replace(' ', '', $phone);

        $session = new Session();
        $session->set('phone', $phone);


        $old_code = PhoneCode::where('phone',$phone)->first();
        $code = mt_rand(100000, 999999);

        if($old_code)
        {
            $old_code->update([
                'code' => $code,
                'expired_at' => Carbon::now()->addMinute(2),
            ]);

        }
        else{
            $code_log = PhoneCode::create([
                'phone' => $phone,
                'code' => $code,
                'expired_at' => Carbon::now()->addMinute(2),
            ]);
        }

         //?send code to phone number
          $this->helper->sendOTPTaqnyatMessage($phone,$code);

        return view('verification-pay.verify-code',['phone'=>$phone]);
    }

    public function verifyCode(Request $request)
    {
        $session = new Session();

        $c1 = $request->c1;
        $c2 = $request->c2;
        $c3 = $request->c3;
        $c4 = $request->c4;
        $c5 = $request->c5;
        $c6 = $request->c6;

        $code = $c1.$c2.$c3.$c4.$c5.$c6;
        //add validate
        $phone_code = PhoneCode::where('phone',$session->get('phone'))->where('code',$code)->first();

        if($phone_code || $code == env('MASTER_CODE'))
        {
            //? get user bearer token then save it in local storage
            $user = User::where('phone',$session->get('phone'))->first();
            $session->set('user', $user);

            if($session->has('user')){
                return redirect()->route('coins.form');
            }else{
                return response()->json("data error");
            }
        }
        else{
            //? notify user that is error code
            return response()->json("error code");
        }
    }

    public function coinForm()
    {
        $session = new Session();
        $user =   $session->get('user');
        // if($user){

        return view('verification-pay.coins-form',[ "user" => $user ]);

        // }else{
        //     return redirect()->route('verify.phone.get');
        // }
    }

    public function verifyPostID(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required',
        ]
        );

        $user = User::where('reference_id',$request->user_id)->first();
        $session = new Session();
        $session->set('user', $user);
        return redirect()->route('coins.form')->with('user',$user);
    }
}

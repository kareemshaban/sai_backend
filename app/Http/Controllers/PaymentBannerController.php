<?php

namespace App\Http\Controllers;

use App\Events\PresenceChannelEvent;
use App\Http\Controllers\Controller;
use App\Models\PaymentCoin;
use App\Models\User;
use Illuminate\Http\Request;
use Paytabscom\Laravel_paytabs\Facades\paypage;
use Symfony\Component\HttpFoundation\Session\Session;

class PaymentBannerController extends Controller
{
    //?  initiate payment page
    public function initiatePaymentPage(Request $request)
    {

        $session = new Session();
        $user =   $session->get('user');
        $lang = app()->getLocale() ?? "ar";


        $paymentCoin = PaymentCoin::create([
            "user_id" => $user->id,
            "coins_val" => $request->gold_value,
            "order_val" => $request->sar_value,
        ]);

        if ($paymentCoin) {

            $pay = paypage::sendPaymentCode('all')
                ->sendTransaction('sale', 'ecom')
                ->sendCart(
                    $paymentCoin->id,
                    $paymentCoin->order_val,
                    'no description'
                )
                ->sendCustomerDetails(
                    $user->name,
                    $user->phone.'@gmail.com',
                    $user->phone,
                    'test',
                    'Saudi',
                    'SAU',
                    'SAU',
                    '1234',
                    $request->ip()
                )
                ->sendHideShipping(true)
                ->sendURLs(
                    'https://arabchatapp.com/paytabs_return_url/'.$paymentCoin->id.'',
                    'https://sailivechat.com'
                )
                ->sendLanguage($lang)
                ->create_pay_page();

            return $pay;
        } else {
            return redirect()->back();
        }
    }

    public function successOrFailPayment($id)
    {
       

        $payment_trans =  PaymentCoin::where('id',$id)->first();

        $res = $this->isPaymentComplete($id);

        if($payment_trans){

            $payment_trans->update([
                'transaction_id' => $res['tran_ref'],
                'response_code' => $res['code'],
                'response_msg' => $res['response_msg'],
            ]);

        }
// $user = User::where('id',$payment_trans->user_id)->first();

//             if($user){
//                 //?add trans_id
//                 //?update gold value and send event
//                 $gold_val = $payment_trans->coins_val;
//                 $user->increment('gold_value', $gold_val);
//                         $user->addChargeGolds($gold_value);

//                 broadcast(new PresenceChannelEvent(["gold_value" => $gold_val], 'user.' . $user->id, "update.goldvalue"));
//             }

      //  if($res['status'] == "A")
        {
 
            $user = User::where('id',$payment_trans->user_id)->first();
            dd($user);
            if($user){
                //?add trans_id
                //?update gold value and send event
                $gold_val = $payment_trans->coins_val;
                $user->increment('gold_value', $gold_val);
                    
                $user->addChargeGolds($gold_val);

                broadcast(new PresenceChannelEvent(["gold_value" => $gold_val], 'user.' . $user->id, "update.goldvalue"));
            }

            return redirect()->route('success')->with('gold_val',$gold_val);
        }
        //else{

        //     return redirect()->route('faild');
        // }
    }

    public function success()
    {
        return view('verification-pay.success');
    }

    public function faild()
    {
        return view('verification-pay.fails');
    }

    public function isPaymentComplete($id)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://secure.paytabs.sa/payment/query',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "profile_id": 112876,
            "cart_id": "'.$id.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'authorization: SJJNHTDB6J-JJNL96KBMG-RGDZHMGHMB',
            'Content-Type: application/json'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $arr = json_decode($response,true);

        return [
            "code" => $arr[0]['payment_result']['response_code'] ,
            "status" => $arr[0]['payment_result']['response_status'],
            "sar_tran_total" => $arr[0]['tran_total'],
            "tran_ref" => $arr[0]['tran_ref'],
            "response_msg" => $arr[0]['payment_result']['response_message'],
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Events\PresenceChannelEvent;
use App\Http\Controllers\Controller;
use App\Models\PaymentCoin;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Session\Session;

class PaymentBannerV1Controller extends Controller
{

    public function initPaymentLink(Request $request)
    {

        $session = new Session();
        $user =   $session->get('user');

        $lang = app()->getLocale();

        $paymentCoin = PaymentCoin::create([
            "user_id" => $user->id,
            "coins_val" => $request->sar_value,
            "order_val" => $request->gold_value,
        ]);


        if ($paymentCoin) {

            $trackid = $paymentCoin->id;
            $amount = $paymentCoin->coins_val;
            $customerEmail = $user->id.'email@gmail.com';
            $url = env('URWAY_PAYMENT_URL');

            $txn_details =
                $trackid."|".env('URWAY_TERMINAL_ID')."|".env('URWAY_TERMINAL_PASSWORD')."|".env('URWAY_MERCHANT_KEY')."|".$amount."|SAR";
            $hash = hash('sha256', $txn_details);

            $data = array(
                'trackid' => $trackid,
                'terminalId' => env('URWAY_TERMINAL_ID'),
                'customerEmail' => $customerEmail,
                'action' => "1",
                'merchantIp' => request()->ip(),
                'password' => env('URWAY_TERMINAL_PASSWORD'),
                'currency' => "SAR",
                'country' => "SA",
                'amount' => $amount,
                'requestHash' => $hash,
                "udf1" => "",
                "udf2" => "https://arabchatapp.com/callback-url/".$trackid,
                "udf3" => $lang,
                "udf4" => "",
                "udf5" => "",
            );

            $encodedData = json_encode($data);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($encodedData)
                )
            );
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            //execute post
            $result = curl_exec($ch);
            //close connection
            curl_close($ch);

            $urldecode = (json_decode($result, true));

            if ($urldecode['payid'] != NULL) {

                $url = $urldecode['targetUrl'] . "?paymentid=" . $urldecode['payid'];

                echo '<html>
                        <form name="myform" method="POST" action="' . $url . '">
                        <h1> Transaction is processing........</h1>
                        </form>
                        <script type="text/javascript">document.myform.submit();
                        </script>
                    </html>';
            } else {
             
                echo "<b>Something went wrong!!!!</b>";
            }
        }else{

            echo "<b>Something went wrong!!!!</b>";
        }
    }

    public function callBackReturnUrl($trackid)
    {

        $paymentCoin = PaymentCoin::where('id',$trackid)->first();
        $user = User::where('id',$paymentCoin->user_id)->first();
        $trackid = $paymentCoin->id;
        $amount = $paymentCoin->coins_val;
        $lang = app()->getLocale();

        $txn_details1=
        "".$trackid."|".env('URWAY_TERMINAL_ID')."|".env('URWAY_TERMINAL_PASSWORD')."|".env('URWAY_MERCHANT_KEY')."|".$amount."|SAR";
        $requestHash1 = hash('sha256', $txn_details1);
        $url = env('URWAY_PAYMENT_URL');


        $requestHash
        ="".$_GET['TranId']."|".env('URWAY_MERCHANT_KEY')."|".$_GET['ResponseCode']."|".$amount."";
        $hash=hash('sha256', $requestHash);



        $data = array(
            'trackid' => $trackid,
            'terminalId' => env('URWAY_TERMINAL_ID'),
            'action' => '10',
            'merchantIp' => request()->ip(),
            'password'=> env('URWAY_TERMINAL_PASSWORD'),
            'currency' => "SAR",
            'transid' => $_GET['TranId'],
            'amount' => $amount,
            "udf1" => "",
            "udf2" => "https://arabchatapp.com/callback-url/".$trackid,
            "udf3" => $lang,
            "udf4" => "",
            "udf5" => "",
            'requestHash' => $requestHash1
        );

        $encodedData = json_encode($data);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($encodedData))
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        //execute post
        $apiresult = curl_exec($ch);

        $urldecodeapi=(json_decode($apiresult,true));
        $inquiryResponsecode=$urldecodeapi['responseCode'];
        $inquirystatus=$urldecodeapi['result'];

        $paymentCoin->update([
            'transaction_id' => $_GET['TranId'],
            'response_code' => $inquiryResponsecode,
        ]);

        


        if($_GET['Result']== "Successful")
        {
            if($inquirystatus=='Successful' || $inquiryResponsecode=='000'){
            //Success Message
                if($user){
                    //?add trans_id
                    //?update gold value and send event
                    $gold_val = $paymentCoin->order_val;
                    $user->increment('gold_value', $gold_val);
                                    $user->addChargeGolds($gold_val);

                    broadcast(new PresenceChannelEvent(["gold_value" => $gold_val], 'user.' . $user->id, "update.goldvalue"));
                }

                return redirect()->route('success')->with('gold_val',$gold_val);

            }else {
                //Contact System Administrator Message
         
                return redirect()->route('faild');
            }
        }
        else
        {
            //Unsuccessful Message
        
            return redirect()->route('faild');
        }

    }
}

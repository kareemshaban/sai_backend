<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketCategory;
use App\Models\Product;
use App\Models\User;
use App\Models\UserRechargeGold;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\MarketHomeResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\MarketCategoryResource;
use App\Events\PresenceChannelEvent;

use Illuminate\Http\Request;

class PaymentController extends Controller
{

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }
    
    
    public function successCallBack()
    {
        $gold_value = request('gold_value');
        $auth_user = User::find(request('user_id'));
        
        //update gold value
        $auth_user->increment('gold_value',$gold_value);
        
        $auth_user->addChargeGolds($gold_value);
        
        //send event
        
        broadcast(new PresenceChannelEvent([ "gold_value" => $auth_user->gold_value ],'user.'.$auth_user->id,"update.goldvalue"))->toOthers();
        
        return $this->helper->sendResponse(null,'successfully update gold value');
    }
     public function errorCallBack(){
         $auth_user = User::find(request('user_id'));
       return $this->helper->sendResponse(null,'fail response');  
     }

    // public function callBackPayment()
    // {
    //     $apiURL = 'https://api-qa.myfatoorah.com';
    //     $apiKey = '8XY-iRv2qxIYMiGXjnoVanBzSqFDEU2AdUYeirxzrKn16K8GTxHGiWLdXQFGBXj6iZEKm8BUFZzPNSG8_vHbdTzfoJNaAtQAXLSrpbNx0c7kSb5E2-Ru0srL7C0qsrtGckcuSe1Qvl3ZHuxj0wHsz3AwOAhCO6mRkd5EVT6AgS3QPGZmJjg1_1lbYQ3s1gOu-kGgQf8RsX8Slaq9fkV94138KABE0DN0x08CMdigARTxKwRbxOhhW2IX4d1Z1uGmfa1p7TS5CbbyrWjp4suOhoWceseumJnQ92tFrBfScaCQVLpeUYYekopeyNl-yHISjzRxqDo0Zt7q42wsgAKeoss-Wphp9LACtkckI5hpTo5IrUryIkNL78NDFMABZ_fHB3JXjwxtq385M2gFl81OYzVQFpx0rBt7slR7Ns3vqD2F5sURmSzhGmTtVDWV_Qu7ONHVzCmAQKgMlTdhy6PrZftUaoZKRMosgFU0de12BjkGqjS3wjSBZXIDyXIryD9Jk8HlBSIbY532fDIfZy8Io7CrapEgf083Sf9szVR5EPIBBxti4ALgHCooWX9kXJX49opDhjzreFk840Pz_qkeOoKOmL5kutqL4MQAvAHzemxfeL3Eop-DTY5Gu4AZDxh_T-qlXqMPIE4b5ss4DZUUn7dmh300ARQysLPaJx0UsNQMimhUBwdhpqcu6zp03SCEYlGUx8tVxadUfgZd6UBNw12id9hIDiF3oloWIm99s6jMHJcc'; //Test token value to be placed here: https://myfatoorah.readme.io/docs/test-token
        
    //     // $apiURL = env('MYFATOORAH_API_URL');
    //     // $apiKey = env('MYFATOORAH_API_KEY');
    //     $currency_iso = env('MYFATOORAH_CURRENCY');
        
    //     //Fill POST fields array, check https://myfatoorah.readme.io/docs/initiate-payment#request-model
    //     $ipPostFields = ['InvoiceAmount' => 100, 'CurrencyIso' => 'QAR'];
        
    //     //Call endpoint
    //     $paymentMethods = $this->initiatePayment($apiURL, $apiKey, $ipPostFields);
        
    //     //dd($paymentMethods);
        
    //     //You can save $paymentMethods information in database to be used later
    //     $paymentMethodId = 2;
    //     /*foreach ($paymentMethods as $pm) {
    //         if ($pm->PaymentMethodEn == 'VISA/MASTER') {
    //             $paymentMethodId = $pm->PaymentMethodId;
    //             break;
    //         }
    //     }*/
        
    //     /* ------------------------ Call ExecutePayment Endpoint -------------------- */
    //     //Fill customer address array
    //     /* $customerAddress = array(
    //       'Block'               => 'Blk #', //optional
    //       'Street'              => 'Str', //optional
    //       'HouseBuildingNo'     => 'Bldng #', //optional
    //       'Address'             => 'Addr', //optional
    //       'AddressInstructions' => 'More Address Instructions', //optional
    //       ); */
        
    //     //Fill invoice item array
    //     /* $invoiceItems[] = [
    //       'ItemName'  => 'Item Name', //ISBAN, or SKU
    //       'Quantity'  => '2', //Item's quantity
    //       'UnitPrice' => '25', //Price per item
    //       ]; */
        
    //     //Fill suppliers array
    //     /* $suppliers = [
    //     		[
    //       	'SupplierCode'  => 1, 
    //      	 	'InvoiceShare'  => '2',
    //       	'ProposedShare' => null,
    //       	]
    //       ]; */
        
    //     //Fill POST fields array, check https://myfatoorah.readme.io/docs/execute-payment#required-fields
    //     $postFields = [
    //         //Fill required data
    //         'paymentMethodId' => $paymentMethodId,
    //         'InvoiceValue'    => '50',
    //         'CallBackUrl'     => 'https://example.com/callback.php',
    //         'ErrorUrl'        => 'https://example.com/callback.php', //or 'https://example.com/error.php'    
    //             //Fill optional data
    //             //'CustomerName'       => 'fname lname',
    //             //'DisplayCurrencyIso' => 'KWD',
    //             //'MobileCountryCode'  => '+965',
    //             //'CustomerMobile'     => '1234567890',
    //             //'CustomerEmail'      => 'email@example.com',
    //             //'Language'           => 'en', //or 'ar'
    //             //'CustomerReference'  => 'orderId',
    //             //'CustomerCivilId'    => 'CivilId',
    //             //'UserDefinedField'   => 'This could be string, number, or array',
    //             //'ExpiryDate'         => '', //The Invoice expires after 3 days by default. Use 'Y-m-d\TH:i:s' format in the 'Asia/Kuwait' time zone.
    //             //'SourceInfo'         => 'Pure PHP', //For example: (Laravel/Yii API Ver2.0 integration)
    //             //'CustomerAddress'    => $customerAddress,
    //             //'InvoiceItems'       => $invoiceItems,
    //       			//Suppliers       		 => $suppliers
    //     ];
        
    //     //Call endpoint
    //     $data = $this->executePayment($apiURL, $apiKey, $postFields);
        
        
    //     // dd($data);
        
    //     //You can save payment data in database as per your needs
    //     $invoiceId   = $data->InvoiceId;
    //     $paymentLink = $data->PaymentURL;
        
    //     //****get query parameters****//    
        
    //     // $parts = parse_url($paymentLink);
    //     // parse_str($parts['query'], $query);
    //     // dd($query['invoiceKey'],$query['paymentGatewayId']);
        
    //     //Redirect your customer to the payment page to complete the payment process
    //     //Display the payment link to your customer
    //     echo "Click on <a href='$paymentLink' target='_blank'>$paymentLink</a> to pay with invoiceID $invoiceId.";
    //     die;
    // }
    
    public function initiatePayment($apiURL, $apiKey, $postFields)
    {
        $json = $this->callAPI("$apiURL/v2/InitiatePayment", $apiKey, $postFields);
        return $json->Data->PaymentMethods;
    }
    
    
    public function executePayment($apiURL, $apiKey, $postFields)
    {
         $json = $this->callAPI("$apiURL/v2/ExecutePayment", $apiKey, $postFields);
         return $json->Data;
    }
    
    
    public function callAPI($endpointURL, $apiKey, $postFields = [], $requestType = 'POST')
    {
           $curl = curl_init($endpointURL);
           
            curl_setopt_array($curl, array(
                CURLOPT_CUSTOMREQUEST  => $requestType,
                CURLOPT_POSTFIELDS     => json_encode($postFields),
                CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
                CURLOPT_RETURNTRANSFER => true,
            ));
        
            $response = curl_exec($curl);
            $curlErr  = curl_error($curl);
        
            curl_close($curl);
        
            if ($curlErr) {
                //Curl is not working in your server
                die("Curl Error: $curlErr");
            }
        
            $error = $this->handleError($response);
            if ($error) {
                die("Error: $error");
            }
        
            return json_decode($response); 
    }
    
    public function handleError($response)
    {
            $json = json_decode($response);
            if (isset($json->IsSuccess) && $json->IsSuccess == true) {
                return null;
            }
        
            //Check for the errors
            if (isset($json->ValidationErrors) || isset($json->FieldsErrors)) {
                $errorsObj = isset($json->ValidationErrors) ? $json->ValidationErrors : $json->FieldsErrors;
                $blogDatas = array_column($errorsObj, 'Error', 'Name');
        
                $error = implode(', ', array_map(function ($k, $v) {
                            return "$k: $v";
                        }, array_keys($blogDatas), array_values($blogDatas)));
            } else if (isset($json->Data->ErrorMessage)) {
                $error = $json->Data->ErrorMessage;
            }
        
            if (empty($error)) {
                $error = (isset($json->Message)) ? $json->Message : (!empty($response) ? $response : 'API key or API URL is not correct');
            }
        
            return $error;
    }
    
}
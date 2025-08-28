<?php

namespace App\Http\Controllers\Api;

use App\Events\PresenceChannelEvent;
use App\Http\Controllers\Controller;
use App\Models\RedeemRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ReedemResource;
use App\Http\Resources\PaginationResource;

class RedeemController extends Controller
{
    //

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function sendRedeemRequest(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'transfer_type' => 'required|in:bank,paypal',
            'redeem_value' => 'required|numeric|integer',
            'paybal_id' => 'required_if:transfer_type,paybal',
            'paybal_repeat_id' => 'required_if:transfer_type,paybal|same:paybal_id',
            'iban' => 'required_if:transfer_type,bank',
            'bank_name' => 'required_if:transfer_type,bank'
        ],[
            "transfer_type.required" => trans('api.transfer_type_required'),
            "transfer_type.in" => trans('api.transfer_type_in'),
            "redeem_value.required" => trans('api.redeem_value_required'),
            "paybal_id.required_if" => trans('api.paybal_id_required_if'),
            "paybal_repeat_id.required_if" => trans('api.paybal_repeat_id_required_if'),
            "paybal_repeat_id.same" => trans('api.paybal_repeat_same'),
            "iban.required_if" => trans('api.iban_required_if'),
            "bank_name.required_if" => trans('api.bank_name_required_if'),
        ]);

        if ($validator->fails()) {
            return $this->helper->sendError($validator->errors(), 'validation errors', $code = 200);
        }

        $user = Auth::user();

        //?send request only once in month
        $has_request = DB::table('redeem_requests')
            ->where('user_id', $user->id)
            ->whereIn('statue',["pending","accepted"])
            ->whereMonth("created_at", Carbon::now()->month)
            ->whereYear("created_at",Carbon::now()->year)
            ->first();

        if ($has_request) {
            return $this->helper->sendResponseWithSuccess(null, trans('api.cannot_request'), true);
        } else {

            if($request->redeem_value <= $user->gold_value){

               $redeem_total = round($request->redeem_value / 150,2);

               if($request->redeem_value < 500)
               {
                return $this->helper->sendResponseWithSuccess(null, trans('api.redeem_value_min_max'), false);
               }
               
               else{
                    $redeem = new RedeemRequest();
                    $redeem->user_id = $user->id;
                    $redeem->redeem_value = $request->redeem_value;
                    $redeem->redeem_total = $redeem_total;
                    $redeem->transfer_type = $request->transfer_type;
                    $account_info = [];

                    if ($request->transfer_type == "bank") {
                        $account_info['name'] = $request->name;
                        $account_info['iban'] = $request->iban;
                        $account_info['bank_name'] = $request->bank_name;
                        $account_info['country'] = $request->country;
                    } else {
                        //?paybal
                        $account_info['paybal_id'] = $request->paybal_id;
                    }

                    $redeem->account_info = $account_info;
                    $redeem->save();

                    //?update gold value and send event
                    $user->decrement('gold_value', $request->redeem_value);
                    broadcast(new PresenceChannelEvent(["gold_value" => $user->gold_value], 'user.' . $user->id, "update.goldvalue"));

                    //?send notify to admins
                    $notify_data = [
                        "title_en" => __('api.new_request', [], 'en'),
                        "title_ar" => __('api.new_request', [], 'ar'),
                        "message_en" => __('api.new_request_message', [], 'en') . $user->name,
                        "message_ar" =>  __('api.new_request_message', [], 'ar') . $user->name,
                        "type" => "redeem_request",
                        "id" => $redeem->id,
                    ];

                    $this->helper->sendAdminNotificationV1($notify_data, 'Admin', 'management-requests');


                    return $this->helper->sendResponseWithSuccess(null, trans('api.successfully_redeem_request'), true);
                }
          }
          else{

            return $this->helper->sendResponseWithSuccess(null, trans('api.no_gold'), false);
          }
        }
    }

//redeems history

public function myRedeemsHistory(){
    $user=Auth::user();

    $redeems=RedeemRequest::where('user_id',$user->id)->where('statue','accepted')->paginate(10);

    if(count($redeems)==0){
        return $this->helper->sendResponseWithSuccess(null,'',true);

    }
    else{
        return $this->helper->sendResponseWithSuccess(["data" => ReedemResource::collection($redeems) ,"pagination" => new PaginationResource($redeems) ] ,"my withdrall history",true);        

    }

}


}

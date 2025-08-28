<?php

namespace App\Http\Controllers\Dashboard;

use App\Events\PresenceChannelEvent;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\HelperController;
use App\Models\RedeemRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RedeemController extends Controller
{
    //

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function index(Request $request,$type)
    {
        if(!auth()->user()->can('management-requests'))abort(403);

        if ($request->ajax())
        {

            $columns = array(
                0 =>'id',
                1 => 'user_id',
                2 => 'redeem_value',
                3 => 'statue',
                4 => 'transfer_type',
                5 => 'created_at',
            );

            $req_data = RedeemRequest::where('statue',$type);

            $totalData = $req_data->count();

            $totalFiltered = $totalData;

            $limit = $request->input('length');
            $start = $request->input('start');
            $order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir');

            if(empty($request->input('search.value')))
            {
                $posts = $req_data->offset($start)
                    ->limit($limit)
                    ->orderBy($order,$dir)
                    ->get();
            }
            else {
                $search = $request->input('search.value');

                //  ->where('reference_id ','LIKE',"%{$search}%")
                $res = $req_data->with('user')->
                where('redeem_value','LIKE',"%{$search}%")
                ->OrwhereHas('user',function($q) use($search){
                    $q->where('reference_id','LIKE',"%{$search}%");
                });

                $posts =    $res
                    ->where('statue',$type)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order,$dir)
                    ->get();

                $totalFiltered = $res->count();
            }

            $data = array();
            if(!empty($posts))
            {
                foreach ($posts as $post)
                {
                    $show =  "";
                    $edit =  "";
                    $statue = "";
                    $nestedData['id'] = $post->id;
                    $nestedData['user_id'] = '<span class="badge bg-dark">'.$post->user->reference_id.'</span>' ;

                    $nestedData['redeem_value'] = $post->redeem_value;

                    $nestedData['redeem_total'] = $post->redeem_total;

                    $nestedData['created_at'] = date('j M Y h:i a',strtotime($post->created_at));

                    if($post->statue == "pending")
                    {
                        $statue = '<span class="badge bg-warning">'.trans('dashboard.pending').'</span>';
                    }else if($post->statue == "accepted")
                    {
                        $statue = '<span class="badge bg-success">'.trans('dashboard.accepted').'</span>';
                    }
                    else{
                        $statue = '<span class="badge bg-danger">'.trans('dashboard.rejected').'</span>';
                    }

                    $nestedData['statue'] = $statue;

                    $nestedData['transfer_type'] = $post->transfer_type;


                    $actionBtn = $type == "pending" ? '<div class="dropdown">
                                <a href="#" class="badge bg-teal dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.$post->statue.'</a>

                                <div class="dropdown-menu dropdown-menu-end" style="">
                                    <a  id='.$post->id.' class="accept-btn dropdown-item" style="cursor: pointer;">
                                        <span class="bg-success border-success rounded-pill p-1 me-2"></span>
                                        '.trans('dashboard.accepted').'
                                    </a>
                                    <a  id='.$post->id.' class="reject-btn dropdown-item" style="cursor: pointer;">
                                        <span class="bg-danger border-danger rounded-pill p-1 me-2"></span>
                                        '.trans('dashboard.rejected').'
                                    </a>

                                </div>
                            </div>' : '-';

                    $nestedData['action'] =  $actionBtn;

                    $view_btn = '<a href="'.route("admin.redeem.request.view",["id"=>$post->id]).'" class="text-body">
                                    <i class="ph-gear"></i>
                                </a>';

                    $delete_btn = $type != "pending" ? '<a id="alert_'.$post->id.'" class="text-body mx-2 delete-btn" style="cursor: pointer;">
                                        <i class="ph-trash"></i>
                                    </a>' : '';            

                    $nestedData['view'] =  '<div class="d-inline-flex">
                                                 '.$view_btn.'
                                                 '.$delete_btn.'
                                            </div>';

                                   

                    $data[] = $nestedData;

                }
            }

            $json_data = array(
                "draw"            => intval($request->input('draw')),
                "recordsTotal"    => intval($totalData),
                "recordsFiltered" => intval($totalFiltered),
                "data"            => $data
            );

            return json_encode($json_data);
        }

        return view('redeem-requests.index',["page_name"=>trans($type.'-requests'),"type"=>$type]);
    }

    public function view($redeem_id)
    {
        if(!auth()->user()->can('management-requests'))abort(403);
        $redeem_req = RedeemRequest::find($redeem_id);


        $total_value = round($redeem_req->redeem_value / 550,2);

        return view('redeem-requests.view',["redeem" => $redeem_req,"total_value"=>$total_value,"page_name"=>"redeem request"]);
    }

    public function rejectRequest($request_id)
    {
        if(!auth()->user()->can('management-requests'))abort(403);

        $redeem_req = RedeemRequest::find($request_id);

        if($redeem_req){

            $redeem_req->update([
                "statue" => "rejected"
            ]);

            $redeem_req->user->increment('gold_value',$redeem_req->redeem_value);
            broadcast(new PresenceChannelEvent(["gold_value" => $redeem_req->user->gold_value], 'user.' . $redeem_req->user->id, "update.goldvalue"));

            $notify_data = [
                "title_en" => __('api.reject_request', [], 'en'),
                "title_ar" => __('api.reject_request', [], 'ar'),
                "message_en" => __('api.reject_request_message', [], 'en'),
                "message_ar" =>  __('api.reject_request_message', [], 'ar'),
                "type" => "redeem_request",
                "id" => $redeem_req->id,
                "image" => null,
            ];

            $this->helper->sendNotification($notify_data,$redeem_req->user->id);

            return response()->json(["success" => true,"message" => trans('dashboard.edit_message')]);
        }
    }

    public function acceptRequest($request_id)
    {
        if(!auth()->user()->can('management-requests'))abort(403);
        $redeem_req = RedeemRequest::find($request_id);

        if($redeem_req)
        {
            $redeem_req->update([
                "statue" => "accepted"
            ]);

            
            $notify_data = [
                "title_en" => __('api.accept_request', [], 'en'),
                "title_ar" => __('api.accept_request', [], 'ar'),
                "message_en" => __('api.accept_request_message', [], 'en'),
                "message_ar" =>  __('api.accept_request_message', [], 'ar'),
                "type" => "redeem_request",
                "id" => $redeem_req->id,
                "image" => null,
            ];

            $this->helper->sendNotification($notify_data,$redeem_req->user->id);

            return response()->json(["success" => true,"message" => trans('dashboard.edit_message')]);
        }
    }

    public function deleteRequest($request_id)
    {
        if(!auth()->user()->can('management-requests'))abort(403);
        $redeem_req = RedeemRequest::find($request_id);

        if($redeem_req){
        
            $redeem_req->delete();


            return response()->json(["success"=>1,"message"=>trans('dashboard.delete_message')]);

        }
        
        return response()->json(["success"=>0,"message"=>trans('dashboard.delete_message')]);
    }
}

<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;

use App\Models\Market\Market;
use App\Models\Market\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CustomerController extends Controller
{

    // function __construct()
    // {
    //     $this->middleware(['role:market','market_admin:list-customer'],['only' => ['index']]);
    //     $this->middleware(['market.id:customer'],['only' => ['show']]);
    // }

    public function index(Request $request,$slug)
    {
        $page_name = trans('dashboard.customers');
        $auth_id = auth()->user()->id;
        $market = Market::where('slug', $slug)->first();

        if ($request->ajax()) {

            $orders_users =   Order::where('market_id', $market->id)
            ->distinct()
            ->pluck('user_id');

            $data = User::whereIn('id', $orders_users)->get();

            return DataTables::of($data)
                ->editColumn('name', function ($data) {
                    return $data->name;
                })
                ->editColumn('phone',function ($data){
                    return $data->phone;
                })
                ->editColumn('email',function ($data){
                    return $data->email ?? '-';
                })
                ->addColumn('orders', function ($data) use($market) {
                    return $data->orders->where('market_id',$market->id)->count();
                })
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('active',function($data){
                    if($data->active == "0")
                    {
                        return '<span class="badge bg-danger">'.trans('dashboard.blocked').'</span>';
                    }
                    else{
                        return '<span class="badge bg-primary">'.trans('dashboard.active').'</span>';
                    }
                })
                ->addIndexColumn()
                ->addColumn('action', function($data) use($market){

                    $view_btn =  (auth()->user()->can('list-customer') || checkMarketAdmin($market) ) ? '
                    <a id="" href="'.route('market.customer.show',["id"=>$data->id,"slug"=>$market->slug]).'" class="dropdown-item">
                    <i class="ph ph-eye me-2"></i>
                    '.trans('dashboard.show').'
                    </a>' : '';



                $actionBtn = '<div class="d-inline-flex">
                    <div class="dropdown">
                        <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ph-list"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end" style="">'

                        .$view_btn.

                        '</div>
                    </div>
                </div>';

                    return $actionBtn;
                })
                ->rawColumns(['action','active'])
                ->make(true);
        }

        return view('market.customers.index',['page_name'=>$page_name,"market" => $market]);
    }


    public function show($slug,$id)
    {
        $user = User::findOrFail($id);


        $new_orders = Order::where('status','new')->where('user_id',$user->id)->count();
        $finished_orders = Order::where('status','finished')->where('user_id',$user->id)->count();
        $all_orders = Order::whereIn('status',['new','finished'])->where('user_id',$user->id)->count();

        $market = Market::where('slug', $slug)->first();
        $page_name = __('dashboard.customer_details');
        return view('market.customers.view', ['user'=>$user,
            'market' =>  $market,
            'page_name'=>$page_name,
            'all_orders' => $all_orders,
            'new_orders' => $new_orders,
            'finished_orders' => $finished_orders,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Market\Dashboard;


use App\Http\Controllers\Controller;
use App\Models\Market\Market;
use App\Models\Market\MarketCoupons;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CoupounController extends Controller
{

    function __construct()
    {
        $this->middleware(['permission:list-coupon'], ['only' => ['index']]);
        $this->middleware(['permission:edit-coupon'], ['only' => ['edit']]);
        $this->middleware(['permission:add-coupon'], ['only' => ['create']]);
    }


    public function index(Request $request)
    {
        $page_name = trans('market.coupons');


        if ($request->ajax()) {

            $data = MarketCoupons::get();

            return Datatables::of($data)
                ->editColumn('created_at', function ($data) {
                    return date('j M Y h:i a', strtotime($data->created_at));
                })
                ->editColumn('code', function ($data) {
                    return $data->code;
                })

                ->addColumn('statue', function ($data) {

                    if (Carbon::parse($data->expired_at) >= Carbon::now()) {
                        return '<span class="badge bg-primary">' . trans('market.active') . '</span>';
                    } else {
                        return '<span class="badge bg-danger">' . trans('market.inactive') . '</span>';
                    }
                })
                ->addIndexColumn()
                ->addColumn('action', function ($data){



                    $edit_btn = auth()->user()->can('edit-coupon') ? '<a href="'.route('admin.market.coupon.edit',["id"=>$data->id]).'" class="dropdown-item">
                    <i class="ph-note-pencil me-2"></i> ' . trans('market.edit') . ' </a>' : '';

                    $delete_btn =
                    auth()->user()->can('delete-coupon') ?
                    '<a id="alert_'.$data->id.'" href="#" class="dropdown-item delete-btn">
                    <i class="ph ph-trash"></i>
                    '.trans('market.delete').'
                    </a>' : '';

                    $actionBtn = '<div class="d-inline-flex">
                                        <div class="dropdown">
                                            <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ph-list"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-end" style="">
                                                ' . $edit_btn
                                                . $delete_btn
                                                . '
                                            </div>
                                        </div>
                                    </div>';

                    return $actionBtn;
                })
                ->rawColumns(['action', 'statue'])
                ->make(true);
        }

        return view('market.coupones.index', ['page_name' => $page_name]);
    }

    public function create()
    {
        $page_name = trans('market.add-coupon');
        return view('market.coupones.create', ['page_name' => $page_name]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'code' => 'required|unique:market_coupons',
            'percent' => 'required',
            'expired_at' => 'required',
        ]);

        $expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');

        $coupon = MarketCoupons::create([
            'code' => $request->code,
            'percent' => $request->percent,
            'expired_at' => $expired_at,
        ]);

        return redirect()->route('admin.market.coupon.all')->with('success', trans('market.create_message'));
    }

    public function edit($id)
    {
        $coupon = MarketCoupons::findOrFail($id);
        $page_name = trans('market.edit-coupon');
        return view('market.coupones.edit', ['page_name'=>$page_name,'coupon' => $coupon]);
    }

    public function update(Request $request,$id)
    {
        $coupon = MarketCoupons::findOrFail($id);

        $validate = $request->validate([
            'code' => 'required|unique:market_coupons,code,' . $id,
            'percent' => 'required',
            'expired_at' => 'required',
        ]);

        $expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');

        $coupon = $coupon->update([
            'code' => $request->code,
            'percent' => $request->percent,
            'expired_at' => $expired_at,
        ]);

        return redirect()->route('admin.market.coupon.all')->with('success', trans('market.edit_message'));
    }

    public function destroy($id)
    {
        $coupon = MarketCoupons::findOrFail($id);
        if ($coupon->delete()) {
            return response()->json(["message" => trans('market.delete_message'),"success"=>true]);
        }
    }
}

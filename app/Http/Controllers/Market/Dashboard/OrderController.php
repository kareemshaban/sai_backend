<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Api\HelperController;
use App\Http\Controllers\Controller;
use App\Models\Market\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\Market\Market;

class OrderController extends Controller
{

    protected HelperController $helper;

    function __construct(HelperController $helper)
    {
        $this->middleware(['permission:list-order'], ['only' => ['index']]);
        $this->middleware(['permission:show-order'], ['only' => ['viewOrder']]);
        $this->middleware(['permission:edit-order'], ['only' => ['edit','destroy','update']]);
        $this->helper = $helper;
    }

    public function index(Request $request,$statue)
    {

        // if(!auth()->user()->can('list-banner'))abort(403);
        $page_name = trans('market.' . $statue);

        if ($request->ajax()) {

            $data = Order::query();

            if ($statue == "all_orders") {
                $data = $data->where("status",'<>','canceled')->get();
            } else {
                $data = $data->where('status', $statue)->get();
            }

            return DataTables::of($data)

                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })

                ->editColumn('user_id', function ($data) {
                    return '
                            <a href="#" class="fw-bold">' . $data->user?->name . '</a>
                            <div class="fs-sm text-muted">' . trans('market.phone') . ' : ' . $data->user?->phone . '</div>';
                })

                ->editColumn('status', function ($data) {
                    //receipt_order
                    return '<span class="badge bg-primary">' . trans('market.' . $data->status) . '</span>';
                })

                ->editColumn('payment', function ($data) {
                    $class_name = $data->payment == 0 ? "bg-danger" : "bg-success";
                    $pay_statue = $data->payment == 0 ? trans('market.wait_pay') : trans('market.completed');
                    return
                        '<span class="badge ' . $class_name . '">' . $pay_statue . '</span>';
                })

                ->editColumn('total_cost', function ($data) {
                    return $data->total_cost . ' ' . trans('market.coin');
                })


                ->addIndexColumn()
                ->addColumn('action', function ($data) {

                    // auth()->user()->can('delete-category')

                    $menu_class = app()->getLocale() == "ar" ? 'dropdown-menu-left' : 'dropdown-menu-right';
                    $style_class = app()->getLocale() == "ar" ? 'right: 80%;' : '';
                    $edit_btn = auth()->user() ? '<a href="#" class="dropdown-item"><i class="icon-pencil7"></i>' . trans('market.edit-statue') . '</a>' : '';

                    $show_btn  = auth()->user()->can('show-order') ? ' <a href="' . route('admin.market.order.details', ["id" => $data->id]) . '" class="dropdown-item">
                        <i class="ph-file-arrow-down me-2"></i>
                        ' . trans('market.show') . '
                        </a>' : '';

                    $edit_btn = ( $data->status != "canceled" && auth()->user()->can('edit-order')  ) ? '<a href="' . route('admin.market.order.edit', ["id" => $data->id]) . '" class="dropdown-item">
                        <i class="ph-file-plus me-2"></i>
                        ' . trans('market.edit') . '
                        </a>' : "";

                    $delete_btn = auth()->user()->can('delete-order') ? '<a href="#" id="alert_' . $data->id . '" class="dropdown-item delete-btn">
                        <i class="ph-trash me-2"></i>
                        ' . trans('market.delete') . '
                        </a>' : '';

                    return '<div class="d-inline-flex">

                    <div class="d-inline-flex dropdown ms-2">
                        <a href="#" class="d-inline-flex align-items-center text-body dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="ph-list"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">
                            ' . $show_btn . '
                            <div class="dropdown-divider"></div>
                            ' . $edit_btn . '

                            ' . $delete_btn . '

                        </div>
                    </div>
                </div>';
                })
                ->rawColumns(['action', 'user_id', 'payment', 'status'])
                ->make(true);
        }

        return view('market.orders.index', [
            'page_name' => $page_name,
            'statue' => $statue,
        ]);
    }

    public function edit($id)
    {
        $order = Order::find($id);
        $page_name = trans('market.edit_order');
        return view('market.orders.edit', ["order" => $order,"page_name" => $page_name]);
    }

    public function destroy($id)
    {

        $order = Order::where("id", $id)
            ->first();

        if ($order->delete()) {
            return response()->json(['success' => true, 'message' => trans('market.delete_message')]);
        }
    }


    public function viewOrder($id)
    {
        $page_name = trans('market.order_details');
        $order = Order::findOrFail($id);
        return view('market.orders.show', ["page_name" => $page_name, 'order' => $order]);
    }

    public function update(Request $request,$id)
    {

        $validate = $request->validate([
            'payment_statue' => 'required',
            'order_statue' => 'required',
        ]);

        $order = Order::find($id);

        $order->update([
            'payment' => $request->payment_statue == "paid" ? 1 : 0,
            'status' => $request->order_statue,
        ]);

        //!!notify order owner with change statue

        $data = [
            "title_en" => __('api.order_title',[],'en'),
            "title_ar" => __('api.order_title',[],'ar'),
            "message_en" => __('api.order_message', [], 'en') . __('market.' . $order->status, [], 'en'),
            "message_ar" => __('api.order_message', [], 'ar') . __('market.' . $order->status, [], 'ar'),
            'image' => $order->user->profile_img,
            'type' => "order",
            'id' => $order->id,
        ];

        $this->helper->sendNotification($data,$order->user?->id);

        return redirect()->route('admin.market.order.index', ["type" => $order->status])->with('success', trans('market.edit_message'));
    }

    // public function convert_pdf($id)
    // {
    //     $order = Order::findOrFail($id);

    //     $reportHtml = view('market.orders.pdf-invoice', ["order"=>$order])->render();

    //     $arabic = new Arabic();
    //     $p = $arabic->arIdentify($reportHtml);

    //     for ($i = count($p)-1; $i >= 0; $i-=2) {
    //         $utf8ar = $arabic->utf8Glyphs(substr($reportHtml, $p[$i-1], $p[$i] - $p[$i-1]));
    //         $reportHtml = substr_replace($reportHtml, $utf8ar, $p[$i-1], $p[$i] - $p[$i-1]);
    //     }

    //     $invoice_pdf = 'invoices/' .'invoice_'.$order->id.'.pdf';

    //     $pdf = PDF::loadHTML($reportHtml)->setPaper('letter', 'landscape')->setOptions(['defaultFont' => 'dejavu sans','isHtml5ParserEnabled' => true,'isRemoteEnabled' => true])
    //     ->save($invoice_pdf );

    //     $order->update([
    //         "invoice_file" => url($invoice_pdf),
    //     ]);

    //     return $pdf->download('invoice_'.$order->id.'.pdf');
    // }

    public function filter_orders(Request $request)
    {
        $orders = Order::pluck('id');
        if ($request->statue)
            $orders = Order::where('statue', $request->statue)
                ->wherein('id', $orders)
                ->pluck('id');
        if ($request->payment_id)
            $orders = Order::where('payment_id', $request->payment_id)
                ->wherein('id', $orders)
                ->pluck('id');

        if ($request->payment_statue)
            $orders = Order::where('payment_statue', $request->payment_statue)
                ->wherein('id', $orders)
                ->pluck('id');
        if ($request->from && $request->to)
            $orders = Order::where('updated_at', '>=', $request->from)
                ->where('updated_at', '<=', $request->to)
                ->wherein('id', $orders)
                ->pluck('id');

        $orders = Order::whereIn('id', $orders)->get();

        //
        return view('market.statics')
            ->with([
                'orders' => $orders,
                'page_name' => __('market.statics'),
                'statue' => $request->statue,
                'payment_statue' => $request->payment_statue,
                'payment_id' => $request->payment_id,
                'to' => $request->to,
                'from' => $request->from,
            ]);
    }
}

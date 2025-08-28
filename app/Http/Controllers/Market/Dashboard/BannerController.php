<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Market\MarketBanner;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BannerController extends Controller
{

    function __construct()
    {
        $this->middleware(['permission:list-market-banner'], ['only' => ['index', 'show']]);
        $this->middleware(['permission:edit-market-banner'], ['only' => ['edit']]);
        $this->middleware(['permission:add-market-banner'], ['only' => ['create']]);
    }

    //
    public function index(Request $request)
    {

        $page_name = trans('dashboard.banners');

        if ($request->ajax()) {

            $data = MarketBanner::latest()->get();

            return DataTables::of($data)

                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('image', function ($data) {
                    return
                    '<div class="d-flex align-items-center">
                        <a href="#" class="mr-3">
                            <img src="'.$data->image.'" width="32" height="32" alt="">
                        </a>
                    </div>';
                })
                ->editColumn('expired_at',function($model){

                    if($model->expired_at != null){
                        if(Carbon::parse($model->expired_at) >= Carbon::now())
                        {
                            return '<span class="badge bg-info">'.trans('dashboard.active').'</span>';
                        }
                        else{
                            return '<span class="badge bg-dark">'.trans('dashboard.inactive').'</span>';

                        }
                       }
                       else{

                        return '<span class="badge bg-info">'.trans('dashboard.active').'</span>';

                       }
                   })

                ->addIndexColumn()

                ->addColumn('action', function($data){

                        // auth()->user()->can('delete-category')
                        $edit_btn = auth()->user()->can('edit-market-banner') ? '<a href="'.route('admin.market.banners.edit',$data->id).'" class="dropdown-item">
                        <i class="ph ph-pencil-line me-2"></i>
                        '.trans('dashboard.edit').'
                        </a>' : '';

                        $delete_btn = auth()->user()->can('delete-market-banner') ? '
                        <a id="alert_'.$data->id.'" href="#" class="dropdown-item delete-btn">
                        <i class="ph ph-trash"></i>
                        '.trans('dashboard.delete').'
                        </a>' : '';



                        $actionBtn = '<div class="d-inline-flex">
                            <div class="dropdown">
                                <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ph-list"></i>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" style="">'

                                .$edit_btn
                                .$delete_btn.

                                '</div>
                            </div>
                        </div>';

                    return $actionBtn;
                })

                ->rawColumns(['action','image','expired_at'])
                ->make(true);
        }

        return view('market.banners.index',['page_name'=>$page_name]);
    }

    public function create()
    {
        $page_name = trans('dashboard.add-banner');
        return view('market.banners.create',['page_name'=>$page_name]);
    }

    public function edit($id)
    {

        $page_name = trans('dashboard.edit-banner');
        $banner = MarketBanner::findOrFail($id);
        return view('market.banners.edit',['banner'=>$banner,'page_name'=>$page_name]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'sort_order' => 'required',
            'banner_img' => 'required|max:2048|mimes:png,jpeg,gif',
            'type' => 'required',
        ]);

        $type_val = null;


        $img_path = uploadImage('banners/', $request->file('banner_img'));

        if($request->type == 'link'){
            $type_val = $request->link;
        }

        if($request->type == 'product'){
            $type_val = $request->product_id;
        }
        if($request->type == 'category'){
            $type_val = $request->category_id;
        }
        if($request->type == 'market'){
            $type_val = $request->market_id;
        }

        $banner = MarketBanner::create([
            'sort_order' => $request->sort_order,
            'type' => $request->type,
            'type_val' => $type_val,
            'image' => $img_path,
            'expired_at' => $request->expired_at,
        ]);

        return redirect()->route('admin.market.banners')->with('success',trans('dashboard.create_message'));
    }

    public function update(Request $request,$id)
    {

        $banner = MarketBanner::findOrFail($id);
        $type_val = null;
        $img_path = null;

        $validate = $request->validate([
            'sort_order' => 'required',
            'image' => 'max:2048|mimes:png,jpeg,gif',
            'type' => 'required',
        ]);

        if ($request->hasFile('banner_img')) {
                $img_path = uploadImage('banners/', $request->file('banner_img'));
        }
        else{
            $img_path = $banner->getRawOriginal('image');
        }

        if($request->type == 'link'){
            $type_val = $request->link;
        }

        if($request->type == 'product'){
            $type_val = $request->product_id;
        }
        if($request->type == 'category'){
            $type_val = $request->category_id;
        }


        $banner->update([
            'sort_order' => $request->sort_order,
            'type' => $request->type,
            'type_val' => $type_val,
            'image' => $img_path,
            'expired_at' => $request->expired_at,
        ]);


        return redirect()->route('admin.market.banners')->with('success',trans('dashboard.edit_message'));
    }

    public function destroy(Request $request,$id)
    {

        if($request->ajax())
        {
            $banner = MarketBanner::findOrFail($id);

            deleteFile($banner->image);

            if($banner->delete())
            {
                return response()->json(["success"=>true,"message"=>trans('dashboard.delete_message')]);
            }
        }

        return response()->json(["message"=>"only ajax request"]);

    }

    public function userList(Request $request)
    {
            if ($request->ajax()) {
                $lang = app()->getLocale();
                $term = trim($request->term);

                $users = DB::table('users')->where('active','1')->where('type','company')->select('id','email as text');
                $users = $users ->where('email', 'LIKE',  '%' . $term. '%')
                ->paginate(10);

                $morePages=true;
                $pagination_obj= json_encode($users);
                if (empty($users->nextPageUrl())){
                    $morePages=false;
                }
                    $results = array(
                    "results" => $users->items(),
                    "pagination" => array(
                        "more" => $morePages
                    )
                );

                return  response()->json($results);
            }
    }


    public function chatRoomsList(Request $request)
    {
            if ($request->ajax()) {
                $lang = app()->getLocale();
                $term = trim($request->term);

                $users = DB::table('chatrooms')->select('id','reference_id as text');
                $users = $users ->where('reference_id', 'LIKE',  '%' . $term. '%')
                ->paginate(10);

                $morePages=true;
                $pagination_obj= json_encode($users);
                if (empty($users->nextPageUrl())){
                    $morePages=false;
                }
                    $results = array(
                    "results" => $users->items(),
                    "pagination" => array(
                        "more" => $morePages
                    )
                );

                return  response()->json($results);
            }
    }

}

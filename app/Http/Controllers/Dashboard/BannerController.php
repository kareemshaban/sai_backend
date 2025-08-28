<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\BannerCountry;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BannerController extends Controller
{
    //
    public function index(Request $request)
    {
        // if(!auth()->user()->can('list-banner'))abort(403);

        $page_name = trans('dashboard.banners');

        if ($request->ajax()) {

            $data = Banner::latest()->get();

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
                        if(Carbon::parse($model->expired_at) >= Carbon::now())
                        {
                            return '<span class="badge bg-info" style="background-color:#78C4F1!important" >'.trans('dashboard.active').'</span>';
                        }
                        else{
                            return '<span class="badge bg-danger" style="background-color:#cf4888!important" >'.trans('dashboard.inactive').'</span>';
    
                        }
                   })
            
                ->addIndexColumn()
                
                ->addColumn('action', function($data){

                        // auth()->user()->can('delete-category')
                        $edit_btn = auth()->user()->can('edit-country') ? '<a href="'.route('admin.banners.edit',$data->id).'" class="dropdown-item">
                        <i class="ph ph-pencil-line me-2"></i>
                        '.trans('dashboard.edit').'
                        </a>' : '';

                        $delete_btn = auth()->user()->can('delete-country') ? '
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

        return view('banners.index',['page_name'=>$page_name]);
    }

    public function create()
    {
        // if(!auth()->user()->can('add-banner'))abort(403);
        
        $page_name = trans('dashboard.add-banner');
        return view('banners.create',['page_name'=>$page_name]);
    }

    public function edit($id)
    {
        if(!auth()->user()->can('edit-banner'))abort(403);
          
        $page_name = trans('dashboard.edit-banner');
        $banner = Banner::findOrFail($id);
        return view('banners.edit',['banner'=>$banner,'page_name'=>$page_name]);
    }

    public function store(Request $request)
    {
        if(!auth()->user()->can('add-banner'))abort(403);
      
        
        $validate = $request->validate([
            'sort_order' => 'required',
            'banner_img' => 'required|max:2048|mimes:png,jpeg,gif',
            'type' => 'required',
        ]);

        $type_val = null;
        $image = $request->file('banner_img');
        $image_name = $image->hashName();

        $file_name = 'banners/'.date("Y").'/'.date("m").'/'.$image_name; 
        $s3 = Storage::disk('s3');
        $s3->put($file_name, file_get_contents($image));
        $img_path = $s3->url($file_name);


        if($request->type == 'link'){
            $type_val = $request->link;
        }

        if($request->type == 'room'){
            $type_val = $request->room_id;
        }

        $banner = Banner::create([
            'sort_order' => $request->sort_order,
            'type' => $request->type,
            'type_val' => $type_val,
            'image' => $img_path,
        ]);

        return redirect()->route('admin.banners')->with('success',trans('dashboard.create_message'));
    }

    public function update(Request $request,$id)
    {
        if(!auth()->user()->can('edit-banner'))abort(403);
        
        $banner = Banner::findOrFail($id);
        $type_val = null;
        $img_path = null;

        $validate = $request->validate([
            'sort_order' => 'required',
            'image' => 'max:2048|mimes:png,jpeg,gif',
            'type' => 'required',
        ]);

        if ($request->hasFile('banner_img')) {
                $image = $request->file('banner_img');
                $image_name = $image->hashName();
                $file_name = 'banners/'.date("Y").'/'.date("m").'/'.$image_name; 
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($image));
                $img_path = $s3->url($file_name);

        }
        else{
            $img_path = $banner->image;
        }

        if($request->type == 'link'){
            $type_val = $request->link;
        }

        if($request->type == 'room'){
            
            $type_val = $request->room_id;
        }

        $banner->update([
            'sort_order' => $request->sort_order,
            'type' => $request->type,
            'type_val' => $type_val,
            'image' => $img_path,
        ]);
        

        return redirect()->route('admin.banners')->with('success',trans('dashboard.edit_message'));
    }

    public function destroy(Request $request,$id)
    {
        if(!auth()->user()->can('delete-banner'))abort(403);
        
        if($request->ajax())
        {
            $banner = Banner::findOrFail($id);

            if($banner->delete())
            {
                return response()->json(["message"=>trans('dashboard.delete_message')]);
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

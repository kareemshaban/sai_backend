<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\GiftCategory;
use App\Models\Gift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;


class GiftController extends Controller
{
    //
    public function index(Request $request)
    {
        if(!auth()->user()->can('list-gift'))abort(403);

            if ($request->ajax()) {

                $data = GiftCategory::latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important" >'.$data->name.'</span>';
                    })

                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-gift') ? '<a href="'.route('admin.gift-categories.edit',["gift_category"=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = auth()->user()->can('delete-gift') ? '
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

                        return in_array($data->id,['4','5']) ? "-" : $actionBtn;
                    })
                    ->addColumn('active',function($data){
                        //icon-checkbox-checked
                        if($data->id != 0){
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.gift.category',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    ->rawColumns(['action','name','active'])
                    ->make(true);
            }

            return view('gift-categories.index',["page_name"=>trans('dashboard.gift-categories')]);
    }

    public function activate_cat($id)
    {
        if(!auth()->user()->can('edit-gift'))abort(403);

        $category = GiftCategory::findOrFail($id);

        $category->activateCategory();
        $category->save();

        return  redirect()->route('admin.gift-categories.index')->with('success',trans('dashboard.edit_message'));
    }


    public function create()
    {
        if(!auth()->user()->can('add-gift'))abort(403);
        $page_name = trans('dashboard.add-cat');
        return view('gift-categories.create',['page_name'=>$page_name]);
    }

    public function store(Request $request)
    {
        if(!auth()->user()->can('add-gift'))abort(403);

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:tags,name->en',
            'name_ar' => 'required|min:2|max:150|unique:tags,name->ar',
            'sort_order' => 'required',
        ]);



        $category = GiftCategory::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
        ]);

        return redirect()->route('admin.gift-categories.index')->with('success',trans('dashboard.create_message'));
    }

    public function edit($id)
    {
        if(!auth()->user()->can('edit-gift'))abort(403);
        
        $category = GiftCategory::findOrFail($id);

        $page_name = trans("dashboard.edit-category");

        return view('gift-categories.edit',['page_name'=>$page_name,'category'=>$category]);
    }

    public function update(Request $request,$id)
    {
        if(!auth()->user()->can('edit-gift'))abort(403);

        $category = GiftCategory::findOrFail($id);

        $validate = $request->validate([

            'name_en' => 'required|min:2|max:150|unique:tags,name->en,'.$id,
            'name_ar' => 'required|min:2|max:150|unique:tags,name->ar,'.$id,
            'sort_order' => 'required',

        ]);

        $category->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
        ]);

        return redirect()->route('admin.gift-categories.index')->with('success',trans('dashboard.edit_message'));
    }

    public function destroy($id){

        if(!auth()->user()->can('delete-gift'))abort(403);

        $category = GiftCategory::findOrFail($id);

        // if($category->subcategories->count()>0)
        // {
        //      return redirect()->route('admin.categories')->with('error',"can not delete this category");
        // }
        // else{

            if($category->delete())
            {
                return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);

            }
        // }
    }
    
    public function gifts(Request $request)
    {
        if(!auth()->user()->can('list-gift'))abort(403);

            if ($request->ajax())
            {

                                $columns = array(
                                                    0 =>'id',
                                                    1 => 'gift_img',
                                                    2 => 'gift_category_id',
                                                    3 =>  'sort_order',
                                                    4 => 'created_at',
                                                    5 => 'active',
                                                    6 => 'id',
                                                );

                                $totalData = Gift::count();

                                $totalFiltered = $totalData;

                                $limit = $request->input('length');
                                $start = $request->input('start');
                                $order = $columns[$request->input('order.0.column')];
                                $dir = $request->input('order.0.dir');

                                if(empty($request->input('search.value')))
                                {
                                    $posts = Gift::offset($start)
                                                 ->limit($limit)
                                                 ->orderBy($order,$dir)
                                                 ->get();
                                }
                                else {
                                    $search = $request->input('search.value');
                                    
                                     $res = Gift::with('gift_category')->where('id','LIKE',"%{$search}%")
                                                    ->Orwhere('gold_value','LIKE',"%{$search}%")
                                                    ->OrwhereHas('gift_category',function($q) use($search){
                                                        $q->where('name','LIKE',"%{$search}%");
                                                    });
                                     
                                    $posts =    $res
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

                                        $nestedData['id'] = $post->id;
                                        $nestedData['gift_img'] =  '<div class="d-flex align-items-center">
                                                        <a href="#" class="mr-3">
                                                            <img src="'.$post->gift_img.'" width="32" height="32" alt="">
                                                        </a>
                                                    </div>';
                                                    
                                        $nestedData['gold_value'] = $post->gold_value;
                                        
                                        $nestedData['gift_category_id'] = $post->gift_category->name;

                                        // $nestedData['body'] = substr(strip_tags($post->body),0,50)."...";
                                        $nestedData['created_at'] = date('j M Y h:i a',strtotime($post->created_at));


                                        $edit_btn = auth()->user()->can('edit-gift') ? '<a href="'.route('admin.edit.gift',["id"=>$post->id]).'" class="dropdown-item">
                                        <i class="ph ph-pencil-line me-2"></i>
                                        '.trans('dashboard.edit').'
                                        </a>' : '';

                                        $delete_btn = auth()->user()->can('delete-gift') ? '
                                        <a id="alert_'.$post->id.'" href="#" class="dropdown-item delete-btn">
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

                                        $check_icon = $post->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                                        $active_btn = auth()->user()->can('edit-gift') ? '<a href="'.route('admin.activate.gift.item',["id"=>$post->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';


                                        $nestedData['active'] = $active_btn;
                                        $nestedData['action'] =  $actionBtn;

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

            return view('gifts.index',["page_name"=>trans('dashboard.gifts')]);
    }

    public function activate_gift($id)
    {
        if(!auth()->user()->can('edit-gift'))abort(403);

        $gift = Gift::findOrFail($id);
        $gift ->activateGift();
        $gift->save();

        return  redirect()->route('admin.gifts')->with('success',trans('dashboard.edit_message'));
    }

    public function create_gift()
    {
        $page_name = trans('dashboard.add-gift');
        return view('gifts.create',["page_name"=>$page_name]);
    }

    public function store_gift(Request $request)
    {
     
        if(!auth()->user()->can('add-gift'))abort(403);

        $validate = $request->validate([
            'categories_list' => 'required',
            'gold_value' => 'required|min:0',
            'image' => 'required',
        ]);

        $web_img_path = null;
        $web_vid_path = null;
         $web_file_path = null;

        if ($request->hasFile('image')) {

            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'gifts/images/'.date("Y").'/'.date("m").'/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $web_img_path = $s3->url($file_name);
        }

         if ($request->hasFile('file')) {

            $web_img = $request->file('file');
            $web_img_name = $request->file->hashName();
            $file_name = 'gifts/files/'.date("Y").'/'.date("m").'/'.$web_img_name.'.json'; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $web_file_path = $s3->url($file_name);
        }
        
        $gift = Gift::create([
            'gift_category_id' => $request->categories_list,
            'gold_value' => $request->gold_value,
            'gift_img' => $web_img_path,
            'gift_file'=>$web_file_path,
        ]);


        if($request->video_file_name != null && $request->video_file_name != ''){
            
            $gift->update([
                "gift_video" => 'https://arablivebucket.s3.eu-north-1.amazonaws.com/gifts/videos/'.$request->video_file_name,
            ]);
        }

        return redirect()->route('admin.gifts')->with('success',trans('dashboard.create_message'));
    }

    public function categoriesGiftList(Request $request)
    {
        if ($request->ajax()) {
            $lang = app()->getLocale();
            $term = trim($request->term);

            if($lang == "en")
            {
                $categories = DB::table('gift_categories')->where('is_active',1)->select('id','name->en as text');
            }
            else{
                $categories = DB::table('gift_categories')->where('is_active',1)->select('id','name->ar as text');
            }

            $categories = $categories->where('name', 'LIKE',  '%' . $term. '%')
            ->orderBy('name', 'asc')->paginate(10);

            $morePages=true;
            $pagination_obj= json_encode($categories);
            if (empty($categories->nextPageUrl())){
                $morePages=false;
            }
                $results = array(
                "results" => $categories->items(),
                "pagination" => array(
                    "more" => $morePages
                )
            );

            return  response()->json($results);
        }
    }
    
    public function edit_gift($id)
    {
        if(!auth()->user()->can('edit-gift'))abort(403);
        $gift = Gift::find($id);
        $page_name = trans('dashboard.edit-gift');
        return view('gifts.edit',["page_name"=>$page_name,'gift'=>$gift]);
    }
    
    public function delete_gift($id)
    {
        if(!auth()->user()->can('delete-gift'))abort(403);

        $gift = Gift::findOrFail($id);

        if($gift->delete())
        {
            return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);
        }
    }
    
    public function update_gift(Request $request,$id)
    {
        if(!auth()->user()->can('edit-gift'))abort(403);

        $gift = Gift::findOrFail($id);

        $validate = $request->validate([
            'categories_list' => 'required',
            'gold_value' => 'required|min:0',
            'image' => 'mimes:png,jpg,jpeg,gif,svg|max:2000000',
        ]);

        // dd($request->file('video'));

        if ($request->hasFile('image')) {

            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'gifts/images/'.date("Y").'/'.date("m").'/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $web_img_path = $s3->url($file_name);

        }
        else{
            $web_img_path = $gift->gift_img;
        }
          if ($request->hasFile('file')) {

            $web_img = $request->file('file');
            $web_img_name = $request->file->hashName();
            $file_name = 'gifts/files/'.date("Y").'/'.date("m").'/'.$web_img_name.'.json'; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $web_file_path = $s3->url($file_name);
        }
        else{
            $web_file_path=$gift->gift_file;
        }
        
    

        $gift->update([
            'gift_category_id' => $request->categories_list,
            'gold_value' => $request->gold_value,
            'gift_img' => $web_img_path,
            'gift_file'=>$web_file_path
        ]);
        

        if($request->video_file_name != null && $request->video_file_name != ''){
            
            $gift->update([
                "gift_video" => 'https://arablivebucket.s3.eu-north-1.amazonaws.com/gifts/videos/'.$request->video_file_name,
            ]);
        }
        
        return redirect()->route('admin.gifts')->with('success',trans('dashboard.edit_message'));
    }

}

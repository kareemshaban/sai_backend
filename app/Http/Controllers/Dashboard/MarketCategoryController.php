<?php

namespace App\Http\Controllers\Dashboard;
use App\Models\MarketCategory;
use App\Models\MarketSubCategory;
use App\Models\SubCategoryModel;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MarketCategoryController extends Controller
{
    //
    public function index(Request $request,$type)
    {
        if(!auth()->user()->can('list-category'))abort(403);

            if ($request->ajax()) {

                $data = MarketCategory::where('type',$type)->latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important" >'.'#'.$data->name.'</span>';
                    })
                    
                    ->editColumn('type', function ($data) {
                        return '<span class="badge bg-primary" style="background-color:#cf4888!important">'.'#'.$data->type.'</span>';
                    })
                
                    ->addIndexColumn()
                    // ->addColumn('action', function($data){

                    //       // auth()->user()->can('delete-category')
                    //         $edit_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.tags.edit',["tag"=>$data->id]).'" class="dropdown-item">
                    //         <i class="ph ph-pencil-line me-2"></i>
                    //         '.trans('dashboard.edit').'
                    //         </a>' : '';

                    //         $delete_btn = auth()->user()->can('delete-tag') ? '
                    //         <a id="alert_'.$data->id.'" href="#" class="dropdown-item delete-btn">
                    //         <i class="ph ph-trash"></i>
                    //         '.trans('dashboard.delete').'
                    //         </a>' : '';



                    //         $actionBtn = '<div class="d-inline-flex">
                    //             <div class="dropdown">
                    //                 <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                    //                     <i class="ph-list"></i>
                    //                 </a>

                    //                 <div class="dropdown-menu dropdown-menu-end" style="">'

                    //                 .$edit_btn
                    //                 .$delete_btn.

                    //                 '</div>
                    //             </div>
                    //         </div>';

                    //     return $actionBtn;
                    // })
                    ->addColumn('active',function($data){
                        //icon-checkbox-checked
                        if($data->id != 0){
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.cat',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    ->addColumn('products' , function($data){
                        return '<a href="'.route('admin.products',["cat_id"=>$data->id]).'"><span class="badge bg-secondary rounded-pill">'.$data->products->count().'</span></a>';
                    })
                    
                    ->addColumn('subcategories' , function($data){
                       return '<a href="'.route('admin.subcategories',["id"=>$data->id]).'"><i class="ph-gear me-3"></i></a>';
                    })
                    
                    ->rawColumns(['subcategories','products','name','type','active'])
                    ->make(true);
            }

            return view('market-categories.index',["page_name"=>trans('dashboard.categories'),"type"=>$type]);
    }
    

    public function create($type)
    {
        $page_name = trans('dashboard.add-category');
        
        return view('market-categories.create',['page_name'=>$page_name,'type'=>$type]);
    }
    
    public function store(Request $request)
    {
        // dd($request->all());
        //if(!auth()->user()->can('add-gift'))abort(403);

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
            'sort_order' => 'required',
            'image' => 'required|mimes:png,jpg,jpeg|max:2000000',
        ]);

        $web_img_path = null;

        if ($request->hasFile('image')) {
            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'market/images/'.date("Y").'/'.date("m").'/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));

            $web_img_path = $file_name;

        }

        $category = MarketCategory::create([
            "name" => [
               "ar" => $request->name_ar,
               "en" => $request->name_en,
            ],
            'type' => $request->type,
            'sort_order' => $request->sort_order,
            'category_icon' => $web_img_path,
            'category_description' => [
                "ar" => $request->description_ar,
                "en" => $request->description_en,
             ],
        ]);

        return redirect()->route('admin.categories',["type"=>$request->type])->with('success',trans('dashboard.create_message'));
    }
    
    public function activate_cat($id)
    {
        //if(!auth()->user()->can('edit-tag'))abort(403);

        $category = MarketCategory::findOrFail($id);

        $category->activateCat();
        $category->save();

        return  redirect()->route('admin.categories',["type"=>$category->type])->with('success',trans('dashboard.edit_message'));

    }
    
    public function subcategories(Request $request,$cat_id)
    {
        //if(!auth()->user()->can('list-category'))abort(403);
            $category = MarketCategory::findOrFail($cat_id);
            
            if ($request->ajax()) {

                $data = MarketSubCategory::where('market_category_id',$cat_id)->latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple">'.'#'.$data->name.'</span>';
                    })
                
                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.subcategory.edit',["id"=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = auth()->user()->can('delete-tag') ? '
                            <a id="alert_'.$data->id.'" href="#" class="dropdown-item delete-btn">
                            <i class="ph ph-trash"></i>
                            '.trans('dashboard.delete').'
                            </a>' : '';



                            $actionBtn = $data->id != '11' ?  '<div class="d-inline-flex">
                                <div class="dropdown">
                                    <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ph-list"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" style="">'

                                    .$edit_btn
                                    .$delete_btn.

                                    '</div>
                                </div>
                            </div>' : '-';

                        return $actionBtn;
                    })
                    ->addColumn('active',function($data){
                        //icon-checkbox-checked
                        if($data->id != 0){
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.cat',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    
                    ->addColumn('patterns' , function($data){
                       return '<a href="'.route('admin.patterns',["id"=>$data->id]).'"><i class="ph-gear me-3"></i></a>';
                    })
                    
                    
                    ->rawColumns(['action','patterns','name','active'])
                    ->make(true);
            }

            return view('market-subcategories.index',["page_name"=>trans('dashboard.subcategories'),'category'=>$category]);
    }
    
    public function create_subcategory($cat_id)
    {
        $category = MarketCategory::findOrFail($cat_id); 
       
        $page_name = trans('dashboard.add-subcategory');
        
        return view('market-subcategories.create',['page_name'=>$page_name,'category'=>$category]);
        
    }
    
    public function store_subcategory(Request $request,$cat_id)
    {
       $category = MarketCategory::findOrFail($cat_id); 
     
        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
            'sort_order' => 'required',
        ]);

        $subcategory = MarketSubCategory::create([
            "name" => [
               "ar" => $request->name_ar,
               "en" => $request->name_en,
            ],
            "market_category_id" => $category->id,
            'sort_order' => $request->sort_order,
        ]);

        return redirect()->route('admin.subcategories',["id"=>$category->id])->with('success',trans('dashboard.create_message'));
    }
    
    public function edit_subcategory($id)
    {
        $subcategory = MarketSubCategory::findOrFail($id);
        
        $page_name = trans('dashboard.edit-subcategory');
        
        return view('market-subcategories.edit',['page_name'=>$page_name,'subcategory'=>$subcategory]);
    }

    public function update_subcategory(Request $request,$id)
    {
        //if(!auth()->user()->can('edit-tag'))abort(403);

          $subcategory = MarketSubCategory::findOrFail($id);

           $validate = $request->validate([
                'name_en' => 'required|min:2|max:150',
                'name_ar' => 'required|min:2|max:150',
                'sort_order' => 'required',
            ]);

            $subcategory->update([
                "name" => [
                   "ar" => $request->name_ar,
                   "en" => $request->name_en,
                ],
                'sort_order' => $request->sort_order,
            ]);

        return redirect()->route('admin.subcategories',["id"=>$subcategory->market_category_id])->with('success',trans('dashboard.edit_message'));
    }
    
    public function subcategory_patters(Request $request,$sub_id)
    {
            $subcategory = MarketSubCategory::findOrFail($sub_id);
            
            if ($request->ajax()) {

                $data = SubCategoryModel::where('market_subcategory_id',$sub_id)->latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple">'.'#'.$data->name.'</span>';
                    })
                
                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.edit.pattern',['id'=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = auth()->user()->can('delete-tag') ? '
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
                    ->addColumn('active',function($data){
                        //icon-checkbox-checked
                        if($data->id != 0){
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.cat',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    
                    ->rawColumns(['action','name','active'])
                    ->make(true);
            }

            return view('market-subcategories.models.index',["page_name"=>trans('dashboard.patterns'),'subcategory'=>$subcategory]);
    }
    
    public function create_pattern($sub_id)
    {
        $subcategory = MarketSubCategory::findOrFail($sub_id); 
       
        $page_name = trans('dashboard.add-pattern');
        
        return view('market-subcategories.models.create',['page_name'=>$page_name,'subcategory'=>$subcategory]);
    }
    
    public function store_pattern(Request $request,$sub_id)
    {
       $subcategory = MarketSubCategory::findOrFail($sub_id); 
     
        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
        ]);

        $pattern = SubCategoryModel::create([
            "name" => [
               "ar" => $request->name_ar,
               "en" => $request->name_en,
            ],
            "market_subcategory_id" => $subcategory->id,
        ]);

        return redirect()->route('admin.patterns',["id"=>$subcategory->id])->with('success',trans('dashboard.create_message'));
    }
    
    public function edit_pattern($id)
    {
        $pattern = SubCategoryModel::findOrFail($id);
        
        $page_name = trans('dashboard.edit-pattern');
        
        return view('market-subcategories.models.edit',['page_name'=>$page_name,'pattern'=>$pattern]); 
    }
    
    public function update_pattern(Request $request,$id)
    {
      $pattern = SubCategoryModel::findOrFail($id);

       $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
        ]);

        $pattern->update([
            "name" => [
               "ar" => $request->name_ar,
               "en" => $request->name_en,
            ],
        ]);

        return redirect()->route('admin.patterns',["id"=>$pattern->market_subcategory_id])->with('success',trans('dashboard.edit_message'));
    }
    
    public function categoriesMarketList(Request $request)
    {
        if ($request->ajax()) {
            
            $lang = app()->getLocale();
            $term = trim($request->term);

            if($lang == "en")
            {
                $categories = DB::table('market_categories')->where('is_active',1)->select('id','name->en as text');
            }
            else{
                $categories = DB::table('market_categories')->where('is_active',1)->select('id','name->ar as text');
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
    
    public function subcategoriesMarketList(Request $request,$cat_id)
    {
        if ($request->ajax()) {
            
            $lang = app()->getLocale();
            $term = trim($request->term);

            if($lang == "en")
            {
                $categories = DB::table('market_sub_categories')->where('market_category_id',$cat_id)->where('is_active',1)->select('id','name->en as text');
            }
            else{
                $categories = DB::table('market_sub_categories')->where('market_category_id',$cat_id)->where('is_active',1)->select('id','name->ar as text');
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
    
     public function patternsMarketList(Request $request,$subcat_id)
    {
        if ($request->ajax()) {
            
            $lang = app()->getLocale();
            $html = '';

            if($lang == "en")
            {
                $categories = DB::table('sub_category_models')->where('market_subcategory_id',$subcat_id)->where('is_active',1)->select('id','name->en as text');
            }
            else{
                
                $categories = DB::table('sub_category_models')->where('market_subcategory_id',$subcat_id)->where('is_active',1)->select('id','name->ar as text');
            }

            $categories = $categories->orderBy('name', 'asc')->get();

            foreach($categories as $category)
            {
                $html .= '<option value="'.$category->id.'">'.$category->text.'</option>';
            }

            return  response()->json($html);
        }
    }


}

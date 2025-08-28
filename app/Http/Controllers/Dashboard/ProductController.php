<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\ChatRoom;
use Illuminate\Http\Request;
use App\Models\MarketCategory;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function index(Request $request,$cat)
    {
        if(!auth()->user()->can('list-product'))abort(403);

            $data = null;

            if($cat == 0)
            {
                $data = Product::latest()->get();
                $category_id = 0;
            }
            else{
                $category = MarketCategory::where('id',$cat)->first();
                $category_id = $category->id;
                $data = Product::where('market_category_id',$cat);

                if($category_id == '6')
                {
                    $data = $data->whereDoesntHave('user_products');
                }

                $data = $data->get();
            }

            if ($request->ajax()) {

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('market_category_id', function ($data) {
                        return '<span class="badge bg-purple">'.$data->market_category->name.'</span>';
                    })
                    ->addColumn('product',function($data){
                        if($data->market_category_id == '6' || $data->market_category_id == '5')
                        {
                            return $data->product_id;
                        }
                        else if($data->market_category_id == '3')
                        {
                            return '<div class="d-flex align-items-center">
                                            <a href="#" class="mr-3">
                                                <img src="'.$data->image.'" width="32" height="32" alt="">
                                            </a>
                                        </div>';
                        }
                    })
                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = (auth()->user()->can('edit-product') && (!in_array($data->id,[24,25,26,27,29]))) ? '<a href="'.route('admin.edit.product',["id"=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = (auth()->user()->can('delete-product')) && (!in_array($data->id,[24,25,26,27,29])) ? '
                            <a id="alert_'.$data->id.'" href="#" class="dropdown-item delete-btn">
                            <i class="ph ph-trash"></i>
                            '.trans('dashboard.delete').'
                            </a>' : '';

                            // $view_btn = auth()->user()->can('delete-product') ? '
                            // <a  href="'.route('admin.product.view',["id"=>$data->id]).'" class="dropdown-item">
                            // <i class="ph ph-eye"></i>
                            // '.trans('dashboard.view').'
                            // </a>' : '';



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
                            $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.product',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    ->rawColumns(['action','product','market_category_id','type','active'])
                    ->make(true);
            }

            return view('products.index',["page_name"=>trans('dashboard.products'),'cat_id'=>$category_id]);
    }

    public function create($cat_id)
    {
        if(!auth()->user()->can('add-product'))abort(403);
        $page_name = trans('dashboard.create-product');
        return view('products.create',["page_name"=>$page_name,"cat_id"=>$cat_id]);
    }
    
    public function store(Request $request,$cat_id)
    {
        // dd($request->all());
        if(!auth()->user()->can('add-product'))abort(403);
        $rules_arr = [
            'gold_price' => 'required',
            'categories_list' => 'required'
        ];


        if($request->categories_list == '6')
        {
              //user id
            $rules_arr['ID'] = [
                'required',
                'unique:users,reference_id',
                'unique:products,product_id,NULL,id,market_category_id,'.$request->categories_list,
            ];
        }

        if($request->categories_list == '5')
        {
              ///room id
                $rules_arr['ID'] = [
                    'required',
                    'unique:chatrooms,reference_id',
                    'unique:products,product_id,NULL,id,market_category_id,'.$request->categories_list,
                ];
        }

        $validate = $request->validate($rules_arr);

        $web_img_path = null;
        $product = Product::create([
            "gold_price"  => $request->gold_price,
            "market_category_id" => $request->categories_list,
        ]);

        if($request->background_duration != null)
        {
            $product->update([
               "duration" => $request->background_duration,
            ]);
        }

        if($request->has('image')){

            if ($request->hasFile('image')) {

                $web_img = $request->file('image');
                $web_img_name = $request->image->hashName();
                $file_name = 'products/images/'.date("Y").'/'.date("m").'/'.$web_img_name;
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($web_img));
                $web_img_path = $file_name;
            }

            $product->update([
               "image" => $web_img_path ,
            ]);
        }

        if($request->has('name_en') && $request->has('name_ar'))
        {
             $product->update([
               "name" => [
                     "ar" => $request->name_ar,
                     "en" => $request->name_en,
                   ],
            ]);
        }


        if($request->has('patterns_list'))
        {
            $product->update([
               "market_sub_category_model_id" => $request->patterns_list,
            ]);
        }

        if($request->has('ID'))
        {
            $product->update([
               "product_id" => $request->ID,
            ]);
        }

        if($request->has('subcategories_list'))
        {
             $product->update([
               "market_sub_category_id" => $request->subcategories_list,
            ]);
        }



        if($request->lock_duration != null){
             $product->update([
               "duration" => $request->lock_duration,
            ]);
        }

         return redirect()->route('admin.products',["cat_id"=>$cat_id])->with('success',trans('dashboard.create_message'));

    }


    public function edit($id)
    {
        if(!auth()->user()->can('edit-product'))abort(403);
        $page_name = trans('dashboard.edit-product');
        $product = Product::findOrFail($id);
        return view('products.edit',[ "product" => $product ,"page_name"=>$page_name ]);
    }

    public function update(Request $request,$id)
    {
        if(!auth()->user()->can('edit-product'))abort(403);
        $rules_arr = [
            'gold_price' => 'required',
        ];

        $product = Product::find($id);
    

        if($product->market_category_id == '6')
        {
            //user id
            $rules_arr['ID'] = [
                'required',
            ];

        //    $ids =  User::pluck('reference_id')->toArray();

        //    if($product->product_id != $request->ID)
        //    {
        //        if(in_array($request->ID,$ids))
        //        {
        //         return redirect()->back()->with('success','This id has already been taken..');

        //        }
        //    }
        }

        if($product->market_category_id == '5')
        {
              ///room id
                $rules_arr['ID'] = [
                    'required',
                ];

            //   $ids =   ChatRoom::pluck('reference_id')->toArray();

            // if($product->product_id != $request->ID)
            // {
            //     if(in_array($request->ID,$ids))
            //     {
            //         return redirect()->back()->with('success','This id has already been taken..');

            //     }
            // }
        }

        $validate = $request->validate($rules_arr);

       

        $product->update([
            "gold_price"  => $request->gold_price,
        ]);

        if($request->background_duration != null)
        {
            $product->update([
                "duration" => $request->background_duration,
            ]);
        }

        if($request->has('image')){

            if ($request->hasFile('image')) {

                $web_img = $request->file('image');
                $web_img_name = $request->image->hashName();
                $file_name = 'products/images/'.date("Y").'/'.date("m").'/'.$web_img_name;
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($web_img));
                $web_img_path = $file_name;
            }
            else{
                $web_img_path = $product->image;
            }

            $product->update([
                "image" => $web_img_path ,
            ]);
        }

        if($request->has('name_en') && $request->has('name_ar'))
        {
            $product->update([
                "name" => [
                        "ar" => $request->name_ar,
                        "en" => $request->name_en,
                    ],
            ]);
        }


        if($request->has('patterns_list'))
        {
            $product->update([
                "market_sub_category_model_id" => $request->patterns_list,
            ]);
        }

        if($request->has('ID'))
        {
            $product->update([
                "product_id" => $request->ID,
            ]);
        }

        if($request->has('subcategories_list'))
        {
            $product->update([
                "market_sub_category_id" => $request->subcategories_list,
            ]);
        }



        if($request->lock_duration != null){
            $product->update([
                "duration" => $request->lock_duration,
            ]);
        }

        return redirect()->route('admin.products',["cat_id"=>$product->market_category_id])->with('success',trans('dashboard.create_message'));

    }
    
    public function view($product_id)
    {
        $product =  Product::find($product_id);
        $page_name = trans('dashboard.product_info');
        return view('products.view',["page_name"=>$page_name,"product"=>$product]);
    }


    public function activate_product($id)
    {
        if(!auth()->user()->can('edit-product'))abort(403);

        $product = Product::findOrFail($id);
        $product->activateProduct();
        $product->save();

        return  redirect()->route('admin.products',["cat_id"=>$product->market_category_id])->with('success',trans('dashboard.edit_message'));
    }


    public function destroy($id){

        if(!auth()->user()->can('delete-product'))abort(403);

        $product = Product::findOrFail($id);

        // if($category->subcategories->count()>0)
        // {
        //      return redirect()->route('admin.categories')->with('error',"can not delete this category");
        // }
        // else{

            if($product->delete())
            {
                return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);

            }
        // }
    }

}

<?php

namespace App\Http\Controllers\Market\Dashboard;
use App\Http\Controllers\Controller;
use App\Models\Market\MarketProduct;
use App\Models\Market\ProductCategory;
use App\Models\Market\ProductOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;


class ProductCategoryController extends Controller
{
    //
    function __construct()
    {
        $this->middleware(['permission:list-market-category'], ['only' => ['index']]);
        $this->middleware(['permission:edit-market-category'], ['only' => ['edit','activate_cat']]);
        $this->middleware(['permission:add-market-category'], ['only' => ['create']]);
        $this->middleware(['permission:list-market-product'], ['only' => ['allProducts','view']]);
    }

    public function index(Request $request)
    {

        if ($request->ajax()) {

            $data = ProductCategory::latest()->get();

            return DataTables::of($data)

                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('name', function ($data) {
                    return '<span class="badge bg-purple" style="background-color:#557DB6!important" >' . $data->name . '</span>';
                })
                ->editColumn('image', function ($data) {
                    return
                        '<div class="d-flex align-items-center">
                            <a href="#" class="mr-3">
                                <img src="' . $data->image . '" width="32" height="32" alt="">
                            </a>
                        </div>';
                })
                ->addIndexColumn()
                ->addColumn('action', function ($data) {

                    // auth()->user()->can('delete-category')
                    $edit_btn = auth()->user()->can('edit-market-category') ? '<a href="' . route('admin.market.category.edit', ["id" => $data->id]) . '" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            ' . trans('market.edit') . '
                            </a>' : '';

                    $delete_btn =  auth()->user()->can('delete-market-category') ? '
                            <a id="alert_' . $data->id . '" href="#" class="dropdown-item delete-btn">
                            <i class="ph ph-trash"></i>
                            ' . trans('market.delete') . '
                            </a>' : '';



                    $actionBtn = '<div class="d-inline-flex">
                                <div class="dropdown">
                                    <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ph-list"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" style="">'

                        . $edit_btn
                        . $delete_btn .

                        '</div>
                                </div>
                            </div>';

                    return $actionBtn;
                })
                ->addColumn('active', function ($data) {
                    if ($data->id != 0 && auth()->user()->can('edit-market-category') ) {
                        $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                        $active_btn = '<a id="activate_' . $data->id . '" href="#" class="activate-btn list-icons-item text-primary"><i class="' . $check_icon . '"></i></a>';
                        return $active_btn;
                    } else {
                        return "-";
                    }
                })
                ->rawColumns(['action', 'image', 'name', 'active'])
                ->make(true);
        }

        return view('market.product-categories.index', ["page_name" => trans('market.product_category')]);
    }

    public function activate_cat($id)
    {

        $category = ProductCategory::findOrFail($id);

        $category->activateCategory();
        $category->save();

        return response()->json(["success" => true, "active" => $category->is_active, "message" => trans('market.edit_message')]);
    }


    public function create()
    {

        $page_name = trans('market.add-product-category');
        return view('market.product-categories.create', ['page_name' => $page_name]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:categories,name->en',
            'name_ar' => 'required|min:2|max:150|unique:categories,name->ar',
            'sort_order' => 'required',
            'category_image' => 'required|max:2048|mimes:png,jpeg,gif',
        ]);

        $img_path = uploadImage('categories/products/', $request->file('category_image'));


        $category = ProductCategory::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
            'image' => $img_path,
        ]);

        return redirect()->route('admin.market.category.all')->with('success', trans('market.create_message'));
    }

    public function edit($id)
    {
        $category = ProductCategory::findOrFail($id);

        $page_name = trans("market.edit-product-category");

        return view('market.product-categories.edit', ['page_name' => $page_name, 'category' => $category]);
    }

    public function update(Request $request, $id)
    {
        $category = ProductCategory::findOrFail($id);

        $validate = $request->validate([

            'name_en' => 'required|min:2|max:150|unique:categories,name->en,' . $id,
            'name_ar' => 'required|min:2|max:150|unique:categories,name->ar,' . $id,
            'sort_order' => 'required',
            'category_image' => 'max:2048|mimes:png,jpeg,gif',
        ]);

        $img_path = "";
        $category->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
        ]);

        if ($request->hasFile('category_image')) {

            $img_path = uploadImage('categories/products/', $request->file('category_image'));

            $category->update([
                "image" => $img_path,
            ]);
        }

        return redirect()->route('admin.market.category.all')->with('success', trans('market.edit_message'));
    }

    public function destroy($id)
    {
        $category = ProductCategory::findOrFail($id);
        deleteFile($category->image);

        if ($category->delete()) {
            return response()->json(['success' => true, 'message' => trans('market.delete_message')]);
        }
    }


    public function destroyProduct($id)
    {
        $product = MarketProduct::findOrFail($id);

        if ($product->delete()) {
            return response()->json(['success' => true, 'message' => trans('market.delete_message')]);
        }
    }


    public function categoriesList(Request $request)
    {
        if ($request->ajax()) {

            $lang = app()->getLocale();
            $term = trim($request->term);

            if ($lang == "en") {
                $categories = DB::table('categories')->where('is_active',1)->select('id', 'name->en as text');
            } else {
                $categories = DB::table('categories')->where('is_active',1)->select('id', 'name->ar as text');
            }

            $categories = $categories->where('name', 'LIKE',  '%' . $term . '%')
                ->where('deleted_at', '=', null)
                ->orderBy('name', 'asc')->paginate(10);

            $morePages = true;
            $pagination_obj = json_encode($categories);
            if (empty($categories->nextPageUrl())) {
                $morePages = false;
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

    public function allProducts(Request $request)
    {

        if ($request->ajax()) {

            $columns = array(
                0 => 'id',
                2 => 'name',
                3 => 'market_name',
                4 => 'image',
                5 => 'sku',
                6 => 'price',
                7 => 'buy_price',
                8 => 'inventory',
                9 =>  'created_at',
                10 => 'actions',
            );

            $totalData = MarketProduct::count();

            $totalFiltered = $totalData;

            $limit = $request->input('length');
            $start = $request->input('start');
            $order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir');

            if (empty($request->input('search.value'))) {
                $posts = MarketProduct::offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            } else {
                $search = $request->input('search.value');

                $res = MarketProduct::where('id', 'LIKE', "%{$search}%")
                    ->OrWhere('name', 'LIKE', "%{$search}%")
                    ->OrWhere('code', 'LIKE', "%{$search}%")
                    ->OrWherehas('market', function ($query) use ($search) {
                        $query->where('name', 'LIKE', "%{$search}%");
                    });


                $posts =    $res
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();

                $totalFiltered = $res->count();
            }

            $data = array();
            if (!empty($posts)) {
                foreach ($posts as $post) {
                    $show =  "";
                    $edit =  "";

                    $nestedData['id'] = $post->id;
                    $nestedData['name'] = mb_strimwidth($post->name, 0, 50, "...");
                    $nestedData['market_name'] = mb_strimwidth($post->market->name, 0, 50, "...");
                    $nestedData['image'] =
                        '<div class="d-flex align-items-center">
                                                                <a href="#" class="mr-3">
                                                                    <img src="' . getImagePath($post->images[0]->image_path) . '" class="rounded-circle width="32" height="32" alt="">
                                                                </a>


                                                            </div>';

                    $nestedData['sku'] = $post->code != null ? $post->code : '-';
                    $nestedData['state'] = $post->state;
                    $nestedData['buy_price'] = $post->buy_price == null ? trans('market.on select option') : $post->buy_price.' '.trans('market.qar');
                    $nestedData['offer_price'] = $post->sale_price.' '.trans('market.qar');
                    $nestedData['quantity'] = $post->quantity == -1 ? trans('market.unlimited') : $post->quantity;

                    $nestedData['created_at'] = date('j M Y h:i a', strtotime($post->created_at));

                    $view_btn = auth()->user()->can('list-product') ? '<a href="'.route('master.product.show',["id"=>$post->id]).'" class="dropdown-item">
                                        <i class="ph-eye me-2"></i> ' . trans('market.show') . ' </a>' : '';

                    $delete_btn =  auth()->user() ?  '
                        <a id="alert_'.$post->id.'" href="#" class="dropdown-item delete-btn">
                        <i class="ph ph-trash me-2"></i>
                        '.trans('market.delete').'
                        </a>' : '';

                    $actionBtn = '<div class="d-inline-flex">
                                        <div class="dropdown">
                                            <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ph-list"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-end" style="">'
                        . $view_btn
                        . $delete_btn.

                        '</div>
                                        </div>
                                    </div>';

                    $nestedData['actions'] =  $actionBtn;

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

        return view('master.products.index', ["page_name" => trans('market.products')]);
    }

    public function view($id){

        $product = MarketProduct::findOrFail($id);
        $quantities = ProductOption::where("product_id","=",$product->id)->get();
        $page_name = trans('market.product_details');
        return view('master.products.view',["page_name"=>$page_name,'product'=>$product,"quantities"=>$quantities]);
    }

    public function productsList(Request $request)
    {
        if ($request->ajax()) {

            $lang = app()->getLocale();
            $term = trim($request->term);

            if ($lang == "en") {
                $products = DB::table('market_products')->where('state','online')->select('id', 'name->en as text');
            } else {
                $products = DB::table('market_products')->where('state','online')->select('id', 'name->ar as text');
            }

            $products = $products->where('name', 'LIKE',  '%' . $term . '%')
                ->where('deleted_at','=',null)
                ->orderBy('name', 'asc')->paginate(10);

            $morePages = true;
            $pagination_obj = json_encode($products);
            if (empty($products->nextPageUrl())) {
                $morePages = false;
            }
            $results = array(
                "results" => $products->items(),
                "pagination" => array(
                    "more" => $morePages
                )
            );

            return  response()->json($results);
        }
    }

}

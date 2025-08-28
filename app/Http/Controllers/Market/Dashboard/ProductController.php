<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Market\Market;
use App\Models\Market\Order;
use App\Models\Market\OrderProduct;
use App\Models\Market\MarketProduct;
use App\Models\Market\ProductImage;
use App\Models\Market\Option;
use App\Models\Market\OptionValue;
use App\Models\Market\MarketOption;
use App\Models\Market\MarketOptionValue;
use App\Models\Market\ProductOption  as product_quantitie;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\Market\values_collecation as ResourcesValues_collecation;
use App\Models\Market\ProductOption;


class ProductController extends Controller
{

    function __construct()
    {
        $this->middleware(['permission:list-market-product'], ['only' => ['allProducts']]);
        $this->middleware(['permission:add-market-product'], ['only' => ['create']]);
        $this->middleware(['permission:edit-market-product'], ['only' => ['edit','update_product']]);
        $this->middleware(['permission:edit-market-product'], ['only' => ['productDetails','edit_price_option']]);
    }

    public function allProducts(Request $request)
    {
        $market = Market::where('slug',"sai-market")->first();

        if ($request->ajax()) {

            $columns = array(
                0 => 'id',
                1 => 'name',
                2 => 'image',
                3 => 'sku',
                4 => 'price',
                5 => 'buy_price',
                6 => 'inventory',
                7 =>  'created_at',
                8 => 'customize',
                9 => 'action',
            );

            $totalData = MarketProduct::where('market_id', $market->id)->count();

            $totalFiltered = $totalData;

            $limit = $request->input('length');
            $start = $request->input('start');
            $order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir');

            if (empty($request->input('search.value'))) {
                $posts = MarketProduct::where('market_id', $market->id)->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            } else {
                $search = $request->input('search.value');

                $res = MarketProduct::where('market_id', $market->id)->where('id', 'LIKE', "%{$search}%")
                    ->OrWhere('name', 'LIKE', "%{$search}%");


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

                    $nestedData['image'] =
                        '<div class="d-flex align-items-center">
                                                    <a href="#" class="mr-3">
                                                        <img src="' . $post->images[0]->image_path . '" class="rounded-circle" width="50" height="50" alt="">
                                                    </a>


                                                </div>';

                    $nestedData['sku'] = $post->code ?? '-';
                    $nestedData['state'] = $post->state;
                    $nestedData['buy_price'] = $post->buy_price ?? '-';
                    $nestedData['offer_price'] = ($post->sale_price != null || $post->sale_price != 0) ? $post->sale_price  :  '-';
                    $nestedData['quantity'] = $post->quantity != -1 ? $post->quantity : trans('market.unlimited_or_has_options');

                    $nestedData['created_at'] = date('j M Y h:i a', strtotime($post->created_at));


                    $edit_btn =
                        (auth()->user()->can('edit-market-product')) ? '<a href="' . route('admin.market.product.edit', ["id" => $post->id]) . '" class="dropdown-item">
                    <i class="ph-note-pencil me-2"></i> ' . trans('market.edit_product') . ' </a>' : '-';

                    $view_btn = (auth()->user()->can('edit-market-product') ) ? '<a href="' . route('admin.market.product.details', ["id" => $post->id]) . '" class="dropdown-item">
                    <i class="ph-eye me-2"></i> ' . trans('market.show') . ' </a>' : '';


                    $edit_option_btn = (auth()->user()->can('edit-market-product') ) ? '<a href="' . route('admin.market.option.edit.prices', ["id" => $post->id]) . '" class="dropdown-item">
                    <i class="ph-note-pencil me-2"></i> ' . trans('market.edit_price_options') . ' </a>' : '-';



                    $delete_btn =  (auth()->user()->can('delete-market-product')) ?  '
                    <a id="alert_' . $post->id . '" href="#" class="dropdown-item delete-btn">
                    <i class="ph ph-trash me-2"></i>
                    ' . trans('market.delete') . '
                    </a>' : '';

                    $actionBtn = '<div class="d-inline-flex">
                                        <div class="dropdown">
                                            <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ph-list"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-end" style="">
                                                ' . $edit_btn
                        . $view_btn
                        . $edit_option_btn
                        . $delete_btn
                        . '
                                            </div>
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

        return view('market.products.all-product', ["page_name" => trans('market.products'), "market" => $market, "slug" => $market->slug]);
    }

    public function productDetails($id)
    {

        $product = MarketProduct::findOrFail($id);
        $quantities = ProductOption::where("product_id", "=", $product->id)->get();
        $page_name = trans('market.product_details');
        return view('market.products.show', [
            "product" => $product,
            "page_name" => $page_name,
            "quantities" => $quantities,
        ]);
    }

    public function index($slug)
    {
        $products = MarketProduct::orderBy('id', 'DESC')->get();
        return view('market.products.index')
            ->with(['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name = trans('market.create-product');
        $markets = Market::get();
        $market = Market::where('slug',"sai-market")->first();
        // $sections=market_section::get();
        $market_options = MarketOption::get();
        return view('market.products.create')
            ->with([
                'markets' => $markets,
                'market' => $market,
                'sections' => [],
                'market_options' => $market_options,
                "page_name" => $page_name,
            ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $market = Market::where('slug',"sai-market")->first();

        $this->validate($request, [
            'name_ar' => 'required',
            'name_en' => 'required',
            'category_id' => 'required',
            'images.0' => 'required|max:1024',
            'images.*' => 'max:1024',
        ]);
        //valdate request

        //add new product
        $product = new MarketProduct();

        $product->name = [
            'ar' => $request->name_ar,
            'en' => $request->name_en,
        ];
        $product->description = [
            'ar' => $request->description_ar,
            'en' => $request->description_en,
        ];
        $product->category_id = $request->category_id;
        $product->market_id = $market->id;
        $product->code = $request->sku;
        $product->is_feautred = $request->is_feautred;
        $product->buy_price = $request->price;

        if ($request->sale_price) {

            if ($request->sale_price > $request->price) {
                $product->sale_price = 0;
            } else {
                $product->sale_price = $request->sale_price;
            }
        }

        if ($request->cost)
            $product->cost = $request->cost;
        if ($request->qnt)
            $product->quantity = $request->qnt;
        else
            $product->quantity = -1;
        // $product->min_order_qnt=$request->min_order;
        // $product->max_order_qnt=$request->max_order;
        $product->state = $request->state;

        $product->save();

        if ($request->images) {
            $images = $this->handlefileUpload($request, $product->market_id);
            ksort($images);
            foreach ($images as $image) {
                $image_product = new ProductImage();
                $image_product->image_path = $image;
                $image_product->product_id = $product->id;
                $image_product->save();
            }
        }
        //end add image to product
        if ($request->options)

            foreach ($request->options as $options) {
                $market_option = MarketOption::find($options['id']);
                if ($market_option) {
                    $option = option::where('option_market_id', $market_option->id)
                        ->where('product_id', $product->id)
                        ->first();
                    if (!$option) {
                        $option = new option();
                        $option->product_id = $product->id;
                        $option->name = [
                            'en' => $market_option->gettranslation('name', 'en'),
                            'ar' => $market_option->gettranslation('name', 'ar'),
                        ];
                        $option->option_market_id = $market_option->id;
                        $option->type = 'select';
                        // add value to option
                        $option->save();
                        //var_dump($options['values']);
                        foreach ($options['values'] as $value) {
                            $market_value = MarketOptionValue::find($value);
                            if ($market_value) {
                                $val = OptionValue::where('market_option_value_id', $market_value->id)
                                    ->where('option_id', $option->id)
                                    ->first();
                                if (!$val) {
                                    $val = new OptionValue();
                                    $val->option_id = $option->id;
                                    $val->market_option_value_id = $market_value->id;
                                    $val->name = [
                                        'en' => $market_value->gettranslation('name', 'en'),
                                        'ar' => $market_value->gettranslation('name', 'ar'),
                                    ];
                                    $val->save();

                                    // $this->add_value($value,$val,$option->id);
                                }
                            }
                        }
                    }

                    //
                }
            }

        //end add option to product
        //add optional option to product
        if ($request->options_optional)
            foreach ($request->options_optional as $optional) {
                $option = new Option();
                $option->name =
                    [
                        'ar' => $optional['name_ar'],
                        'en' => $optional['name_en']
                    ];
                $option->price = $optional['price'];
                $option->type = "checkbox";
                $option->product_id = $product->id;

                $option->save();
            }
        $options_id = Option::where('product_id', $product->id)
            ->where('type', 'select')
            ->pluck('id')->all();
        //add options product
        if ($request->option_value)
            foreach ($request->option_value as $option_value) {
                $product_option = new product_quantitie();
                $product_option->product_id = $product->id;
                $product_option->qnt = $option_value['qnt'];


                $product_option->buy_price = $option_value['price'];
                // if ($option_value['offer_price'] != null) {
                //     $product_option->offer_price = $option_value['offer_price'];
                //     if ($product_option->offer_price > $product_option->buy_price) {
                //         $product_option->buy_price = $option_value['offer_price'];
                //         $product_option->offer_price = $option_value['price'];
                //     }
                // }
                $product_option->min_order_qnt = $option_value['min_qnt_order'];
                $product_option->max_order_qnt = $option_value['max_qnt_order'];
                $product_option->code = 0; //$option_value['sku'];
                $product_option->out_stock = $option_value['out_stock'];


                //option_value_id

                $option_values = OptionValue::wherein('market_option_value_id', explode(',', $option_value['values']))
                    ->wherein('option_id', $options_id)->get();

                $values_array = [];

                foreach ($option_values as $val) {
                    $values_array[$val->id] = $val->option_id;
                }
                $product_option->option_value_id = $values_array;
                $product_option->save();
            }
        return redirect()->route('admin.market.product.all')->with('success', trans('market.create_message'));
    }
    //

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $order = Order::find($id);
        if ($order)
            return view('market.products.show')->with([
                'order' => $order
            ]);
        else
            return redirect()->back()->with('error-msg', __('market.error'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        $market = Market::where('slug',"sai-market")->first();

        $product = MarketProduct::find($id);

        if ($product) {

            $markets = Market::get();
            $product_optinal_options = $product->checkbox_options;
            $product_options = $product->select_options;

            $market_options = MarketOption::get();

            return view('market.products.edit')
                ->with([
                    'product' => $product,
                    'markets' => $markets,
                    'market' => $market,
                    'sections' => [],
                    'options' => $market_options,
                    'product_options' => $product_options,
                    'product_optinal_options' => $product_optinal_options,
                    "page_name" => trans('market.edit-product')
                ]);
        } else {
            return redirect()->back()->with('error-msg', __('market.error'));
        }
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function update_product(Request $request,$id)
    {

        $market = Market::where('slug',"sai-market")->first();

        $this->validate($request, [
            'name_ar' => 'required',
            'name_en' => 'required',
            'category_id' => 'required',
            'images.*' => 'max:1024',
        ]);
        //valdate request


        //add new product
        $product = MarketProduct::find($id);
        if ($product) {
            $product->name = [
                'ar' => $request->name_ar,
                'en' => $request->name_en
            ];
            $product->description = [
                'ar' => $request->description_ar,
                'en' => $request->description_en
            ];
            $product->category_id = $request->category_id;
            $product->quantity_out = $request->out_stock;
            $product->state = $request->state;
            $product->is_feautred = $request->is_feautred;

            $product->code = $request->sku;
            $product->buy_price = $request->price;

            // if ($request->sale_price)
            //     $product->sale_price = $request->sale_price;
            // else
            //     $product->sale_price = 0;


            if ($request->has('sale_price')) {

                if ($request->sale_price > $request->price) {
                    $product->sale_price = 0;
                } else {
                    $product->sale_price = $request->sale_price;
                }
            }


            // $product->cost = $request->cost;
            $product->quantity = $request->qnt;
            $product->min_order_qnt = $request->min_order;
            $product->max_order_qnt = $request->max_order;

            if ($request->qnt == -1)
                $product->lim_qnt = 1;
            else
                $product->lim_qnt = 0;

            $product->save();
            //add image to products
            if ($request->images) {
                $images = $this->handlefileUpload($request, $product->market_id);
                ksort($images);

                foreach ($images as $image) {
                    $image_product = new ProductImage();
                    $image_product->image_path = $image;
                    $image_product->product_id = $product->id;
                    $image_product->save();
                }
            }



            //edit image
            //edit image new
            $images_edit[] = $this->handlefileUpload_new($request, $market->id);
            $images_edit_id = [];
            if ($request->edit_image_id)
                foreach ($request->edit_image_id as $id_image) {
                    if ($id_image != "false")
                        $images_edit_id[] = $id_image;
                }
            //update image
            // var_dump($images_edit_id);
            $i = 0;

            if ($images_edit[0])

                foreach ($images_edit[0] as $key) {
                    //$str='image_replace'.$img->id;

                    $image = ProductImage::find($images_edit_id[$i]);
                    // echo $request->edit_image_id[$i];
                    $i++;

                    if ($image) {
                        // var_dump($images_edit[0]);

                        if ($key) {
                            $image->image_path =  $key;
                            $image->save();
                        }
                    }
                }

            //delete image
            if ($request->delete_image)
                foreach ($request->delete_image as $key) {
                    $image = ProductImage::find($key);

                    if ($image) {



                        $image_path = asset($image->path);
                        // echo $image_path;

                        if (File::exists($image_path)) {
                            File::delete($image_path);
                            //  echo "deleted";
                        }
                        if (Storage::disk('s3')->exists($image_path)) {
                            Storage::disk('s3')->delete($image_path);
                        }

                        $image->delete();
                    }
                }
            //delete image
            //end add image


            //end add image to product
            if ($request->options) {

                foreach ($request->options as $options) {

                    $market_option = MarketOption::find($options['id']);
                    if ($market_option) {

                        $option = Option::where('option_market_id', $market_option->id)
                            ->where('product_id', $product->id)
                            ->first();

                        if (!$option) {
                            $option = new Option();
                            $option->product_id = $product->id;
                            $option->name = [
                                'en' => $market_option->gettranslation('name', 'en'),
                                'ar' => $market_option->gettranslation('name', 'ar'),
                            ];
                            $option->option_market_id = $market_option->id;
                            $option->type = 'select';
                            // add value to option
                            $option->save();
                            foreach ($options['values'] as $value) {
                                $market_value = MarketOptionValue::find($value);
                                if ($market_value) {
                                    $val = OptionValue::where('market_option_value_id', $market_value->id)
                                        ->where('option_id', $option->id)
                                        ->first();
                                    if (!$val) {
                                        $val = new OptionValue();
                                        $val->option_id = $option->id;
                                        $val->market_option_value_id = $market_value->id;
                                        $val->name = [
                                            'en' => $market_value->gettranslation('name', 'en'),
                                            'ar' => $market_value->gettranslation('name', 'ar'),
                                        ];
                                        $val->save();

                                        // $this->add_value($value,$val,$option->id);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            //end add option to product
            //add optional option to product
            if ($request->options_optional)
                foreach ($request->options_optional as $optional) {
                    $option = new option();
                    $option->name =
                        [
                            'ar' => $optional['name_ar'],
                            'en' => $optional['name_en'],
                        ];
                    $option->price = $optional['price'];
                    $option->type = "checkbox";
                    $option->product_id = $product->id;
                    $option->save();
                }
            $options_id = option::where('product_id', $product->id)
                ->where('type', 'select')
                ->pluck('id')->all();
            //add options product
            if ($request->option_value) {
                product_quantitie::where('product_id', $id)->delete();
                foreach ($request->option_value as $option_value) {
                    $product_option = new product_quantitie();
                    $product_option->product_id = $product->id;
                    $product_option->qnt = $option_value['qnt'];
                    $product_option->buy_price = $option_value['price'];
                    $product_option->min_order_qnt = $option_value['min_qnt_order'];
                    $product_option->max_order_qnt = $option_value['max_qnt_order'];
                    $product_option->code = 0; //$option_value['sku'];
                    $product_option->out_stock = $option_value['out_stock'];


                    //option_value_id
                    $option_values = OptionValue::wherein('market_option_value_id', explode(',', $option_value['values']))
                        ->wherein('option_id', $options_id)->get();

                    $values_array = [];

                    foreach ($option_values as $val) {

                        $values_array[$val->id] = $val->option_id;
                    }
                    $product_option->option_value_id = $values_array;
                    $product_option->save();



                    // if ($option_value['offer_price'])
                    //     if ($option_value['offer_price'] != 0 && $product_option->buy_price != 0 && ($product_option->offer_price < $product_option->buy_price)) {
                    //         $offer = offer::where('product_id', $product->id)
                    //             ->where('product_option_id', $product_option->id)
                    //             ->first();
                    //         if (!$offer)
                    //             $offer = new offer();
                    //         $offer->product_id = $product->id;
                    //         $offer->product_option_id = $product_option->id;
                    //         $offer->price = $product_option->offer_price;
                    //         $offer->market_id = $market->id;
                    //         $offer->from = Carbon::now();
                    //         $offer->to = Carbon::now()->addyear(1);

                    //         $offer->discount = (($product_option->buy_price - $product_option->offer_price) * 100) / $product_option->buy_price;
                    //         $offer->save();
                    //     }
                    //
                }
            }
            //attrubite product

            //attrubite product

            // if ($request->attrubites)
            //     foreach ($request->attrubites as $attrubite) {
            //         var_dump($attrubite);
            //         //store value attrubite
            //         if ($attrubite["values"])
            //             foreach ($attrubite["values"] as $val) {
            //                 $product_attrubite_value = new product_attrubite_value();

            //                 $product_attrubite_value->attrubite_id = $attrubite['id'];
            //                 $product_attrubite_value->product_id = $product->id;

            //                 $product_attrubite_value->value_id = $val;

            //                 $product_attrubite_value->save();
            //             }
            //     }

            return redirect()->route('admin.market.product.all')->with('success', trans('market.edit_message'));
        } else
            return redirect()->back()->with('error', __('message.error'));
    }
    //

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = MarketProduct::find($id);
        if ($product) {

            //delete product
            OrderProduct::where('product_id', $id)->delete();
            $options = option::where('product_id', $id)->pluck('id')->all();
            OptionValue::wherein('option_id', $options)->delete();
            Option::where('product_id', $id)->delete();
            $product->delete();

            return redirect()->route('master_market.products.index')->with('success-msg', __('market.success'));
        } else {
            return redirect()->route('master_market.products.index')->with('failed-msg', __('market.error'));
        }
    }



    //add new option market
    public function add_new_option_market(Request $request)
    {

        $market = Market::where('slug',"sai-market")->first();

        $validator = Validator::make($request->all(), [
            'name_en' => 'required|unique:market_options,name->en,null,id',
            'name_ar' => 'required|unique:market_options,name->ar,null,id',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json([
                'code' => -1,
                'message' => $this->error_message($errors),
                'data' => []
            ], 200);
        } else {
            $option = new MarketOption();
            $option->name =
                [
                    'en' => $request->name_en,
                    'ar' => $request->name_ar,
                ];
            $option->save();

            return response()->json([
                'code' => 1,
                'message' => __('message.successfull'),
                'data' => [
                    'id' => $option->id,
                    'name' => $option->name
                ]
            ], 200);
        }
    }
    //get options values

    public function option_values($id)
    {
        $values = MarketOptionValue::where('option_id', $id)
            ->get();

        $values = new ResourcesValues_collecation($values);

        return response()->json([
            'code' => +1,
            'message' => __('message.values_found'),
            'data' => $values
        ]);
    }

    //join option
    public function join_values(Request $request)
    {
        $a2 = [];
        $option_product = option::where('product_id', $request->product_id)
            ->pluck('id')->all();

        $value_product = OptionValue::wherein('option_id', $option_product)
            ->pluck('market_option_value_id')->all();

        $options = MarketOptionValue::wherein('id', $request->options)
            ->wherein('id', $request->options)
            ->orwherein('id', $value_product)
            ->pluck('option_id')->all();


        $value = MarketOptionValue::wherein('id', $request->options)
            ->orwherein('id', $value_product)
            ->get()
            ->groupBy('option_id');



        $i = 0;
        $array = array();
        //if has one option
        if (count($value) == 1) {
            foreach ($value[$options[0]] as $v) {


                $val = [];
                $name = '';

                //
                $val = [
                    $v->id
                ];
                $name .= $v->name . " ";


                $a2[] = [
                    'name' => $name,
                    'values' => $val,
                ];
            }
        } else {
            foreach ($value as $v) { {
                    if ($i == 0) {
                        $array = $v;
                    } else {
                        $array = collect($array);


                        $array = collect(($array))->crossJoin($v);
                    }
                }
                $i++;
            }

            foreach ($array as $a) {
                $a = collect($a);

                $new_value = $a->flatten()->toArray();

                $val = [];
                $name = '';

                foreach ($new_value as $p) {

                    $val[] = $p['id'];

                    if (app()->getLocale() == 'en')
                        $name .= $p['name']['en'] . " ";
                    else
                        $name .= $p['name']['ar'] . " ";
                }

                $a2[] = [
                    'name' => $name,
                    'values' => $val
                ];
            }
        }

        return $a2;
    }

    //add otion value market


    public function add_new_option_value(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'option_id' => 'required',
            'name_en' => 'required|unique:market_option_values,name->en,null,id,option_id,' . $request->option_id,
            'name_ar' => 'required|unique:market_option_values,name->ar,null,id,option_id,' . $request->option_id,
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json([
                'code' => -1,
                'message' => $this->error_message($errors),
                'data' => []
            ], 200);
        } else {
            $attrubite = new MarketOptionValue();
            $attrubite->name = [
                'en' => $request->name_en,
                'ar' => $request->name_ar,
            ];
            $attrubite->option_id = $request->option_id;
            $attrubite->save();

            return response()->json([
                'code' => 1,
                'message' => __('message.successfull'),
                'data' => [
                    'id' => $attrubite->id,
                    'name' => $attrubite->name
                ]
            ], 200);
        }
    }


    public function handlefileUpload(Request $request, $id)
    {
        $fileNameToStore = null;
        $images = [];
        $name = array();
        //var_dump($request->file('image'));

        if ($request->hasfile('images')) {
            // echo "**********************";
            // var_dump($request->file('image'));

            $i = 0;
            foreach ($request->file('images') as $file) {


                if ($file) {


                    // echo '**********';
                    //get filename with extension
                    $filenameWithExt = $file->getClientOriginalName();

                    //get just filename
                    $filename = pathInfo($filenameWithExt, PATHINFO_FILENAME);

                    // get just extension
                    $extension = $file->getClientOriginalExtension();

                    /**
                     * filename to store
                     *
                     *  we are appending timestamp to the file name
                     *  and prepending it to the file extension just to
                     *  make the file name unique.
                     */
                    $fileNameToStore = rand() . '_' . time() . '.' . $extension;
                    //  echo $fileNameToStore."////////////////////////////////";
                    //upload the image
                    // $path=$file->move(('images/product'), $fileNameToStore);
                    $key = $i;
                    if ($request->images_order[$filenameWithExt])
                        $key = $request->images_order[$filenameWithExt];
                    $name[$key] = Storage::disk('s3')->putFileAs('market/' . $id . '/product', $file, $fileNameToStore);
                    // $name[]="images/product/".$fileNameToStore;
                }
            }
        }


        return $name;
    }

    //////////
    public function handlefileUpload_new(Request $request, $id)
    {
        $fileNameToStore = null;
        $images = [];
        $name = array();
        //var_dump($request->file('image'));

        if ($request->hasfile('edit_image')) {
            // echo "**********************";
            // var_dump($request->file('image'));


            foreach ($request->file('edit_image') as $file) {


                if ($file) {
                    // echo '**********';
                    //get filename with extension
                    $filenameWithExt = $file->getClientOriginalName();

                    //get just filename
                    $filename = pathInfo($filenameWithExt, PATHINFO_FILENAME);

                    // get just extension
                    $extension = $file->getClientOriginalExtension();

                    /**
                     * filename to store
                     *
                     *  we are appending timestamp to the file name
                     *  and prepending it to the file extension just to
                     *  make the file name unique.
                     */
                    $fileNameToStore = rand() . '_' . time() . '.' . $extension;
                    //  echo $fileNameToStore."////////////////////////////////";
                    //upload the image
                    //  $path=$file->move(('images/product'), $fileNameToStore);
                    // $name[]="images/product/".$fileNameToStore;
                    $name[] = Storage::disk('s3')->putFileAs('market/' . $id . '/product', $file, $fileNameToStore);
                } else {
                    $name[] = null;
                }
            }
        }


        return $name;
    }

    //?options action in edit page
    //edit option for product
    public function edit_option($id)
    {
        $option = Option::find($id);
        $market = Market::where('slug', "sai-market")->first();
        $values = MarketOptionValue::where('option_id', $option->option_market_id)->get();
        if ($option)

            return view('market.products.edit_option')->with([
                'option' => $option,
                'values' => $values,
                'product' => $option->product,
                'market' => $market,
                'page_name' => trans('market.edit_options'),
            ]);

        else {
            return redirect()->back()
                ->with('error', __('message.Option_notfound'));
        }
    }

    //update option and add new value or update value
    public function update_option($slug, $id, Request $request)
    {
        $count = 0;
        $option = option::find($id);
        if ($option) {
            OptionValue::where('option_id', $id)->delete();

            $count = 0;
            if ($request->values)
                foreach ($request->values as $value) {
                    $new_value = new OptionValue();
                    $new_value->option_id = $option->id;
                    // $new_value->save();
                    $option_value = MarketOptionValue::find($value);
                    $new_value->name =
                        [
                            'en' => $option_value->getTranslation('name', 'en'),
                            'ar' => $option_value->getTranslation('name', 'ar'),
                        ];
                    $new_value->market_option_value_id = $value;
                    $new_value->save();
                    $count++;
                }

            /////////////////////////

            $options_id = Option::where('product_id', $option->product_id)
                ->where('type', 'select')
                ->pluck('id')->all();

            if ($request->option_value) {
                Product_quantitie::where('product_id', $option->product_id)->delete();
                foreach ($request->option_value as $option_value) {
                    $product_option = new product_quantitie();
                    $product_option->product_id = $option->product_id;
                    $product_option->qnt = $option_value['qnt'];
                    $product_option->buy_price = $option_value['price'];
                    $product_option->min_order_qnt = $option_value['min_qnt_order'];
                    $product_option->max_order_qnt = $option_value['max_qnt_order'];
                    $product_option->code = 0; //$option_value['sku'];
                    $product_option->out_stock = $option_value['out_stock'];


                    //option_value_id
                    $option_values = OptionValue::wherein('market_option_value_id', explode(',', $option_value['values']))
                        ->wherein('option_id', $options_id)->get();

                    $values_array = [];

                    foreach ($option_values as $val) {

                        $values_array[$val->id] = $val->option_id;
                    }
                    $product_option->option_value_id = $values_array;
                    $product_option->save();



                    // if ($option_value['offer_price'])
                    //     if ($option_value['offer_price'] != 0 && $product_option->buy_price != 0) {
                    //         $offer = offer::where('product_id', $option->product_id)
                    //             ->where('product_option_id', $product_option->id)
                    //             ->first();
                    //         if (!offer)

                    //             $offer = new offer();
                    //         $offer->product_id = $option->product_id;
                    //         $offer->product_option_id = $product_option->id;
                    //         $offer->price = $product_option->offer_price;
                    //         $offer->market_id = $market->id;

                    //         $offer->discount = (($product_option->buy_price - $product_option->offer_price) * 100) / $product_option->buy_price;
                    //         $offer->save();
                    //     }
                    //
                }
            }
            //
            /////////////////////////////

            {
                return redirect()->back()
                    ->with('success', __('market.edit_message'));
            }
        }
    }
    //delete option
    public function delete_option($id)
    {
        $option = Option::find($id);
        if ($option) {
            //delete option value
            OptionValue::where('option_id', $id)->delete();
            //delete option
            $option->delete();
            return redirect()->route('admin.market.option.merge', ['id' => $option->product_id])
                ->with('error', "option notfound");
        } else {
            return redirect()->back()
                ->with('error', "option notfound");
        }
    }


    //delete option
    public function destroy_option($slug, $product_id, $id)
    {
        $option = option::find($id);
        if ($option) {
            //delete option value
            OptionValue::where('option_id', $id)->delete();
            //delete option
            $option->delete();
            return redirect()->route('admin.market.option.edit.prices', ['product_id' => $option->product_id, 'slug' => $slug])
                ->with('error-msg', __('message.Option_notfound'));
        } else {
            return redirect()->back()
                ->with('error-msg', __('message.Option_notfound'));
        }
    }

    //edit option in product price quentity

    // public function edit_price_option($slug,$id)
    // {
    //     $option_names=option::where('product_id',$id)->where('type','select')->pluck('name')->all();
    //     $products=product_quantitie::where('product_id',$id)->get();
    //     $options=array();
    //     foreach($products as $product)
    //     {
    //         $name="";
    //         foreach($product->option_value_id as $key => $val)
    //         {
    //         // echo $key."<br>";
    //         if(option_value::find($key))
    //         $name.=option_value::find($key)->name." ";
    //         }
    //     $options[]=[
    //     'id'=>$product->id,
    //     'name'=>$name,
    //     'price'=>$product->buy_price,
    //     'qnt'=>$product->qnt,
    //     'offer_price'=>$product->offer_price,
    //     'min_qnt_order'=>$product->min_order_qnt,
    //     'max_qnt_order'=>$product->max_order_qnt,
    //     'out_stock'=>$product->out_stock,
    //     ];

    //     }

    //     return view('markets.markets.market.options.edit_qnt_price')->with([
    //         'array'=>$options,
    //         'id'=>$id,
    //             'option_names'=>$option_names,

    //     ]);
    // }


    //add value to option

    public function add_value($value, $option)
    {
        $option->name = [
            'ar' => $value['value_ar'],
            'en' => $value['value_en']
        ];
        // $option->option_id=$option_id;

        $option->save();
    }

    //join option
    // public function join_values_edit_option(Request $request)
    // {
    //     $a2 = [];
    //     $option_product = option::where('product_id', $request->product_id)
    //         ->wherenot('id', $request->option_id)
    //         ->pluck('id')->all();

    //     $value_product = OptionValue::wherein('option_id', $option_product)
    //         ->pluck('market_option_value_id')->all();

    //     $options = MarketOptionValue::wherein('id', $request->options)
    //         ->wherein('id', $request->options)
    //         ->orwherein('id', $value_product)
    //         ->pluck('option_id')->all();

    //     $value = MarketOptionValue::wherein('id', $request->options)
    //         ->orwherein('id', $value_product)
    //         ->get()
    //         ->groupBy('option_id');
    //     $i = 0;
    //     $array = array();
    //     //if has one option
    //     if (count($value) == 1) {
    //         foreach ($value[$options[0]] as $v) {


    //             $val = [];
    //             $name = '';
    //             //$product_qnt->option_value_id=[];

    //             //
    //             $val = [
    //                 $v->id
    //             ];
    //             $name .= $v->name . " ";
    //             $a2[] = [
    //                 //'id'=>$product_qnt->id,
    //                 'name' => $name,
    //                 'values' => $val,
    //             ];
    //         }
    //     }
    //     // $array=$value;
    //     else {
    //         foreach ($value as $v) { {
    //                 if ($i == 0) {
    //                     $array = $v;
    //                 } else {
    //                     $array = collect($array);


    //                     $array = collect(($array))->crossJoin($v);
    //                 }
    //             }
    //             $i++;
    //         }

    //         foreach ($array as $a) {
    //             $a = collect($a);

    //             $new_value = $a->flatten()->toArray();
    //             // $product_qnt= new product_quantitie();
    //             //    $product_qnt->qnt=0;
    //             //    $product_qnt->buy_price=0;
    //             $val = [];
    //             $name = '';
    //             // $product_qnt->option_value_id=[];

    //             foreach ($new_value as $p) {

    //                 $val[] = $p['id'];

    //                 if (app()->getLocale() == 'en')
    //                     $name .= $p['name']['en'] . " ";
    //                 else
    //                     $name .= $p['name']['ar'] . " ";
    //                 // $product_qnt->option_value_id+=$val;

    //             }
    //             // $a2[] =$new_value;
    //             // $product_qnt->product_id=$id;
    //             // $product_qnt->save();
    //             $a2[] = [
    //                 // 'id'=>$product_qnt->id,
    //                 'name' => $name,
    //                 'values' => $val
    //             ];
    //         }
    //     }

    //     return $a2;
    // }
    //join option
    public function join_values_edit_option(Request $request)
    {
        $a2 = [];
        $option_product = Option::where('product_id', $request->product_id)
            ->wherenot('id', $request->option_id)
            ->pluck('id')->all();

        $value_product = OptionValue::where('option_id', $option_product)
            ->where('option_id', '!=', $request->optionid)
            ->pluck('market_option_value_id')->all();



        $options = MarketOptionValue::wherein('id', $request->options)
            ->wherein('id', $request->options)
            ->orwherein('id', $value_product)
            ->pluck('option_id')->all();

        $value = MarketOptionValue::wherein('id', $request->options)
            ->orwherein('id', $value_product)
            ->get()
            ->groupBy('option_id');
        $i = 0;
        $array = array();
        //if has one option
        if (count($value) == 1) {
            foreach ($value[$options[0]] as $v) {


                $val = [];
                $name = '';
                //$product_qnt->option_value_id=[];

                //
                $val = [
                    $v->id
                ];
                $name .= $v->name . " ";
                $a2[] = [
                    //'id'=>$product_qnt->id,
                    'name' => $name,
                    'values' => $val,
                ];
            }
        }
        // $array=$value;
        else {
            foreach ($value as $v) { {
                    if ($i == 0) {
                        $array = $v;
                    } else {
                        $array = collect($array);


                        $array = collect(($array))->crossJoin($v);
                    }
                }
                $i++;
            }

            foreach ($array as $a) {
                $a = collect($a);

                $new_value = $a->flatten()->toArray();
                // $product_qnt= new product_quantitie();
                //    $product_qnt->qnt=0;
                //    $product_qnt->buy_price=0;
                $val = [];
                $name = '';
                // $product_qnt->option_value_id=[];

                foreach ($new_value as $p) {

                    $val[] = $p['id'];

                    if (app()->getLocale() == 'en')
                        $name .= $p['name']['en'] . " ";
                    else
                        $name .= $p['name']['ar'] . " ";
                    // $product_qnt->option_value_id+=$val;

                }
                // $a2[] =$new_value;
                // $product_qnt->product_id=$id;
                // $product_qnt->save();
                $a2[] = [
                    // 'id'=>$product_qnt->id,
                    'name' => $name,
                    'values' => $val
                ];
            }
        }

        return $a2;
    }

    //update quentity value from sesion

    public function update_product_value(Request $request)
    {
        //var_dump($request->image1);
        if ($request->option_value)
            $i = 1;
        foreach ($request->option_value as $option) {
            $product = product_quantitie::find($option["id"]);
            if ($product) {
                $product->qnt = $option['qnt'];

                // $quantity_out_product = QuantityOutProduct::where('product_option_id', $product->id)->first();

                // if ($quantity_out_product && $product->product->quantity_out <= $option['qnt'])
                //     $quantity_out_product->delete();
                // //
                // if ($product->product->quantity_out >= $product->qnt) {
                //     QuantityOutProduct::where('product_option_id', $product->id)->delete();
                // }

                if ($option['price'])
                    $product->buy_price = $option['price'];
                else
                    $product->buy_price = 0;


                // if ($option['offer_price'] < $option['price'] && $option['offer_price'] > 0)
                //     $product->offer_price = $option['offer_price'];
                // else
                //     $product->offer_price = 0;

                $product->min_order_qnt = $option['min_qnt_order'];
                $product->max_order_qnt = $option['max_qnt_order'];
                $product->out_stock = $option['out_stock'];
                // if ($request['image' . $i]) {
                //     $product->image = $this->handlefileUpload_option_image($request,$i);
                //     if ($product->image)
                //         $product->image_path = $product->image;
                // }
                $product->save();
            }
            $i++;
        }

        //return redirect()->route('market.edit_price_option',['id'=>$id,'slug'=>$slug])->with('msg-success',__('message.you have updated product option successfully!'));
        return redirect()->route('admin.market.product.all')->with('success', __('market.success'));
    }



    public function edit_price_option($id)
    {

        $data_product = MarketProduct::findOrFail($id);
        //  dd($data_product->name);
        $option_names = Option::where('product_id', $data_product->id)->where('type', 'select')->pluck('name')->all();
        $products = product_quantitie::where('product_id', $data_product->id)->get();
        $options = array();
        foreach ($products as $product) {
            $name = "";
            foreach ($product->option_value_id as $key => $val) {
                // echo $key."<br>";
                if (OptionValue::find($key))
                    $name .= OptionValue::find($key)->name . " ";
            }
            $options[] = [
                'id' => $product->id,
                'name' => $name,
                'price' => $product->buy_price,
                'qnt' => $product->qnt,
                'offer_price' => $product->offer_price,
                'min_qnt_order' => $product->min_order_qnt,
                'max_qnt_order' => $product->max_order_qnt,
                'out_stock' => $product->out_stock,
            ];
        }

        return view('market.products.edit_qnt_price')->with([
            'array' => $options,
            'id' => $id,
            'option_names' => $option_names,
            'data_product' => $data_product,
            'page_name' => trans('market.edit_qnt_price')
        ]);
    }


    //edit option value product and merge it
    public function edit_option_merge($id)
    {
        $a2 = [];
        $product = MarketProduct::findOrFail($id);
        //delete old value and replace it
        product_quantitie::where('product_id', $id)->delete();
        //end delete

        $options = Option::where('product_id', $id)->where('type', 'select')->pluck('id')->all();



        $value = OptionValue::wherein('option_id', $options)
            ->get()
            ->groupBy('option_id');


        $i = 0;
        //echo count($value);

        //if option count one
        if (count($value) == 1) {
            foreach ($value[$options[0]] as $v) {

                $product_qnt = new product_quantitie();
                $product_qnt->qnt = 0;
                $product_qnt->buy_price = 0;
                $val = "";
                $name = '';
                $product_qnt->option_value_id = [];

                //
                $val = [
                    $v->id
                    => $v->option_id,
                ];
                $name .= $v->name . " ";
                $product_qnt->option_value_id += $val;
                $product_qnt->product_id = $id;

                $product_qnt->save();

                $a2[] = [
                    'id' => $product_qnt->id,
                    'name' => $name,
                    'price' => $product_qnt->buy_price,
                    'qnt' => $product_qnt->qnt,
                    'offer_price' => $product_qnt->offer_price,
                    'min_qnt_order' => $product_qnt->min_qnt_order,
                    'max_qnt_order' => $product_qnt->min_qnt_order,
                    'out_stock' => $product_qnt->out_stock,
                    'image' => $product_qnt->image_path,
                ];
            }
        } else {
            $array = array();
            $array = $value;
            foreach ($value as $v) { {
                    if ($i == 0) {
                        $array = $v;
                    } else {

                        $array = collect($array);


                        $array = collect(($array))->crossJoin($v);
                    }
                }
                $i++;
            }

            echo count($array);

            foreach ($array as $a) {
                $a = collect($a);

                $new_value = $a->flatten()->toArray();
                $product_qnt = new product_quantitie();
                $product_qnt->qnt = 0;
                $product_qnt->buy_price = 0;
                $val = "";
                $name = '';
                $product_qnt->option_value_id = [];

                foreach ($new_value as $p) {

                    $val = [
                        $p['id']
                        => $p['option_id'],
                    ];
                    $name .= $p['name']['en'] . " ";
                    $product_qnt->option_value_id += $val;
                }

                // $a2[] =$new_value;
                $product_qnt->product_id = $id;
                $product_qnt->save();
                $a2[] = [
                    'id' => $product_qnt->id,
                    'name' => $name,
                    'price' => $product_qnt->buy_price,
                    'qnt' => $product_qnt->qnt,
                    'offer_price' => $product_qnt->offer_price,
                    'min_qnt_order' => $product_qnt->min_qnt_order,
                    'max_qnt_order' => $product_qnt->min_qnt_order,
                    'out_stock' => $product_qnt->out_stock,
                    'image' => $product_qnt->image_path,
                ];
            }
        }
        if (count($a2) > 0) {
            return view('market.products.merge_options')->with([
                    'array' => $a2,
                    'id' => $id,
                    'page_name' => "edit option price",
                    'data_product' => $product
                ]);
        } else {
            return redirect()->route('admin.market.product.all')->with('success', trans('market.edit_message'));
        }
    }

    public function edit_optional_option($id)
    {
        $page_name = trans('market.edit-option');
        $optional_option = Option::where('id', $id)->first();

        return view('market.products.edit_optinal_option', [
            "option" =>  $optional_option,
            "page_name" => $page_name,
        ]);
    }

    public function update_optional_option(Request $request, $id)
    {
        $optional_option = Option::where('id', $id)->first();
        $optional_option->name = [
            "ar" => $request->name_ar,
            "en" => $request->name_en,
        ];

        $optional_option->price = $request->price;
        $optional_option->save();

        return redirect()->route('admin.market.product.edit', ["id" => $optional_option->product_id]);
    }


    public function destroyProduct($id)
    {
        $market = Market::where('slug',"sai-market")->first();
        $product = MarketProduct::where('id', $id)->where('market_id', $market->id)->first();

        if ($product) {
            deleteFiles($product->images->pluck('image_path')->toArray());
            $product->delete();
            return response()->json(['success' => true, 'message' => trans('market.delete_message')]);
        }
    }
}

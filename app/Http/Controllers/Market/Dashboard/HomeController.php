<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Market\City;
use App\Models\Market\Market;
use App\Models\Market\Order;
use App\Models\Market\OrderProduct;
use App\Models\Market\MarketProduct;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function profile()
    {
        $page_name = trans('dashboard.edit-profile');

            return view('market.auth.profile', [
                'page_name'=>$page_name,
                'filter_types' => null,
            ]);
    }

    public function homePage()
    {
        $market = Market::where('slug',"sai-market")->first();
        $sales_today = Order::where('market_id', $market->id)
            ->whereDate('created_at', Carbon::now())
            ->sum('part_price');

        $count_order = Order::where('market_id', $market->id)->count();
        $count_new_order = Order::where('market_id', $market->id)->where('status', 'new_order')->count();
        $count_product = MarketProduct::where('market_id', $market->id)->count();
        $count_customer = Order::where('market_id', $market->id)->distinct()->count('user_id');

        return view('market.home', [
            "today_sales" => $sales_today,
            "total_orders_count" => $count_order,
            "new_orders_count" => $count_new_order,
            "total_product_count" => $count_product,
            "total_customer_count" => $count_customer,
        ]);
    }

    //statics
    public function homeStatics()
    {
        $user = Auth::user();
        $market = Market::where('slug',"sai-market")->first();
        $count_product = MarketProduct::where('market_id', $market->id)->count();
        $count_order = Order::where('market_id', $market->id)->count();
        $count_customer = Order::where('market_id', $market->id)->distinct()->count('user_id');
        ///
        $order_id = Order::where('market_id', $market->id)
            ->pluck('id')->all();
        $count_sales = OrderProduct::wherein('order_id', $order_id)->sum('quantity');
        $chart_products_year = $this->count_product($market->id);

        $chart_orders = $this->count_order_monthly($market->id);
        $chart_orders_delivered = $this->count_order_state('delivered', $market->id);
        $chart_orders_year = $this->count_order($market->id);

        $city_chart = $this->count_City_order($market->id);
        $product_sold_pie = $this->max5_sold_products($market->id);
        $product_view_pie = $this->max5_view_products($market->id);
        /////

        $customers_today =
            Order::where('market_id', $market->id)
            ->whereDate('created_at', Carbon::now())
            ->distinct()
            ->count('user_id');

        ///
        $count_sales = OrderProduct::wherein('order_id', $order_id)->sum('quantity');

        $chart_orders = $this->count_order_monthly($market->id);
        $chart_orders_year = $this->count_order($market->id);
        $count_visitors = $market->count_view;
        // $product_id = Product::where('market_id', $market->id)->pluck('market_category_id')->all();
        //today salles
        $sales_today = Order::where('market_id', $market->id)
            ->whereDate('created_at', Carbon::now())
            ->sum('part_price');
        //product_today
        $products_today = MarketProduct::where('market_id', $market->id)
            ->whereDate('created_at', Carbon::now())->count();
        //order today
        $orders_today = Order::where('market_id', $market->id)
            ->whereDate('created_at', Carbon::now())->count();
        //product_today
        $product_today = MarketProduct::where('market_id', $market->id)
            ->whereDate('created_at', Carbon::now())->count();

        $products = MarketProduct::where('market_id', $market->id)->orderby('count_sold', 'desc')->limit(10)->get();
        ///
        return view('market.statistics.statistics')->with(
            [
                'customers_today' => $customers_today,
                'chart_orders_year' => $chart_orders_year,
                'chart_products_year' => $chart_products_year,
                'sales_today' => number_format($sales_today, 2),
                'order_today' => $orders_today,
                'product_today' => $products_today,
                'count_product' => $count_product,
                'count_visitors' => $count_visitors,
                'count_order' => $count_order,
                'count_customer' => $count_customer,
                'product_today' => $product_today,
                'count_sales' => $count_sales,
                'products' => $products,
                'city_chart' => $city_chart['cities'],
                'city_order_chart' => $city_chart['orders'],
                'product_sold_pie' => $product_sold_pie['products'],
                'product_view_pie' => $product_view_pie['products'],
                'product_sold_pie_names' => $product_sold_pie['names'],
                'product_view_pie_names' => $product_view_pie['names'],
                'chart_orders_delivered' => $chart_orders_delivered,
                'market' => $market,
            ]
        );
    }

    //count order in month day
    public function count_product_monthly($id)
    {
        $user = Auth::user();
        $products = array();
        for ($i = 1; $i <= 31; $i++) {

            $products[] = MarketProduct::where('market_id', $id)
                ->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereday('created_at', $i)
                ->count();
        }
        return $products;
    }

    //count order in month
    public function count_sold_product()
    {
        $user = Auth::user();

        $products_sold = array();

        for ($i = 1; $i <= 12; $i++) {
            if ($user->market_id)
                $orders = Order::where('market_id', $user->market_id)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->whereMonth('created_at', $i)->pluck('id')
                    ->all();
            else
                $orders = Order::where('market_id', 0)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->whereMonth('created_at', $i)->pluck('id')
                    ->all();

            $products_sold[] = OrderProduct::wherein('order_id', $orders)->sum('quantity');
        }


        return $products_sold;
    }

    //count order in month
    public function count_order($id)
    {
        $orders = array();
        for ($i = 1; $i <= 12; $i++) {
            $orders[] = Order::where('market_id', $id)
                ->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)->count();
        }
        return $orders;
    }
    //
    //count order in month
    public function count_order_state($state, $id)
    {
        $orders = array();
        for ($i = 1; $i <= 12; $i++) {
            $orders[] = order::where('market_id', $id)
                ->where('status', $state)
                ->whereYear('updated_at', Carbon::now()->year)
                ->whereMonth('updated_at', $i)->count();
        }
        return $orders;
    }

    //count order in month
    public function count_product($id)
    {

        $products = array();

        for ($i = 1; $i <= 12; $i++) {

            $products[] = MarketProduct::where('market_id', $id)
                ->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)->count();
        }


        return $products;
    }

    //count order in month
    public function count_order_monthly($id)
    {

        $orders = array();

        for ($i = 1; $i <= 31; $i++) {

            $orders[] = Order::where('market_id', $id)
                ->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereDay('created_at', $i)->count();
        }


        return $orders;
    }

    public function count_City_order($id)
    {
        $cities = City::where('is_active', 1)->orderby('id', 'desc')->get();

        $markets = array();
        $cities_array = array();
        foreach ($cities as $City) {
            $cities_array[] = $City->name;
            $markets[] = Order::where('market_id', $id)->whereHas('address', function ($query) use ($City) {
                $query->where('city_id', $City->id);
            })
                ->count();
        }

        return ['orders' => $markets, 'cities' => $cities_array];
    }

    public function max5_sold_products($id)
    {
        $products = MarketProduct::where('market_id', $id)
            ->where('count_sold', '>', 0)
            ->orderby('count_sold', 'desc')
            ->limit(10)
            ->get();
        $products_array = [];
        $names = [];
        foreach ($products as $product) {
            $products_array[] =
                [
                    'name' => $product->name,
                    'value' => $product->count_view
                ];
            $names[] = $product->name;
        }
        return ['products' => $products_array, 'names' => $names];
    }

    public function max5_view_products($id)
    {
        $product_array = [];
        $names = [];
        $products = MarketProduct::where('market_id', $id)
            ->where('count_view', '>', 0)
            ->orderby('count_view', 'desc')
            ->limit(10)
            ->get();

        foreach ($products as $product) {
            $product_array[] =
                [
                    'name' => $product->name,
                    'value' => $product->count_view
                ];
            $names[] = $product->name;
        }
        return ['products' => $product_array, 'names' => $names];
    }
}

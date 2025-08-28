<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Market\Market;
use App\Models\Market\Order;
use App\Models\Market\OrderProduct;
use App\Models\Product;
use Carbon\Carbon;

class HomeController extends Controller
{

    //statics
    public function homeStatics()
    {
        $count_market = Market::count();
        $count_product = Product::count();
        $count_order = Order::count();
        $count_customer = Order::count('user_id');
        ///
        $order_id = Order::pluck('id')->all();
        $count_sales = OrderProduct::wherein('order_id', $order_id)->sum('quantity');
        $chart_products_year = $this->count_products();
        $chart_orders_year = $this->count_orders();

        /////


        $chart_sold_products = $this->count_sold_product();
        $customers_today =
            order::whereDate('created_at', Carbon::now())
            ->count();

        ///
        $count_sales = OrderProduct::wherein('order_id', $order_id)->sum('quantity');
        $chart_markets_year = $this->count_markets();
        $count_visitors = Market::sum('count_view');
        $product_id = product::pluck('category_id')->all();


        $markets = Market::orderby('count_view', 'desc')->get();
        ///
        return view('master.statistics.statistics')->with(
            [
                'count_market' => $count_market,
                'chart_orders_year' => $chart_orders_year,
                'chart_products_year' => $chart_products_year,
                'chart_markets_year' => $chart_markets_year,
                'count_section' => [],
                'count_product' => $count_product,
                'count_visitors' => $count_visitors,
                'count_order' => $count_order,
                'count_customer' => $count_customer,
                'markets' => $markets,
                'count_sales' => $count_sales
            ]
        );
    }
    public function count_sold_product()
    {

        $products_sold = array();

        for ($i = 1; $i <= 12; $i++) {

            $orders = order::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)->pluck('id')
                ->all();

            $products_sold[] = OrderProduct::wherein('order_id', $orders)->sum('quantity');
        }


        return $products_sold;
    }

    //orders
    public function count_orders()
    {

        $products_sold = array();

        for ($i = 1; $i <= 12; $i++) {

            $products_sold[] = Order::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)
                ->count();
        }


        return $products_sold;
    }

    public function count_markets()
    {

        $products_sold = array();

        for ($i = 1; $i <= 12; $i++) {

            $products_sold[] = Market::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)
                ->count();
        }


        return $products_sold;
    }


    public function count_products()
    {

        $products_sold = array();

        for ($i = 1; $i <= 12; $i++) {

            $products_sold[] = Product::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)
                ->count();
        }


        return $products_sold;
    }
}

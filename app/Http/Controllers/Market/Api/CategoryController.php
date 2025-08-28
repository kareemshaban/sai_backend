<?php

namespace App\Http\Controllers\Market\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Market\Api\MarketCardResource;
use App\Http\Resources\Market\Api\PaginationResource;
use App\Models\Market\Market;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function __construct()
    {
        $authorizationHeader = request()->header('Authorization');

        if(isset($authorizationHeader)) {
            $this->middleware('auth:sanctum');
            $this->middleware('active.account');
        }
    }

    //
    public function marketsByCategory(Request $request)
    {
        $markets = Market::query();
        $markets = $markets->where('statue','online');
        //?parameters : souck_id term , sort_type
        $page_count = $request->has('page_count') ? $request->page_count : env('PAGES_COUNT');

        if($request->has('lng') && $request->has('lat'))
        {
            $lat = (float) $request->lat;
            $lng = (float) $request->lng;

            $markets = $markets->select("markets.*",DB::raw("(6371 * acos( cos( radians($lat) )
            * cos( radians(lat) )
            * cos( radians(lng) - radians($lng) )
            + sin( radians($lat) )
            * sin( radians(lat) ) ) ) as distance"));

        }


        //?filter result by category
        if($request->has('category_id')){

            $category_id = $request->category_id;

            if ($category_id != 0) {
                $markets = $markets->whereHas('market_types', function ($query) use ($category_id) {
                    $query->where('category_id', $category_id);
                });
            }

        }

        //?filter result by souck id
        if($request->has('souck_id'))
        {
            $markets = $markets->whereHas('market_category',function($query) use($request){
                $query->where('id',$request->souck_id);
            });
        }


        //?filter result by search term
        if ($request->has('term')) {

            $term =  preg_replace("/[^\x{0600}-\x{06FF}a-zA-Z0-9_.-]/u", " ",  $request->term);
            $markets = $markets->where(function($query) use($term){
                $query->where(DB::raw('LOWER(REPLACE(json_extract(`name`, "$.en")," ",""))'), 'like', '%' . str_replace(' ', '', strtolower($term)) . '%')
                ->Orwhere(DB::raw('REPLACE(json_extract(`name`, "$.ar")," ","")'), 'like', '%' . $term . '%');
            });

        }

        //?sort options
        if ($request->has('sort_type')) {
            //?open now
            //?most rated
            $sort_type = $request->sort_type;

            if ($sort_type == "open_now") {
                $now = Carbon::now();
                $day_number = $now->dayOfWeek;

                $markets = $markets->whereHas('market_open_times', function ($query) use ($day_number, $now) {
                    $query->where('day_id', $day_number)
                        ->whereTime('from_time', '<', $now)
                        ->whereTime('to_time', '>', $now);
                });
            }

            if ($sort_type == "most_rated") {
                $markets =  $markets->orderBy('review_avg','desc');
            }

            if($sort_type == "closest_location")
            {
                $markets = $markets->orderBy('distance', 'asc');
            }
        }

        $markets = $markets->orderBy('created_at', 'desc');
        $data = $markets->paginate($page_count)->withQueryString();

        return parent::sendMarketResponse(true,"markets list", ["data" => MarketCardResource::collection($data), "pagination" => new PaginationResource($data)]);
    }
}

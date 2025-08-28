<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Market\Area;
use App\Models\Market\City;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    //
    function __construct()
    {
        $this->middleware(['permission:managment-countries'], ['only' => ['countries','updateCountryPrice','activate_country']]);
    }

    public function countries(Request $request)
    {
        if (!auth()->user()->can('list-country')) abort(403);

        $page_name = trans('dashboard.countries');

        if ($request->ajax()) {

            $data = Country::get();

            return DataTables::of($data)
                ->editColumn('name', function ($data) {
                    return $data->name;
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
                ->addColumn('actions', function ($data) {

                    $actionBtn = auth()->user()->can('managment-countries') ? '
                    <div class="d-inline-flex">
                        <input type="hidden" id="delivery_price_'.$data->id.'" name="delivery_price" value="'.$data->price.'" >
                        <a id="id_'.$data->id.'" class="edit-btn text-body" style="cursor:pointer;">
                            <i class="ph-note-pencil"></i>
                        </a>

                    </div>
                    ' : '';

                    return $actionBtn;
                })
                ->addColumn('active', function ($data) {
                    //icon-checkbox-checked

                    if ($data->id != 0 && auth()->user()->can('managment-countries') ) {
                        $check_icon = $data->is_active_market == 0 ? "ph ph-square" : "ph ph-check-square";
                        $active_btn = '<a id="activate_' . $data->id . '" href="#" class="activate-btn list-icons-item text-primary"><i class="' . $check_icon . '"></i></a>';
                        return $active_btn;
                    } else {
                        return "-";
                    }
                })

                ->rawColumns(['image', 'is_famous', 'active', 'actions'])
                ->make(true);
        }

        return view('market.countries.index', ['page_name' => $page_name]);
    }

    public function updateCountryPrice(Request $request,$country_id)
    {
        $country = Country::findOrFail($country_id);
        $country->price = $request->price;
        $country->save();

        return response()->json(["success" => true,"message" => trans('dashboard.edit_message')]);
    }

    public function activate_country($id)
    {
        if (!auth()->user()->can('edit-country')) abort(403);

        $country = Country::findOrFail($id);

        $country->activateMarketCountry();
        $country->save();

        return response()->json(["success" => true, "active" => $country->is_active_market, "message" => trans('dashboard.edit_message')]);
    }


    public function cities(Request $request, $id)
    {
        $page_name = trans('dashboard.cities');
        $country = Country::findOrFail($id);

        if ($request->ajax()) {

            $data = City::where('country_id', $id)->get();

            return DataTables::of($data)
                ->editColumn('name', function ($data) {
                    return $data->name;
                })
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    // auth()->user()->can('delete-category')
                    $edit_btn = auth()->user() ? '<a href="' . route('admin.market.city.edit', ["id" => $data->id]) . '" class="dropdown-item">
                           <i class="ph ph-pencil-line me-2"></i>
                           ' . trans('dashboard.edit') . '
                           </a>' : '';

                    $delete_btn = auth()->user() ?  '
                            <a id="alert_' . $data->id . '" href="#" class="dropdown-item delete-btn">
                            <i class="ph ph-trash"></i>
                            ' . trans('dashboard.delete') . '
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
                    if ($data->id != 0) {
                        $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                        $active_btn = '<a id="activate_' . $data->id . '" href="#" class="activate-btn list-icons-item text-primary"><i class="' . $check_icon . '"></i></a>';
                        return $active_btn;
                    } else {
                        return "-";
                    }
                })

                ->rawColumns(['action', 'active'])
                ->make(true);
        }

        return view('market.cities.all', ['page_name' => $page_name, 'country' => $country]);
    }


    public function areas(Request $request, $city_id)
    {
        $page_name = trans('dashboard.areas');
        $city = City::findOrFail($city_id);

        if ($request->ajax()) {

            $data = Area::where('city_id', $city->id)->get();

            return DataTables::of($data)
                ->editColumn('name', function ($data) {
                    return $data->name;
                })
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    // auth()->user()->can('delete-category')
                    $edit_btn = auth()->user()->can('edit-city') ?  '<a href="' . route('master.area.edit', ["id" => $data->id]) . '" class="dropdown-item">
                        <i class="ph ph-pencil-line me-2"></i>
                        ' . trans('dashboard.edit') . '
                        </a>' : '';

                    $delete_btn = auth()->user()->can('delete-city') ? '
                        <a id="alert_' . $data->id . '" href="#" class="dropdown-item delete-btn">
                        <i class="ph ph-trash"></i>
                        ' . trans('dashboard.delete') . '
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
                    if (auth()->user()->can('edit-city')) {
                        if ($data->id != 0) {
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = '<a id="activate_' . $data->id . '" href="#" class="activate-btn list-icons-item text-primary"><i class="' . $check_icon . '"></i></a>';
                            return $active_btn;
                        } else {
                            return "-";
                        }
                    } else {
                        return "-";
                    }
                })

                ->rawColumns(['action', 'active'])
                ->make(true);
        }

        return view('master.areas.index', ['page_name' => $page_name, 'city' => $city]);
    }

    public function create($id)
    {
        $page_name = trans('dashboard.add-city');
        $country = Country::findOrFail($id);
        return view('market.cities.create', ['page_name' => $page_name, 'country' => $country]);
    }

    public function edit($city_id)
    {
        $page_name = trans('dashboard.edit-city');
        $city = City::findOrFail($city_id);
        return view('market.cities.edit', ['city' => $city, 'page_name' => $page_name]);
    }

    public function activate_city($id)
    {
        $city = City::findOrFail($id);

        $city->activateCity();
        $city->save();

        return response()->json(["success" => true, "active" => $city->is_active, "message" => trans('dashboard.edit_message')]);
    }

    public function activate_area($id)
    {
        $area = Area::findOrFail($id);

        $area->activateArea();
        $area->save();

        return response()->json(["success" => true, "active" => $area->is_active, "message" => trans('dashboard.edit_message')]);
    }

    public function store(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        $validate = $request->validate([
            'name_en' => 'required',
            'name_ar' => 'required',
            'price' => 'required',
        ]);

        $city = City::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'country_id' =>  $country->id,
            'price' => $request->price,
        ]);

        return redirect()->route('admin.market.cities', ["id" => $country->id])->with('success', trans('dashboard.create_message'));
    }

    public function update(Request $request, $city)
    {
        $city = City::findOrFail($city);

        $validate = $request->validate([
            'name_en' => 'required',
            'name_ar' => 'required',
            'price' => 'required',
        ]);

        $city->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'price' => $request->price,
        ]);

        return redirect()->route('admin.market.cities', ["id" => $city->country_id])->with('success', trans('dashboard.edit_message'));
    }


    public function createArea($id)
    {
        $page_name = trans('dashboard.create-area');
        $city = City::findOrFail($id);
        return view('master.areas.create', ["page_name" => $page_name, "city" => $city]);
    }

    public function storeArea(Request $request, $id)
    {


        $city = City::findOrFail($id);

        $validate = $request->validate([
            'name_en' => 'required',
            'name_ar' => 'required',
        ]);

        $area = Area::create([
            "name" => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            "city_id" => $city->id,
        ]);



        return redirect()->route('master.area.all', ["id" => $city->id])->with(["success" => trans('dashboard.create_message')]);
    }

    public function editArea($area)
    {
        $area = Area::findOrFail($area);
        $page_name = trans('dashboard.edit-area');
        return view('master.areas.edit', ["page_name" => $page_name, "area" => $area]);
    }

    public function updateArea(Request $request, $id)
    {
        $area = Area::findOrFail($id);

        $validate = $request->validate([
            'name_en' => 'required',
            'name_ar' => 'required',
        ]);

        $area->update([
            "name" => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
        ]);

        return redirect()->route('master.area.all', ["id" => $area->city->id])->with(["success" => trans('dashboard.edit_message')]);
    }

    public function destroyCity($city_id)
    {
        $city = City::findOrFail($city_id);
        $city->delete();
        return response()->json(['success' => true, 'message' => trans('dashboard.delete_message')]);
    }

    public function destroyArea($area_id)
    {
        $area = Area::findOrFail($area_id);
        $area->delete();
        return response()->json(['success' => true, 'message' => trans('dashboard.delete_message')]);
    }
}

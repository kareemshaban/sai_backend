<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Market\Day;
use App\Models\Market\Market;
use App\Models\Market\MarketOpenTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class MarketController extends Controller
{
    //
    public function updateInfo(Request $request)
    {
        $market = Market::where('slug',"sai-market")->first();

        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'market_cover' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        if ($market) {
            $market->slug = $request->slug;
            $market->lat = $request->lat;
            $market->lng = $request->lng;
            $market->description = [
                "ar" => $request->description_ar,
                "en" => $request->description_en
            ];
            $market->address = [
                "ar" => $request->address_ar,
                "en" =>$request->address_en,
            ];

            if($request->has('preparation_time_from') && $request->has('preparation_time_to')){
                $market->preparation_time_range	 = [
                    "from" => $request->preparation_time_from,
                    "to" => $request->preparation_time_to,
                ];
            }

            if($request->has('payment_types'))
            {
                $market->payment_type = $request->payment_types;
            }

            if($request->has('delivery_types'))
            {
                $market->delivery_type = $request->delivery_types;
            }


            if ($request->hasFile('logo')) {
                $image = $request->file('logo');
                $image_name = $image->hashName();
                $file_name = 'markets/' . date("Y") . '/' . date("m") . '/' . $image_name;
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($image));
                $market->logo = $file_name;
            }

            if ($request->hasFile('market_cover')) {
                $image = $request->file('market_cover');
                $image_name = $image->hashName();
                $file_name = 'markets/' . date("Y") . '/' . date("m") . '/' . $image_name;
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($image));
                $market->market_cover = $file_name;
            }

            $market->save();

            return redirect()->route('admin.market.profile')->with('success', trans('market.edit_message'));
        } else {
            return redirect()->back()->with(['fail' => trans('market.not_found')]);
        }
    }

    public function updateContactsInfo(Request $request)
    {
        $market = Market::where('slug',"sai-market")->first();

        $request->validate([
            'contact_phone' => "required|unique:markets,id," . $market->id,
            'contact_email' => "required|email|unique:markets,id," . $market->id,
        ]);

        if ($market) {

            $market->contact_email = $request->contact_email;
            $market->contact_phone = $request->contact_phone;
            $market->facebook = $request->facebook;
            $market->youtube = $request->youtube;
            $market->twitter = $request->twitter;
            $market->instagram = $request->instagram;

            $market->save();

            return redirect()->route('admin.market.profile')->with('success', trans('market.edit_message'));
        } else {
            return redirect()->back()->with(['fail' => trans('market.not_found')]);
        }
    }

    public function workingTime()
    {
        // dd(Carbon::now()->addDays(3)->dayOfWeek);

        // dd(
        //     Carbon::createFromFormat('g:i A','10:54 AM')->format('H:i:s')
        // );
        $market = Market::where('slug',"sai-market")->first();
        $days = Day::all();
        $hours = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];
        $minutes = [
            '00', '01', '02', '03', '04', '05', '06', '07', '08', '09', '10',
            '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24',
            '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37',
            '38', '39', '40', '41', '42', '43', '44', '45', '46', '47', '48', '49', '50',
            '51', '52', '53', '54', '55', '56', '57', '58', '59'
        ];


        $page_name = trans('market.open_times');


        return view('market.working-times.index', [
            "days" => $days,
            "hours" => $hours,
            "minutes" => $minutes,
            "page_name" => $page_name
        ]);
    }

    public function updateWorkingDayTime(Request $request)
    {
        $market = Market::where('slug',"sai-market")->first();

        $validator = Validator::make($request->all(), [
            'day_id' => 'required|numeric',
            'open_time' => 'required',
            'close_time' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(["message" => "validation error", "success" => false]);
        }

        $open_time = Carbon::parse($request->open_time)->format('H:i:s');
        $close_time = Carbon::parse($request->close_time)->format('H:i:s');

        $old_working_time = MarketOpenTime::where("market_id", $market->id)
            ->where("day_id", $request->day_id)
            ->first();

        if($request->close_day == "true")
        {

            if($old_working_time)
            {
                $old_working_time->delete();
            }
        }

        if($request->close_day == "false"){

            if ($old_working_time) {

                $old_working_time->from_time = $open_time;
                $old_working_time->to_time = $close_time;
                $old_working_time->save();
            } else {

                $working_time = new MarketOpenTime();
                $working_time->day_id = $request->day_id;
                $working_time->market_id = $market->id;
                $working_time->from_time = $open_time;
                $working_time->to_time = $close_time;
                $working_time->save();
            }
        }

        return response()->json(["message" => trans('market.edit_message'), "success" => true]);
    }
}

<?php

namespace App\Http\Controllers\Market\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AddressRequest;
use App\Http\Resources\CountryResource;
use App\Http\Resources\Market\Api\AddressResource;
use App\Http\Resources\Market\Api\AreaResource;
use App\Http\Resources\Market\Api\CityResource;
use App\Models\Country;
use App\Models\Market\Address;
use App\Models\Market\Area;
use App\Models\Market\City;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
{
    //
    public function getCountries()
    {
        $time_in_minutes = 5 * 60;
        $cache_key = "countries";

        $countries = Country::where("is_active_market",1);
        return Cache::remember($cache_key, $time_in_minutes, function () use ($countries) {
            return parent::sendMarketResponse(true,"country list", CountryResource::collection($countries->get()));
        });
    }

    //?managment order address
    public function addAddress(AddressRequest $request)
    {

        //add user address
        $address = new Address();
        $address->full_name = $request->full_name;
        $address->country_id = $request->country_id;
        $address->street = $request->street;
        $address->street_mark = $request->street_mark;
        $address->phone = $request->phone;
        $address->optional_phone = $request->optional_phone;
        $address->is_default = $request->is_default;
      

        $address->user_id = Auth::user()->id;

        if($request->is_default == 1){
            $addresses = Address::where('user_id',Auth::user()->id)->update([
                "is_default" => 0,
            ]);
        }

        $address->save();

        return parent::sendMarketResponse(true,trans('api.address_add_successfully'), AddressResource::make($address));
    }

    public function getMyAddresses()
    {
        $addresses = Address::where('user_id',Auth::user()->id)->get();
        return parent::sendMarketResponse(true,"addresses list", AddressResource::collection($addresses));
    }

    public function deleteAddress($id)
    {
        $address = Address::where("id",$id)->where("user_id",Auth::user()->id)->first();
        if($address){
            $address->delete();
            return parent::sendMarketResponse(true,trans('api.address_delete_successfully'), null);
        }
        return parent::sendMarketResponse(false,trans('api.address_not_found'), null,422);
    }

    public function editAddress($id)
    {
        $address = Address::where("id",$id)->where("user_id",Auth::user()->id)->first();
        if($address){
            return parent::sendMarketResponse(true,"address info", new AddressResource($address));
        }
        return parent::sendMarketResponse(false,trans('api.address_not_found'), null,422);
    }

    public function updateAddress(AddressRequest $request,$id)
    {
        $address = Address::where("id",$id)->where("user_id",Auth::user()->id)->first();

        if($address){

            $address->full_name = $request->full_name;
            $address->country_id = $request->country_id;
            $address->street = $request->street;
            $address->street_mark = $request->street_mark;
            $address->phone = $request->phone;
            $address->optional_phone = $request->optional_phone;
            $address->is_default = $request->is_default;

                
            if($request->is_default == 1){
                $addresses = Address::where('user_id',Auth::user()->id)->update([
                    "is_default" => 0,
                ]);
            }

            $address->save();

            return parent::sendMarketResponse(true,trans('api.address_update_successfully'), AddressResource::make($address));

        }

        return parent::sendMarketResponse(false,trans('api.address_not_found'), null,422);
    }



}

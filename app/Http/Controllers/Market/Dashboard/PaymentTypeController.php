<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Market\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{

    function __construct()
    {
        $this->middleware(['permission:list-payment'], ['only' => ['index','show']]);
        $this->middleware(['permission:edit-payment'], ['only' => ['edit','set_statue']]);
    }

    public function index()
    {
        $page_name = trans('dashboard.payment_types');
        $payment_types = PaymentType::all();
        return view('master.payments_type.index',['payment_types'=>$payment_types,'page_name'=>$page_name]);
    }

    public function set_statue($id){

        $paymentType = PaymentType::findOrFail($id);

        if($paymentType->is_active == 1){
            $paymentType->is_active = 0;
        }
        else{
            $paymentType->is_active = 1;
        }

        $paymentType->save();

        return redirect()->route('master.payment.types')->with('success',trans('dashboard.edit_message'));
    }

    public function edit($id)
    {
        $paymentType = PaymentType::findOrFail($id);
        $page_name = trans("dashboard.edit-payments");
        return view('master.payments_type.edit',['paymentType'=>$paymentType,'page_name'=>$page_name]);
    }

    public function update(Request $request,$id){

            $paymentType = PaymentType::findOrFail($id);

            if ($request->hasFile('category_image')) {

                $img_path = uploadImage('payments/', $request->file('category_image'));
                $paymentType->icon = $img_path;
            }
            $description = [
                'ar' => $request->description_ar,
                'en' => $request->description_en,
            ];

            $paymentType->description = $description;
            $paymentType->save();

            return redirect()->route('master.payment.types')->with('success',trans('dashboard.edit_message'));
    }


}

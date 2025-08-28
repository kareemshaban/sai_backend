<?php

namespace App\Http\Controllers\Dashboard;
use App\Models\ShippingUnit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ShippingUnitController extends Controller
{
    //
    public function index(Request $request)
    {
        if(!auth()->user()->can('list-unit'))abort(403);

            if ($request->ajax()) {

                $data = ShippingUnit::latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    
                    ->editColumn('gold_value', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important">'.$data->gold_value.'</span>';
                    })
                    
                    ->editColumn('unit_value', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important">'.$data->unit_value.'</span>';
                    })
                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-unit') ? '<a href="'.route('admin.unit.edit',["id"=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = auth()->user()->can('delete-unit') ? '
                            <a id="alert_'.$data->id.'" href="#" class="dropdown-item delete-btn">
                            <i class="ph ph-trash"></i>
                            '.trans('dashboard.delete').'
                            </a>' : '';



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
                            $active_btn = auth()->user()->can('edit-unit') ? '<a href="'.route('admin.activate.unit',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    ->rawColumns(['action','gold_value','unit_value','active'])
                    ->make(true);
            }

            return view('units.index',["page_name"=>trans('dashboard.units')]);
    }
    
    public function activate_unit($id)
    {
        if(!auth()->user()->can('edit-unit'))abort(403);

        $unit = ShippingUnit::findOrFail($id);

        $unit->activateUnit();
        $unit->save();

        return  redirect()->route('admin.units')->with('success',trans('dashboard.edit_message'));

    }


    public function create()
    {
        if(!auth()->user()->can('add-unit'))abort(403);
        $page_name = trans('dashboard.add-unit');
        return view('units.create',['page_name'=>$page_name]);
    }

    public function store(Request $request)
    {
       // if(!auth()->user()->can('add-tag'))abort(403);
        if(!auth()->user()->can('add-unit'))abort(403);
        $validate = $request->validate([
            'gold_value' => 'required|min:0',
            'unit_value' => 'required|min:0',
        ]);

        $unit = ShippingUnit::create([
            'gold_value' => $request->gold_value,
            'unit_value' => $request->unit_value,
        ]);

        return redirect()->route('admin.units')->with('success',trans('dashboard.create_message'));
    }
    
    public function edit($id)
    {
         if(!auth()->user()->can('edit-unit'))abort(403);
         
        $unit = ShippingUnit::findOrFail($id);

        $page_name = trans("dashboard.edit-unit");

        return view('units.edit',['page_name'=>$page_name,'unit'=>$unit]);
    }

    public function update(Request $request,$id)
    {
        if(!auth()->user()->can('edit-unit'))abort(403);

        $unit = ShippingUnit::findOrFail($id);

        $validate = $request->validate([
            'gold_value' => 'required|min:0',
            'unit_value' => 'required|min:0',
        ]);



        $unit->update([
            'gold_value' => $request->gold_value,
            'unit_value' => $request->unit_value,
        ]);

        return redirect()->route('admin.units')->with('success',trans('dashboard.edit_message'));
    }


}

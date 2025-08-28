<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ReplacementCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class ReplacementCodeController extends Controller
{
    //
    public function index(Request $request)
      {
            if(!auth()->user()->can('list-code'))abort(403);

            if ($request->ajax()) {

                $data = ReplacementCode::latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('code', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important" >'.$data->code.'</span>';
                    })

                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-tag') ? '<a href="'.route("admin.replacement.codes.edit",["id"=>$data->id]) .'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = auth()->user()->can('delete-tag') ? '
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
                    ->editColumn('expired_at',function($data){

                        if(Carbon::parse($data->expired_at) >= Carbon::now())
                            {
                                return '<span class="badge bg-info" style="background-color:#557DB6!important" >'.trans('dashboard.active').'</span>';
                            }
                            else{
                                return '<span class="badge bg-danger" style="background-color:#cf4888!important" >'.trans('dashboard.inactive').'</span>';
        
                            }
        
                    })
                    ->rawColumns(['action','code','name','expired_at'])
                    ->make(true);
            }

            return view('replacement-codes.index',["page_name"=>trans('dashboard.replacement-codes')]);
    }
    
    
    public function create()
    {
        if(!auth()->user()->can('add-code'))abort(403);
        $page_name = trans('dashboard.add-code');
        return view('replacement-codes.create',['page_name'=>$page_name]);
    }

    public function edit($id)
    {
        if(!auth()->user()->can('edit-code'))abort(403);
        $page_name = trans('dashboard.edit-code');
        $code = ReplacementCode::findOrFail($id);
        return view('replacement-codes.edit',['code'=>$code,'page_name'=>$page_name]);
    }

    public function store(Request $request)
    {
        if(!auth()->user()->can('add-code'))abort(403);
        
        $validate = $request->validate([
            'code' => 'required|min:0|unique:replacement_codes,code',
            'gold_value' => 'required',
            'expired_at' => ['required','date_format:Y-m-d','after_or_equal:' . date('Y-m-d')],
        ]);

        $code = ReplacementCode::create([
            'code' => $request->code,
            'gold_value' => $request->gold_value,
            'expired_at' => $request->expired_at,
        ]);

        return redirect()->route('admin.replacement.codes')->with('success',trans('dashboard.create_message'));
    }

    public function update(Request $request,$id)
    {
        if(!auth()->user()->can('edit-code'))abort(403);
        $code = ReplacementCode::findOrFail($id);
   

        $validate = $request->validate([
            'code' => 'required|min:0|unique:replacement_codes,code,'.$id,
            'gold_value' => 'required',
            'expired_at' => ['required','date_format:Y-m-d','after_or_equal:' . date('Y-m-d')],
        ]);


        $code->update([
            'code' => $request->code,
            'gold_value' => $request->gold_value,
            'expired_at' => $request->expired_at,
        ]);

        return redirect()->route('admin.replacement.codes')->with('success',trans('dashboard.edit_message'));
    }

    public function destroy(Request $request,$id)
    {
        if(!auth()->user()->can('delete-code'))abort(403);
        $code = ReplacementCode::findOrFail($id);
        
        if($code->delete()){
        
          return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]); 
        
        }
        else{
            
          return response()->json(['success' => false,'message'=>trans('dashboard.delete_faild')]);       
        }
    }
    
    
}

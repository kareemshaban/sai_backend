<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pereference;
use App\Models\PereferenceOption;
use App\Models\UserPereference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;


class PereferenceController extends Controller
{
    //

    public function index(Request $request)
    {
           if(!auth()->user()->can('list-pereference'))abort(403);

            if ($request->ajax()) {

                $data = Pereference::latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple">'.$data->name.'</span>';
                    })
                    
                    ->addColumn('subcategories' , function($data){
                       return '<a href="'.route('admin.options',["id"=>$data->id]).'"><i class="ph-gear me-3"></i></a>';
                    })
                    
                    ->editColumn('pereference_icon', function ($data) {
                        
                        
                        return auth()->user()->can('edit-pereference') ? '<div class="d-flex align-items-center">
                                    <a href="#" class="mr-3">
                                        <img src="'.$data->pereference_icon.'" width="32" height="32" alt="">
                                    </a>
                         </div>' : '';
                    })

                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-pereference') ? '<a href="'.route('admin.edit.pereference',["id"=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = auth()->user()->can('delete-pereference') ? '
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
                   
                    ->rawColumns(['action','name','pereference_icon','subcategories'])
                    ->make(true);
            }

            return view('pereferences.index',["page_name"=>trans('dashboard.pereferences')]);
    }
    
    public function options(Request $request,$p_id)
    {
         if(!auth()->user()->can('edit-pereference'))abort(403);

            $pereference = Pereference::find($p_id);
            $data = PereferenceOption::where('pereference_id',$p_id)->get();
                
            if ($request->ajax()) {
                
                return DataTables::of($data)
                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('option_name', function ($data) {
                        return '<span class="badge bg-purple">'.$data->option_name.'</span>';
                    })
                    
                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-pereference') ? '<a href="'.route('admin.edit.option',["id"=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $delete_btn = auth()->user()->can('delete-pereference') ? '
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
                   
                    ->rawColumns(['action','option_name'])
                    ->make(true);
            }

            return view('pereferences.options',["page_name"=>trans('dashboard.pereference_options'),'pereference'=>$pereference]);
    }
    
    public function create()
    {
        if(!auth()->user()->can('add-pereference'))abort(403);

        $page_name = trans('dashboard.add-pereference');
        return view('pereferences.create',['page_name'=>$page_name]);
    }
    
    public function create_option($p_id)
    {
         if(!auth()->user()->can('add-pereference'))abort(403);
         $pereference = Pereference::find($p_id);
         $page_name = trans('dashboard.create_option');
         return view('pereferences.create-option',['page_name'=>$page_name,'pereference'=>$pereference]);
    }
    
    public function store_option(Request $request,$p_id)
    {
        if(!auth()->user()->can('add-pereference'))abort(403);
        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:pereferences,name->en',
            'name_ar' => 'required|min:2|max:150|unique:pereferences,name->ar',
        ]);
        
        $pereference = Pereference::find($p_id);
        
        $option = PereferenceOption::create([
            "option_name" => [
               "ar" => $request->name_ar,
               "en" => $request->name_en
            ],
            "pereference_id" => $pereference->id,
        ]);
        
        return redirect()->route('admin.options',["id"=>$pereference->id])->with('success',trans('dashboard.create_message'));
    }
    
    
    public function edit_option($op_id)
    {
        if(!auth()->user()->can('edit-pereference'))abort(403);
        
        $option = PereferenceOption::find($op_id);
        $page_name = trans('dashboard.edit_option');
        
        return view('pereferences.edit-option',['page_name'=>$page_name,'option'=>$option]);
    }
    
    public function update_option(Request $request,$op_id)
    {
       if(!auth()->user()->can('edit-pereference'))abort(403);
       
        $option = PereferenceOption::find($op_id); 
        $page_name = trans('dashboard.edit_option');
        
        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:pereferences,name->en',
            'name_ar' => 'required|min:2|max:150|unique:pereferences,name->ar',
        ]);
        
        $option->update([
          'option_name' => [
             'en' => $request->name_en,
             'ar'  => $request->name_ar
           ],    
        ]);
        
       return redirect()->route('admin.options',["id"=>$option->pereference_id])->with('success',trans('dashboard.edit_message'));
    }
    

    public function store(Request $request)
    {
        // if(!auth()->user()->can('add-tag'))abort(403);
        
         if(!auth()->user()->can('add-pereference'))abort(403);

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:pereferences,name->en',
            'name_ar' => 'required|min:2|max:150|unique:pereferences,name->ar',
            'image' => 'required|mimes:png,jpg,jpeg|max:2000000',
        ]);

        $web_img_path = null;

        if ($request->hasFile('image')) {

            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'pereferences/'.date("Y").'/'.date("m").'/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $web_img_path = $file_name;
        }

        $pereference = Pereference::create([
            
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            
            'pereference_icon' => $web_img_path,
        ]);
        

    
        return redirect()->route('admin.pereferences')->with('success',trans('dashboard.create_message'));
    }

    public function edit($id)
    {
         if(!auth()->user()->can('edit-pereference'))abort(403);
         
        $pereference = Pereference::findOrFail($id);

        $page_name = trans("dashboard.edit-pereference");

        return view('pereferences.edit',['page_name'=>$page_name,'pereference'=>$pereference]);
    }

    public function update(Request $request,$id)
    {
        // if(!auth()->user()->can('edit-tag'))abort(403);
         if(!auth()->user()->can('edit-pereference'))abort(403);

       $pereference = Pereference::findOrFail($id);

        $validate = $request->validate([

            'name_en' => 'required|min:2|max:150|unique:pereferences,name->en,'.$id,
            'name_ar' => 'required|min:2|max:150|unique:pereferences,name->ar,'.$id,
            'image' => 'required|mimes:png,jpg,jpeg|max:2000000',

        ]);

        $web_img_path = null;

        if ($request->hasFile('image')) {

            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'pereferences/'.date("Y").'/'.date("m").'/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $web_img_path = $file_name;
        }

        $pereference->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'pereference_icon' => $web_img_path,
        ]);

        return redirect()->route('admin.pereferences')->with('success',trans('dashboard.edit_message'));
    }
    
    public function destroy($id){

        // if(!auth()->user()->can('delete-gift'))abort(403);
        
         if(!auth()->user()->can('delete-pereference'))abort(403);

        $pereference = Pereference::findOrFail($id);
        
         if($pereference->pereference_options->count() == 0){
             
            $pereference->delete();
            return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);
         }
         
         else{
               return response()->json(['success' => false ,'message'=>"cannot delete this pereference"]);
         }
       
    }
    
    
    public function destroy_option($id)
    {
         if(!auth()->user()->can('delete-pereference'))abort(403);
         
        $option  = PereferenceOption::findOrFail($id);
        
        $user_options = UserPereference::where('pereference_option_id',$option->id)->get();
       
        if($user_options->count() > 0)
        {
             return response()->json(['success' => false ,'message'=>"cannot delete this option"]);
        }
        else{
            
            $option->delete();
            return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);
        }
        
    }
}
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;



class CountryController extends Controller
{
    //
    public function index(Request $request)
    {
        if(!auth()->user()->can('list-country'))abort(403);

        $page_name = trans('dashboard.countries');

        if ($request->ajax()) {

            $data = Country::get();

            return DataTables::of($data)
                ->editColumn('name', function ($data) {
                    return $data->name;
                })
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('image', function ($data) {
                    return
                    '<div class="d-flex align-items-center">
                        <a href="#" class="mr-3">
                            <img src="'.$data->image.'" width="32" height="32" alt="">
                        </a>
                    </div>';
                })

                ->addIndexColumn()
                    ->addColumn('action', function($data){

                        // auth()->user()->can('delete-category')
                        $edit_btn = auth()->user()->can('edit-country') ? '<a href="'.route('admin.countries.edit',["country"=>$data->id]).'" class="dropdown-item">
                        <i class="ph ph-pencil-line me-2"></i>
                        '.trans('dashboard.edit').'
                        </a>' : '';

                        $delete_btn = auth()->user()->can('delete-country') ? '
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
                        $active_btn = auth()->user()->can('edit-country') ? '<a href="'.route('admin.active.country',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                        return $active_btn;
                    }else{
                        return "-";
                    }
                })
                ->editColumn('is_famous',function($data){
                    if($data->id != 0){
                        $check_icon = $data->is_famous == 0 ? "ph ph-square" : "ph ph-check-square";
                        $active_btn = auth()->user()->can('edit-country') ? '<a href="'.route('admin.famous.country',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                        return $active_btn;
                    }else{
                        return "-";
                    }
                })

                ->rawColumns(['action','image','is_famous','countries','active'])
                ->make(true);
        }

        return view('countries.index',['page_name'=>$page_name]);
    }

    public function activate_country($id)
    {
        if(!auth()->user()->can('edit-country'))abort(403);

        $country = Country::findOrFail($id);

        $country->activateCountry();
        $country->save();

        return  redirect()->route('admin.countries.index')->with('success',trans('dashboard.edit_message'));

    }

    public function famous_country($id)
    {
        if(!auth()->user()->can('edit-country'))abort(403);

        $country = Country::findOrFail($id);

        $country->famouseCountry();
        $country->save();

        return  redirect()->route('admin.countries.index')->with('success',trans('dashboard.edit_message'));

    }


    public function create()
    {
        if(!auth()->user()->can('add-country'))abort(403);

        $page_name = trans('dashboard.add-country');
        return view('countries.create',['page_name'=>$page_name]);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        if(!auth()->user()->can('add-country'))abort(403);

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
            'image' => 'required|mimes:png,jpg,jpeg|max:2000000',
        ]);

        $image_path = null;

        if ($request->hasFile('image')) {
            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'flags/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $image_path = $file_name;
        }

        $country = Country::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
            'image' => $image_path,
        ]);

        return redirect()->route('admin.countries.index')->with('success',trans('dashboard.create_message'));
    }

    public function edit($id)
    {
        if(!auth()->user()->can('edit-country'))abort(403);
        
        $country = Country::findOrFail($id);

        $page_name = trans("dashboard.edit_country");

        return view('countries.edit',['page_name'=>$page_name,'country'=>$country]);
    }

    public function update(Request $request,$id)
    {
        if(!auth()->user()->can('edit-country'))abort(403);

        $country = Country::findOrFail($id);

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
            'image' => 'image|mimes:png,jpg,jpeg,gif,svg|max:2000000'
        ]);

        if ($request->hasFile('image')) {
            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'flags/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $image_path = $file_name;
        }
        else{
            $image_path = $country->flag;
        }

        $country->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
            'image' =>$image_path,
        ]);

        return redirect()->route('admin.countries.index')->with('success',trans('dashboard.edit_message'));
    }

    public function destroy($id){
        
        if(!auth()->user()->can('delete-country'))abort(403);

        $country = Country::findOrFail($id);

        if($country->delete())
        {
            return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);

        }
    }


}

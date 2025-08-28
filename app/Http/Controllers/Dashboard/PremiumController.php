<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\PremiumCategory;
use App\Models\PremiumCategoryPrivileges;
use App\Models\PremiumPrivileges;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;

class PremiumController extends Controller
{
    //


    public function editPrivilege($id)
    {
        if(!auth()->user()->can('edit-premium'))abort(403);

        $privilege  = PremiumPrivileges::where('id',$id)->first();

        $page_name = trans('dashboard.edit-privilege');

        return view('yalla.premium-privilege-edit',["page_name"=>$page_name,"privilege"=>$privilege]);
    }

    public function updatePrivilege(Request $request,$id)
    {
        if(!auth()->user()->can('edit-premium'))abort(403);

        $privilege  = PremiumPrivileges::where('id',$id)->first();

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:premium_categories,name->en,'.$id,
            'name_ar' => 'required|min:2|max:150|unique:premium_categories,name->ar,'.$id,
            'sort_order' => 'required',
            'icon' => 'mimes:png,jpg,jpeg,gif,webp|max:2000000',
        ]);


        $web_img_path = null;

        if ($request->has('icon')) {

            if(is_file($request->icon)){

                $web_img = $request->file('icon');
                $web_img_name = $request->icon->hashName();
                $file_name = 'Privileges/'.$web_img_name;
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($web_img));
                $web_img_path = $file_name;
            }else{
                $web_img_path = 'Privileges/'.basename($privilege->icon);
            }
        }
        else{
            $web_img_path = 'Privileges/'.basename($privilege->icon);
        }


        $privilege->update([
            "name" => [
                "en" => $request->name_en,
                "ar" => $request->name_ar
            ],
            "icon" => $web_img_path,
            "sort_order" => $request->sort_order,
        ]);

        return redirect()->route('admin.premium.privileges')->with('success',trans('dashboard.edit_message'));

    }
    

    public function categories(Request $request)
    {
           if(!auth()->user()->can('edit-premium'))abort(403);

            if ($request->ajax()) {

                $data = PremiumCategory::latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important">'.'#'.$data->name.'</span>';
                    })
                   ->editColumn('badge',function($data){
                     return '<div class="d-flex align-items-center">
                                                        <a href="#" class="mr-3">
                                                            <img src="'.$data->badge.'" width="32" height="32" alt="">
                                                        </a>
                                                    </div>';
                   })
                    ->addIndexColumn()

                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-premium') ? '<a href="'.route('admin.edit.premium.category',["id"=>$data->id]).'" class="dropdown-item">
                            <i class="ph ph-pencil-line me-2"></i>
                            '.trans('dashboard.edit').'
                            </a>' : '';

                            $actionBtn = '<div class="d-inline-flex">
                                <div class="dropdown">
                                    <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ph-list"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" style="">'

                                    .$edit_btn.

                                    '</div>
                                </div>
                            </div>';

                        return $actionBtn;
                    })
                    ->addColumn('privileges',function($data){
                         return '
                         <a href="'.route('admin.premium.category.privilges',["id"=>$data->id]).'" class="text-body">
                            <span class="badge bg-purple rounded-pill">'.$data->privileges->count().'</span>
                         </a>
                         ';
                    })
                    ->editColumn('is_active',function($data){
                        //icon-checkbox-checked
                        if($data->id != 0){
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.premium.category',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    ->rawColumns(['action','privileges','badge','name','is_active'])
                    ->make(true);
            }

            return view('yalla.categories-list',["page_name"=>trans('dashboard.premium-categories')]);
    }



    public function categoryPrivileges(Request $request,$category_id)
    {
        if(!auth()->user()->can('edit-premium'))abort(403);

            $category = PremiumCategory::find($category_id);

            $data = PremiumCategoryPrivileges::where('premium_category_id',$category_id)->get();

            if ($request->ajax()) {

                return DataTables::of($data)
                    ->editColumn('created_at', function ($data) {
                        return $data->premium_privilege->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple">'.$data->premium_privilege->name.'</span>';
                    })

                    ->editColumn('icon',function($data){

                         $element = '-';

                        if($data->premium_privilege->id == '3' )
                        {
                            $element = '<div class="sp-preview" style="display: flex;
                            margin-left: 35%;"><div class="sp-preview-inner" style="background-color: '.$data->value.';"></div></div>';
                        }
                        else if($data->premium_privilege->id == '5' || $data->premium_privilege->id == '16' || $data->premium_privilege->id == '17')
                        {
                            $element = '
                            <a href="" class="mr-3">
                                <img src="'.$data->file.'" width="35" height="32" alt="">
                            </a>
                            ';
                        }
                        else if($data->premium_privilege->id == '6')
                        {
                            $element = '
                            <span class="badge bg-purple">'.$data->value.'</span>
                            ';
                        }
                        else if($data->premium_privilege->id == '4' || $data->premium_privilege->id == '11' || $data->premium_privilege->id == 10)
                        {
                            $element = '
                            <span class="badge bg-purple">'.__('dashboard.yes').'</span>
                            ';
                        }
                        else{
                            $element = '<span class="badge bg-purple">svga file</span>';
                        }  
                       
  
                        return $element;
                    })

                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                     return   $edit_btn = '<a href="'.route('admin.edit.privilge',["category_id"=>$data->premium_category_id,"privilege_id"=>$data->premium_privilege_id]).'" class="text-body">
                        <i class="ph-gear"></i>
                        </a>';

                    })

                    ->rawColumns(['action','name','icon'])
                    ->make(true);
            }

            return view('yalla.category-privileges-list',["page_name"=>trans('dashboard.privileges'),"category"=>$category]);
    }


    public function privilegesList(Request $request)
    {

        if(!auth()->user()->can('edit-premium'))abort(403);

        if ($request->ajax()) {

            $data = PremiumPrivileges::latest()->get();

            return DataTables::of($data)

                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->editColumn('name', function ($data) {
                    return '<span class="badge bg-purple" style="background-color:#557DB6!important">'.'#'.$data->name.'</span>';
                })
            ->editColumn('icon',function($data){
                return '<div class="d-flex align-items-center">
                                                    <a href="#" class="mr-3">
                                                        <img src="'.$data->icon.'" width="32" height="32" alt="">
                                                    </a>
                                                </div>';
            })
                ->addIndexColumn()
                ->editColumn('is_active',function($data){
                    //icon-checkbox-checked
                    if($data->id != 0){
                        $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                        $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.premium.privilege',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                        return $active_btn;
                    }else{
                        return "-";
                    }
                })
                ->addColumn('action',function($data){
                    return  auth()->user()->can('edit-premium') ? '
                    <a href="'.route('admin.edit.premium.privilge',["id"=>$data->id]).'" class="text-body">
                        <i class="ph-gear"></i>
                    </a>
                    ' : '-';
                })
                ->rawColumns(['icon','name','is_active','action'])
                ->make(true);
        }

        return view('yalla.privileges-list',["page_name"=>trans('dashboard.premium-privileges')]);
    }


    public function editCategory($id)
    {
        if(!auth()->user()->can('edit-premium'))abort(403);

        $category = PremiumCategory::find($id);
        $p_arr = PremiumCategoryPrivileges::where('premium_category_id',$category->id)->pluck('premium_privilege_id')->toArray();
        $p_arr = count($p_arr) > 0 ? $p_arr : [];
        $privileges  = PremiumPrivileges::where('is_active',1)->get();

        $page_name = trans('dashboard.edit-category');
        return view('yalla.edit-category',["page_name"=>$page_name,'category'=>$category,'privileges'=>$privileges,'old_privileges'=>$p_arr]);
    }

    public function updateCategory(Request $request,$id)
    {
        if(!auth()->user()->can('edit-premium'))abort(403);

        $category = PremiumCategory::find($id);

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:premium_categories,name->en,'.$id,
            'name_ar' => 'required|min:2|max:150|unique:premium_categories,name->ar,'.$id,
            'sort_order' => 'required',
            'activation_price' => 'required|min:0',
            'renewal_price' => 'required|min:0',
            'badge' => 'mimes:png,jpg,jpeg,gif,webp|max:2000000',
        ]);

        $web_img_path = null;

        if ($request->has('badge')) {

            if(is_file($request->badge)){

                $web_img = $request->file('badge');
                $web_img_name = $request->badge->hashName();
                $file_name = 'Premium/'.$web_img_name;
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($web_img));
                $web_img_path = $file_name;
            }else{
                $web_img_path = 'Premium/'.basename($category->badge);
            }
        }
        else{
            $web_img_path = 'Premium/'.basename($category->badge);
        }

        $category->update([
            "name" => [
                "en" => $request->name_en,
                "ar" => $request->name_ar
            ],
            "badge" => $web_img_path,
            "sort_order" => $request->sort_order,
            "activation_price" => $request->activation_price,
            "renewal_price" => $request->renewal_price,
        ]);

        $all_priv = PremiumCategoryPrivileges::where('premium_category_id',$category->id)->get();

        foreach($all_priv as $p)
        {
            if(!in_array($p->premium_privilege_id,$request->privileges))
            {
                $p->delete();
            }
        }

        foreach($request->privileges as $p)
        {
            $check_old = PremiumCategoryPrivileges::where('premium_category_id',$category->id)
                                ->where('premium_privilege_id',$p)
                                ->first();

            if($check_old == null)
            {
                PremiumCategoryPrivileges::create([
                    'premium_category_id' => $category->id,
                    'premium_privilege_id' => $p,
                ]);
            }

        }

        return redirect()->route('admin.premium.categories')->with('success',trans('dashboard.create_message'));
    }


    public function activate_privilege($id)
    {
        if(!auth()->user()->can('edit-premium'))abort(403);

        $privilege = PremiumPrivileges::findOrFail($id);
        $privilege ->activatePrivilege();
        $privilege->save();

        return  redirect()->route('admin.premium.privileges')->with('success',trans('dashboard.edit_message'));
    }


    public function activate_category($id)
    {
       if(!auth()->user()->can('edit-premium'))abort(403);

        $category = PremiumCategory::findOrFail($id);
        $category ->activateCategory();
        $category->save();

        return  redirect()->route('admin.premium.categories')->with('success',trans('dashboard.edit_message'));
    }

}

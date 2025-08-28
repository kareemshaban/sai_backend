<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;


class TagController extends Controller
{
    //

    public function index(Request $request)
    {
        if(!auth()->user()->can('list-tag'))abort(403);

            if ($request->ajax()) {

                $data = Tag::latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important">'.'#'.$data->name.'</span>';
                    })

                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                           $edit_btn = auth()->user()->can('edit-tag') ? `<a href="'.route('admin.tags.edit',["tag"=>$data->id]).'" class="dropdown-item">
                           <i class="ph ph-pencil-line me-2"></i>
                           '.trans('dashboard.edit').'
                           </a>` : '';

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
                    ->addColumn('active',function($data){
                        //icon-checkbox-checked
                        if($data->id != 0){
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = auth()->user()->can('edit-tag') ? '<a id="activate_'.$data->id.'" href="#" class="activate-btn list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    ->rawColumns(['action','name','active'])
                    ->make(true);
            }

            return view('tags.index',["page_name"=>trans('dashboard.tags')]);
    }

    public function activate_tag($id)
    {
        if(!auth()->user()->can('edit-tag'))abort(403);

        $category = Tag::findOrFail($id);

        $category->activateTag();
        $category->save();

        return response()->json(["success" => true,"active"=>$category->is_active,"message" => trans('dashboard.edit_message')]);
    }


    public function create()
    {
        if(!auth()->user()->can('add-tag'))abort(403);

        $page_name = trans('dashboard.add-tag');
        return view('tags.create',['page_name'=>$page_name]);
    }

    public function store(Request $request)
    {
        if(!auth()->user()->can('add-tag'))abort(403);

        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150|unique:tags,name->en',
            'name_ar' => 'required|min:2|max:150|unique:tags,name->ar',
            'sort_order' => 'required',
        ]);



        $tag = Tag::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
        ]);

        return redirect()->route('admin.tags.index')->with('success',trans('dashboard.create_message'));
    }

    public function edit($id)
    {
        if(!auth()->user()->can('edit-tag'))abort(403);

        $tag = Tag::findOrFail($id);

        $page_name = trans("dashboard.edit-tag");

        return view('tags.edit',['page_name'=>$page_name,'tag'=>$tag]);
    }

    public function update(Request $request,$id)
    {
        if(!auth()->user()->can('edit-tag'))abort(403);

        $tag = Tag::findOrFail($id);

        $validate = $request->validate([

            'name_en' => 'required|min:2|max:150|unique:tags,name->en,'.$id,
            'name_ar' => 'required|min:2|max:150|unique:tags,name->ar,'.$id,
            'sort_order' => 'required',

        ]);



        $tag->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
        ]);

        return redirect()->route('admin.tags.index')->with('success',trans('dashboard.edit_message'));
    }

    public function destroy($id){

        if(!auth()->user()->can('delete-tag'))abort(403);

        $tag = Tag::findOrFail($id);

        // if($category->subcategories->count()>0)
        // {
        //      return redirect()->route('admin.categories')->with('error',"can not delete this category");
        // }
        // else{

            if($tag->delete())
            {
                return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);

            }
        // }
    }



}

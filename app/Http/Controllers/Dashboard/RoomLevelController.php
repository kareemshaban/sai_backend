<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\RoomLevel;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;

class RoomLevelController extends Controller
{
    //

    public function index(Request $request)
    {
        //if(!auth()->user()->can('list-category'))abort(403);

            if ($request->ajax()) {

                $data = RoomLevel::latest()->get();

                return DataTables::of($data)

                    ->editColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->editColumn('name', function ($data) {
                        return '<span class="badge bg-purple" style="background-color:#557DB6!important">'.'#'.$data->name.'</span>';
                    })
                    ->editColumn('image',function($data){
                        return '<div class="d-flex align-items-center">
                                                            <a href="#" class="mr-3">
                                                                <img src="'.$data->image.'" width="32" height="32" alt="">
                                                            </a>
                                                        </div>';
                    })

                    ->addIndexColumn()
                    ->addColumn('action', function($data){

                           // auth()->user()->can('delete-category')
                            $edit_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.room.level.edit',["id"=>$data->id]).'" class="dropdown-item">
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

                        return $data->id == '1' ? '-' : $actionBtn;
                    })
                    ->addColumn('active',function($data){
                        //icon-checkbox-checked
                        if($data->id != 1){
                            $check_icon = $data->is_active == 0 ? "ph ph-square" : "ph ph-check-square";
                            $active_btn = auth()->user()->can('edit-tag') ? '<a href="'.route('admin.activate.level',["id"=>$data->id]).'" class="list-icons-item text-primary"><i class="'.$check_icon.'"></i></a>' : '';
                            return $active_btn;
                        }else{
                            return "-";
                        }
                    })
                    ->rawColumns(['action','image','name','active'])
                    ->make(true);
            }

            return view('rooms.levels',["page_name"=>trans('dashboard.room-levels')]);
    }

    public  function create()
    {
        return view('rooms.create-level',["page_name"=>trans('dashboard.room-levels')]);
    }

    public function store(Request $request)
    {
       // dd($request->all());
        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
            'sort_order' => 'required',
            'gold_value' => 'required|min:0',
            'image' => 'required|mimes:png,jpg,jpeg|max:2000000',
            'capacity_value' => 'required|min:1',
            'sort_value' => 'required|min:1',
            'members_value' => 'required|min:1',
            'admins_value' => 'required|min:1',
        ]);



        $level = RoomLevel::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
            'gold_price' => $request->gold_value,
            'capacity_property' => [
                "value" => $request->capacity_value,
                "description" => [
                    "ar" => $request->capacity_description_ar,
                    "en" => $request->capacity_description_en,
                ],
            ],
            'admins_property' => [
                "value" => $request->admins_value,
                "description" =>[
                    "ar" => $request->admins_description_ar,
                    "en" => $request->admins_description_en
                ],
            ],
            'members_property' => [
                "value" => $request->members_value,
                "description" => [
                "ar" => $request->members_description_ar,
                "en" => $request->members_description_en
                ],
            ],
            'sort_property' => [
                "value" => $request->sort_value,
                "description" =>[
                    "ar" => $request->sort_description_ar,
                    "en" => $request->sort_description_en
                ]
            ],
        ]);

            $web_img_path = null;

            if ($request->hasFile('image')) {
                $web_img = $request->file('image');
                $web_img_name = $request->image->hashName();
                $file_name = 'levels/'.date("Y").'/'.date("m").'/'.$web_img_name; 
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($web_img));
                $web_img_path = $file_name;
            }

            $level->update([
                "image" => $web_img_path,
            ]);

        return redirect()->route('admin.room.levels')->with('success',trans('dashboard.create_message'));
    }

    public function edit($id)
    {
        $level = RoomLevel::find($id);

        return view('rooms.edit-level',["page_name"=>trans('dashboard.room-levels'),"level"=>$level]);
    }

    public function update(Request $request,$level_id)
    {
        $validate = $request->validate([
            'name_en' => 'required|min:2|max:150',
            'name_ar' => 'required|min:2|max:150',
            'sort_order' => 'required',
            'gold_value' => 'required|min:0',
            'image' => 'required|mimes:png,jpg,jpeg|max:2000000',
            'capacity_value' => 'required|min:1',
            'sort_value' => 'required|min:1',
            'members_value' => 'required|min:1',
            'admins_value' => 'required|min:1',
        ]);

        $room_level = RoomLevel::find($level_id);

        $room_level->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'sort_order' => $request->sort_order,
            'gold_price' => $request->gold_value,
            'capacity_property' => [
                "value" => $request->capacity_value,
                "description" => [
                    "ar" => $request->capacity_description_ar,
                    "en" => $request->capacity_description_en,
                ],
            ],
            'admins_property' => [
                "value" => $request->admins_value,
                "description" =>[
                    "ar" => $request->admins_description_ar,
                    "en" => $request->admins_description_en
                ],
            ],
            'members_property' => [
                "value" => $request->members_value,
                "description" => [
                    "ar" => $request->members_description_ar,
                    "en" => $request->members_description_en
                ],
            ],
            'sort_property' => [
                "value" => $request->sort_value,
                "description" =>[
                    "ar" => $request->sort_description_ar,
                    "en" => $request->sort_description_en
                ]
            ]
        ]
        );


        $web_img_path = null;

        if ($request->hasFile('image')) {

            $web_img = $request->file('image');
            $web_img_name = $request->image->hashName();
            $file_name = 'levels/'.date("Y").'/'.date("m").'/'.$web_img_name; 
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($web_img));
            $web_img_path = $file_name;


            $room_level->update([
                "image" => $web_img_path,
            ]);
        }

        return redirect()->route('admin.room.levels')->with('success',trans('dashboard.create_message'));
    }



    public function activate_level($id)
    {
        // if(!auth()->user()->can('edit-gift'))abort(403);

        $level = RoomLevel::findOrFail($id);

        $level->activateLevel();
        $level->save();

        return  redirect()->route('admin.room.levels')->with('success',trans('dashboard.edit_message'));
    }


    public function destroy($id)
    {
        $level = RoomLevel::findOrFail($id);

        if($level->user_room_levels->count() > 0){
            return response()->json(['success' => false ,'message'=>trans('dashboard.delete_message')]);
        }
        else{
            $level->delete();
            return response()->json(['success' => true ,'message'=>trans('dashboard.delete_message')]);
        }
    }
}

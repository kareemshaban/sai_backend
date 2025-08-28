<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\PremiumCategory;
use App\Models\PremiumCategoryPrivileges;
use App\Models\PremiumPrivileges;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrivilegeController extends Controller
{
    //
    //?edit premium badge
    public function editBadge($category_id,$privileg_id)
    {
        $category = PremiumCategory::findOrFail($category_id);
        $privileg_category = PremiumCategoryPrivileges::where('premium_category_id',$category_id)
                            ->where('premium_privilege_id',$privileg_id)
                            ->first();

                            $page_name  = trans('dashboard.edit-badge');

        if( in_array($privileg_id,[5,16,17]) ){

            return view('yalla.privileges.badge-premiume',["privileg_category"=>$privileg_category,"privileg_id"=>$privileg_id,"category"=>$category,"page_name"=>$page_name]);
        }
        else if(in_array($privileg_id,[3,6,4,11,10,13]))
        {
            return view('yalla.privileges.color-name',["privileg_category"=>$privileg_category,"privileg_id"=>$privileg_id,"category"=>$category,"page_name"=>$page_name]);
        }
        else if(in_array($privileg_id,[12,2,8,15,1])){

            $path_name = 'primeum/'.$category->name;

            return view('yalla.privileges.svga-premiume',["privileg_category"=>$privileg_category,"privileg_id"=>$privileg_id,"category"=>$category,"page_name"=>$page_name,"path_name"=>$path_name]);
        }
        else{
            $path_name = 'primeum/'.$category->name;

            return view('yalla.privileges.svga-premiume',["privileg_category"=>$privileg_category,"privileg_id"=>$privileg_id,"category"=>$category,"page_name"=>$page_name,"path_name"=>$path_name]);

        }
    }


    //?update premiume badge
    public function updateBadge(Request $request,$category_id,$privileg_id)
    {
            $category = PremiumCategory::findOrFail($category_id);
            $privileg = PremiumPrivileges::findOrFail($privileg_id);
            $file_name = null;

            $privileg_category = PremiumCategoryPrivileges::where('premium_category_id',$category_id)
                                ->where('premium_privilege_id',$privileg_id)
                                ->first();


             if($privileg->id == 12 || $privileg->id == 15 || $privileg->id == 8 || $privileg->id == 2 || $privileg->id == 1)
             {
                if($request->file_name != null && $request->file_name != ''){
            
                    $privileg_category->update([
                        "file" => 'primeum/'.$category->name.'/'.$request->file_name,
                    ]);
                }
             }
             else{

                if( $request->file != null ){

                    if(is_file($request->file)){
                    $web_img = $request->file('file');
                    $web_img_name = $request->file->hashName();
                    $file_name = 'primeum/'.$category->name.'/'.$web_img_name;
                    $s3 = Storage::disk('s3');
                    $s3->put($file_name, file_get_contents($web_img));
                    }
                    else{
                        $file_name = 'primeum/'.$category->name.'/'.basename($privileg_category->file);
                    }

                    $privileg_category->update([
                        "file" => $file_name,
                    ]);

               }
           }

            if($request->privilege_value != null)
            {
                $privileg_category->update([
                    "value" => $request->privilege_value,
                ]);
            }

            $privileg_category->update([
                'description' => [
                    "ar" => $request->description_ar,
                    "en" => $request->description_en,
                ]
            ]);

        return redirect()->route('admin.premium.category.privilges',["id"=>$category->id])->with('success',trans('dashboard.edit_message'));
    }
}

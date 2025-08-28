<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        if(!auth()->user()->can('edit-setting'))abort(403);
        $page_name = trans('dashboard.settings');
        $settings = Setting::all();
        return view('settings.index',['page_name'=>$page_name,'settings'=>$settings]);
    }

    // public function editUserCount($setting_id)
    // {
    //     $setting = Setting::findOrFail($setting_id);
    //     $page_name = trans('dashboard.edit-user-count');
    //     return view('settings.edit',["page_name"=>$page_name,"setting"=>$setting]);
    // }

    // public function updateSettings(Request $request,$setting_id)
    // {
    //     $setting = Setting::findOrFail($setting_id);
    //     $user_count = [];

    //     if($setting->setting_key == 'User Room count')
    //     {
    //         $user_count['commission_val'] = $request->count;
    //         $setting->value =  json_encode($user_count);
    //         $setting->save();
    //     }

    //     return redirect()->route('admin.settings.index')->with('success',trans('dashboard.edit_message'));
    // }

    public function editUserCount()
    {
        $page_name = trans('dashboard.edit-user-count');
        $user_count = Setting::where('setting_key','User Room count')->first();
        $user_count = json_decode($user_count['value'],true);
        return view('settings.edit',['page_name'=>$page_name,'setting'=>$user_count]);
    }

    public function editUserMessage($type)
    {
        $key = '';
        $page_name = trans('dashboard.edit-user-message');

        if($type == "message")
        {
            $key = "User Room Message";
            $page_name = trans('dashboard.edit-user-message');
        }
        else if($type == "hello_message")
        {
            $key = "Hello Message";
            $page_name = trans('dashboard.edit-hello-message');
        }
        else{
            $key = "General Room Notification";
            $page_name = trans('dashboard.edit-user-notification');
        }

        $user_message = Setting::where('setting_key',$key)->first()->value;
        $arr = json_decode($user_message,true);
        $user_message_en = $arr['en'];
        $user_message_ar = $arr['ar'];

        return view('settings.edit-message',[
            'type' => $type,
            'page_name'=>$page_name,
            'user_message_en'=>$user_message_en,
            'user_message_ar'=>$user_message_ar
        ]);
    }



    public function updateUserMessage(Request $request,$type)
    {
        $validate = $request->validate([
            'message_en' => 'required',
            'message_en' => 'required',
        ]);

        $key = '';

        if($type == "message")
        {
            $key = "User Room Message";
        }
        else if($type == "hello_message")
        {
            $key = "Hello Message";
        }
        else if($type == "unit_banner")
        {
            $key = "Unit page banner";
        }
        else{
            $key = "General Room Notification";
        }

        $message_update = array();
        $user_message = Setting::where('setting_key',$key)->first();
        $message_update['en'] = $request->message_en;
        $message_update['ar'] = $request->message_ar;

        $user_message->value = json_encode($message_update);
        $user_message->save();

        return redirect()->route('admin.settings.index')->with('success',trans('dashboard.edit_message'));
    }

    public function updateSettings(Request $request)
    {
        $user_count = $request->count_val;
        $count_edit = array();
        $setting = Setting::where('setting_key','User Room count')->first();
        $count_edit['count'] = $user_count;
        $setting->value =  json_encode($count_edit);
        $setting->save();
        // json_encode($contacts_arr),
        return redirect()->route('admin.settings.index')->with('success',trans('dashboard.edit_message'));
    }

    public function editUnitBanner()
    {

        $user_message = Setting::where('setting_key',"Unit page banner")->first()->value;
        $arr = json_decode($user_message,true);
        $banner_img = $arr['banner_img'];
        $url = $arr['url'];
        $active = $arr['active'];
        $page_name = trans('dashboard.Unit page banner');

        return view('settings.edit-banner',[
            'page_name'=>$page_name,
            'banner_img'=> $banner_img,
            'url'=>$url,
            'active' => $active,
        ]);
    }

    public function updateUnitBanner(Request $request)
    {
      
        $url = $request->url;
        $img_path = "";
        $active = $request->has('active') ? 1 : 0;


        $data = array();
        $setting = Setting::where('setting_key','Unit page banner')->first();
      
    

        $data['url'] = $url;

        if ($request->hasFile('banner_img')) {
            $img_path = uploadImage('banners/', $request->file('banner_img'));
        }else{
            $arr = json_decode($setting->value,true);
            $img_path = $arr['banner_img'];
        }

        $data['banner_img'] = $img_path;

        $data['active'] = $active;

        $setting->value =  json_encode($data);
        $setting->save();

        return redirect()->route('admin.settings.index')->with('success',trans('dashboard.edit_message'));
    }

}

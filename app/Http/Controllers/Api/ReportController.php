<?php

namespace App\Http\Controllers\Api;

use App\Enums\ReportType;
use App\Http\Controllers\Controller;
use App\Models\ChatRoom;
use App\Models\Post;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Report;
use App\Models\Complaint;
use Illuminate\Support\Facades\Validator;
use Mail;

class ReportController extends Controller
{
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function addReportOn(Request $request)
    {
        $reportable = null;

        $validator = Validator::make($request->all(),[
            'content' => 'required',
            'type' => 'required',
            'reportable_id' => 'required',
        ],[
            'content.required' => trans('validation.content.required'),
            'type.required' => trans('validation.type.required'),
        ]);

        if($validator->fails()){

            return $this->helper->sendResponseWithSuccess($validator->errors(),'validation errors',false);
        }

      
        if(!in_array($request->type,array_column(ReportType::cases(), 'value')))
        {
            return $this->helper->sendResponseWithSuccess(null,'Not in report types.',false);
        }


        if($request->type == "room")
        {
            $reportable = ChatRoom::find($request->reportable_id);
        }
        elseif($request->type == "user")
        {
            $reportable = User::find($request->reportable_id);
        }
        else{
            $reportable = Post::find($request->reportable_id);
        }

        if(!$reportable)
        {
            return $this->helper->sendResponseWithSuccess(null,'This reportable item not found.',false);
        }

        $user = Auth::user();

        $report = Report::create([
            'user_id' => $user->id,
            'reason' => $request->content,
            'type' => $request->type,
            'reportable_id' => $request->reportable_id,
        ]);

        return $this->helper->sendResponse($report,trans('api.successfully_report'));
    }

    //send messages 
    public function storeComplaint(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'type' => 'required',
            'message' => 'required|string|min:10',
        ]);

        $user = Auth::user();
        if($validator->fails()){

            return $this->helper->sendResponseWithSuccess($validator->errors(),'validation errors',false);
        }

        $complaint = Complaint::create([
            'user_id' => $user ? $user->id : null,
            // 'name' => $user->name,
            // 'email' => $user->email,
            'message' => $request->message,
        ]);

        //Mail::to('arabchatapp.com@gmail.com')->send(new ComplaintReceived($complaint));

        return $this->helper->sendResponseWithSuccess(null,'',true);

    }
}

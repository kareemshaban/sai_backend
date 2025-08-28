<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ReportController extends Controller
{
    //
    public function index(Request $request,$type,$id)
    {
        if ($request->ajax()) {

            $data = Report::where('type',$type)->where('reportable_id',$id)->get();

            return DataTables::of($data)

                ->editColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d');
                })
                ->addColumn('user_name', function ($data) {
                    return $data->user->name;
                })
                ->addColumn('user_phone', function ($data) {
                    return $data->user->phone;
                })
                ->addIndexColumn()
                ->addColumn('action', function($data){
                    $view_btn = '<a href="'.route('admin.report.view',["id"=>$data->id]).'" class="dropdown-item">
                    <i class="ph ph-eye me-2"></i>
                    '.trans('dashboard.view').'
                    </a>';

                        $actionBtn = '<div class="d-inline-flex">
                            <div class="dropdown">
                                <a href="" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ph-list"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" style="">
                                  '.$view_btn.'
                                </div>
                            </div>
                        </div>';

                    return $actionBtn;
                })

                ->rawColumns(['action'])
                ->make(true);
        }

        return view('reports.index',["reportable_id"=>$id,"type"=>$type,"page_name"=>trans('dashboard.reports')]);
    }

    public function view($report_id)
    {
        $report = Report::findOrFail($report_id);
        $page_name = trans('dashboard.reports');

        return view('reports.view',["page_name"=>$page_name,"report"=>$report]);
    }
}

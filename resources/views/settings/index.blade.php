@extends('layout.app')

@section('content')

<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                {{ $page_name }}
            </h4>

            <a href="#page_header" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

    </div>

    <div class="page-header-content d-lg-flex border-top">
        <div class="d-flex">
            <div class="breadcrumb py-2">
                <a href="{{ route('admin.home') }}" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="#" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
                <span class="breadcrumb-item active-page">{{ $page_name }}</span>
            </div>

            <a href="#breadcrumb_elements" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

        <div class="collapse d-lg-block ms-lg-auto" id="breadcrumb_elements">

        </div>
    </div>
</div>
<!-- /page header -->

    <div class="content">
            <!-- Basic datatable -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ $page_name }}</h5>

                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr class="bg-indigo text-white">
                                <th>{{ trans("dashboard.id") }}</th>
                                <th>{{ trans("dashboard.name") }}</th>
                                <th>{{ trans("dashboard.created_at") }}</th>
                                <th class="text-center">{{ trans("dashboard.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($settings as $setting)
                            <tr>
                                <td>{{ $setting->id }}</td>
                                <td>{{ trans('dashboard.'.$setting->setting_key)  }}</td>
                                <td>{{ $setting->created_at }}</td>
                                <td class="text-center">
                                    <div class="list-icons">
                                        @if ($setting->setting_key == 'User Room count')

                                        <a href="{{ route('admin.edit.user.count') }}" class="list-icons-item text-teal">
                                            <i class="ph ph-gear"></i>
                                        </a>

                                        @endif

                                        @if ($setting->setting_key == 'User Room Message')
                                        <a href="{{ route('admin.edit.message',['type'=>'message']) }}" class="list-icons-item text-teal">
                                            <i class="ph ph-gear"></i>
                                        </a>
                                        @endif

                                        @if ($setting->setting_key == 'General Room Notification')
                                        <a href="{{ route('admin.edit.message',['type'=>'notification']) }}" class="list-icons-item text-teal">
                                            <i class="ph ph-gear"></i>
                                        </a>
                                        @endif


                                        @if ($setting->setting_key == 'Hello Message')
                                        <a href="{{ route('admin.edit.message',['type'=>'hello_message']) }}" class="list-icons-item text-teal">
                                            <i class="ph ph-gear"></i>
                                        </a>
                                        @endif

                                        @if ($setting->setting_key == 'Unit page banner')
                                        <a href="{{ route('admin.edit.banner') }}" class="list-icons-item text-teal">
                                            <i class="ph ph-gear"></i>
                                        </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>

            </div>
            <!-- /basic datatable -->
    </div>
@endsection



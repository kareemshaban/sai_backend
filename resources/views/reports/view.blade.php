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
                <a href="index.html" class="breadcrumb-item"><i class="ph-house"></i></a>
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
    <div class="row">
        <div class="col-lg-10">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ $page_name }}</h5>
                </div>

                <div class="card-body">

                        <div class="form-group mb-3">
                            <label>{{ trans('dashboard.name') }}</label>
                            <input type="text" name="name" value="{{ $report->user->name }}" class="form-control" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label>{{ trans('dashboard.phone') }}</label>
                            <input type="text" name="phone" value="{{ $report->user->phone }}" class="form-control" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label>{{ trans('dashboard.content') }}</label>
                            <textarea rows="3" cols="3" class="form-control" placeholder="Default textarea">
                                {{ $report->reason }}
                            </textarea>
                        </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection



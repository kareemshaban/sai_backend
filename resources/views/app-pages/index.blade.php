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

    <div class="content " >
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
								   @foreach ($pages as $page)
                                        <tr>
                                            <td>{{ $page->id }}</td>
                                            <td>{{ $page->name }}</td>
                                            <td>{{ $page->created_at }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.page.edit',$page->id) }}" class="text-indigo">
													<i class="ph-gear"></i>
												</a>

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



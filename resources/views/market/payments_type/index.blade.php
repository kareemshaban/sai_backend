@extends('master.layout.app')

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
                <a href="" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="{{ route('master.home') }}" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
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


            		<!-- Table header styling -->
					<div class="card">


						<div class="table-responsive">
							<table class="table">
                                <thead>
                                    <tr class="bg-primary widget-color text-white">
                                        <th>{{ trans("dashboard.id") }}</th>
                                        <th>{{ trans("dashboard.name") }}</th>
                                        <th>{{ trans("dashboard.statue") }}</th>
                                        <th>{{ trans("dashboard.created_at") }}</th>
                                        <th class="text-center">{{ trans("dashboard.actions") }}</th>
                                    </tr>
                                </thead>


                                    <tbody>

                                        @foreach ($payment_types as $type)
                                        <tr>
                                            <td>{{ $type->id }}</td>
                                            <td>{{ $type->name }}</td>
                                            <td>{{ $type->is_active == 1 ? trans('dashboard.disable') : trans('dashboard.enable') }}</td>
                                            <td>{{ $type->created_at }}</td>
                                            <td class="text-center">
                                                @if (Auth::user()->can('edit-payment'))
                                                    <div class="list-icons">


                                                        <a href="{{ route('master.set.statue',["statue"=>'enable',"id"=>$type->id])  }}" class="badge {{ $type->is_active == 0 ? 'bg-success' : 'bg-danger' }}">{{ $type->is_active == 0 ? trans('dashboard.set-enable') : trans('dashboard.set-disable') }}</a>
                                                        <a href="{{ route('master.payment.edit',$type->id) }}" class="badge bg-success">{{ trans("dashboard.edit") }}</a>

                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach

                                </tbody>

							</table>
						</div>
					</div>
					<!-- /table header styling -->
    </div>
@endsection



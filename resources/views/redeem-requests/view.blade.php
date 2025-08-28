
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
                <a href="{{ route('admin.redeem.requests',["type"=>$redeem->statue]) }}" class="breadcrumb-item">{{ trans('dashboard.redeem-requests') }}</a>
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
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-header bg-transparent header-elements-sm-inline py-sm-0">
                        <h6 class="card-title py-sm-3">{{ trans('dashboard.request_id').': '.'#'.$redeem->id }}

                        </h6>

                    </div>


                    <div class="card-body tab-content">


                        <h4>{{ trans('dashboard.user_details') }}</h4>
                        <div class="card card-body ">
                            <div class="list-feed">



                                <div class="list-feed-item border-success">
                                    {{ trans('dashboard.user_name') }} : <strong>{{ $redeem->user->name }}</strong>
                                </div>



                                <div class="list-feed-item border-success">
                                    {{ trans('dashboard.phone') }} : <strong>{{ $redeem->user->phone }}</strong>
                                </div>


                                <div class="list-feed-item border-success">
                                    {{ trans('dashboard.reference_id') }} : <strong>{{ $redeem->user->reference_id }}</strong>
                                </div>

                                <div class="list-feed-item border-success">
                                    {{ trans('dashboard.redeem_value') }} : <strong>{{ $redeem->redeem_value ." ".trans('dashboard.coin') }}</strong>
                                </div>

                                <div class="list-feed-item border-success">
                                    {{ trans('dashboard.redeem_value_total') }} : <strong>{{ $total_value ." ".trans('dashboard.unit') }}</strong>
                                </div>

                            </div>
                        </div>



                </div>


                    <div class="card-body tab-content">


                            <h4>{{ trans('dashboard.transfer_details') }} <span class="badge bg-secondary">{{ $redeem->transfer_type }}</span> </h4>
                            <div class="card card-body ">
                                <div class="list-feed">

                                    @if($redeem->transfer_type == "bank")

                                    <div class="list-feed-item border-success">
                                        {{ trans('dashboard.holder_name') }} : <strong>{{ $redeem->account_info['name'] }}</strong>
                                    </div>

                                    <div class="list-feed-item border-success">
                                        {{ trans('dashboard.iban') }} : <strong>{{ $redeem->account_info['iban'] }}</strong>
                                    </div>

                                    <div class="list-feed-item border-success">
                                        {{ trans('dashboard.bank_name') }} : <strong>{{ $redeem->account_info['bank_name'] }}</strong>
                                    </div>

                                    <div class="list-feed-item border-success">
                                        {{ trans('dashboard.country') }} : <strong>{{ $redeem->account_info['country'] }}</strong>
                                    </div>

                                    @else

                                    <div class="list-feed-item border-success">
                                        {{ trans('dashboard.paypal_id') }} : <strong>{{ $redeem->account_info['paypal_id'] }}</strong>
                                    </div>

                                    @endif

                                </div>
                            </div>



                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection





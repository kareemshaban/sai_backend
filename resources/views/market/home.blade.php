@extends('market.layout.app')

@section('content')
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    {{ trans('market.market') }} - <span class="fw-normal">{{ trans('market.panel') }}</span>
                </h4>

                <a href="#page_header"
                    class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto"
                    data-bs-toggle="collapse">
                    <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
                </a>
            </div>

        </div>

        <div class="page-header-content d-lg-flex border-top">
            <div class="d-flex">
                <div class="breadcrumb py-2">
                    <a href="" class="breadcrumb-item"><i class="ph-house"></i></a>
                    <a href="#" class="breadcrumb-item">Home</a>
                    <span class="breadcrumb-item page-active">Dashboard</span>
                </div>

                <a href="#breadcrumb_elements"
                    class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto"
                    data-bs-toggle="collapse">
                    <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
                </a>
            </div>


        </div>
    </div>
    <!-- /page header -->


    <!-- Content area -->
    <div class="content">

        <!-- Dashboard content -->
        <div class="row">
            <div class="col-xl-12">
                <!-- Today's revenue -->
                <div class="card bg-primary text-white">
                    <div class="card-body widget-color">
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0" style="margin-right: 10px;"> {{ $today_sales." ".trans('market.coin') }}</h3>
                            <img width="30" height="30" class="mb-0 ml-3" src="{{ asset('images/coin.png') }}">
                            <div class="ms-auto">
                                <a class="text-white">
                                    <i class="ph-coins ph-2x ms-3"></i>
                                </a>
                            </div>
                        </div>

                        <div>
                            {{ trans('market.daily_sales_val') }}

                        </div>
                    </div>

                    <div class="rounded-bottom overflow-hidden" id="today-revenue"></div>
                </div>
                <!-- /today's revenue -->

                <div class="row">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <i class="ph-shopping-cart ph-2x text-success me-3 statistics"></i>
                                <div class="flex-fill text-end">
                                <a style="color: black" href="#">

                                    <h4 class="mb-0">{{ $total_orders_count }}</h4>
                                    <span class="text-muted">{{ trans('market.total_orders') }}</span>

                                </a>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <i class="ph-shopping-cart-simple ph-2x text-indigo me-3 statistics"></i>

                                <div class="flex-fill text-end">
                                    <a style="color: black" href="#">
                                    <h4 class="mb-0">{{ $new_orders_count }}</h4>
                                    <span class="text-muted">{{ trans('market.new_orders') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-fill">

                                    <a style="color: black" href="#">
                                        <h4 class="mb-0">{{ $total_product_count }}</h4>
                                        <span class="text-muted">{{ trans('market.total_products') }}</span>
                                    </a>
                                </div>

                                <i class="ph-shopping-bag-open ph-2x text-primary ms-3 statistics"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-fill">
                                    <h4 class="mb-0">{{ $total_customer_count }}</h4>
                                    <span class="text-muted">{{ trans('market.total_customers') }}</span>
                                </div>

                                <i class="ph-users ph-2x text-danger ms-3 statistics"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Zoom option -->
                    {{-- <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">{{ trans('market.daily_sattistics') }}</h5>
                        </div>

                        <div class="card-body">
                            <div class="chart-container">
                                <div class="chart has-fixed-height" id="area_zoom"></div>
                            </div>
                        </div>
                    </div> --}}
                <!-- /zoom option -->


            </div>


        </div>
        <!-- /dashboard content -->

    </div>
    <!-- /content area -->
@endsection

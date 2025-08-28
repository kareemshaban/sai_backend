@extends('market.layout.app')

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
                <a href="{{ route('admin.market.home') }}" class="breadcrumb-item">{{ trans('market.home') }}</a>
                <a href="{{ route('admin.market.product.all') }}" class="breadcrumb-item">{{ $product->name }}</a>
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

    <!-- Content area -->
    <div class="content">

        <!-- Inner container -->
        <div class="d-flex align-items-stretch align-items-lg-start flex-column flex-lg-row">

            <!-- Left content -->
            <div class="flex-1 order-2 order-lg-1" style="margin-right: 2%">

                <!-- Task overview -->
                <div class="card">
                    <div class="card-header header-elements-lg-inline">
                        <h5 class="card-title">#{{ $product->id }}: {{ $product->name }}</h5>

                    </div>

                    <div class="card-body">

                        <h6 class="font-weight-semibold">{{ trans('market.description') }}</h6>
                        <p class="mb-3">{!! $product->description !!}</p>

                        <h6 class="font-weight-semibold">{{ trans('market.product_options') }}
                            {{ '(' . trans('market.required') . ')' }}</h6>

                        @foreach ($product->options as $option)
                            @if ($option->type == 'select')
                                <h6> <strong>{{ $option->name . ' : ' }}</strong>

                                    @foreach ($option->option_values as $value)
                                        {{ $value->name . ' ,' }}
                                    @endforeach
                                </h6>
                            @endif
                        @endforeach
                        <div class="table-responsive border rounded mb-3">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ trans('market.description') }}</th>
                                        <th>{{ trans('market.price') }}</th>
                                        <th>{{ trans('market.quantity') }}</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($quantities as $option_data)
                                        @php

                                            $values = [];
                                            $keys = collect($option_data->option_value_id)->keys();

                                            foreach ($keys as $key) {
                                                $value = collect($option_data->option_value_id)[$key];
                                                $option_val = App\Models\OptionValue::find($key)->name;
                                                $option_name = App\Models\Option::find($value)->name;

                                                array_push($values, ['value' => $option_val]);
                                            }

                                        @endphp

                                        <tr>
                                            <td>{{ $option_data->id }}</td>
                                            <td><span class="font-weight-semibold">
                                                    @foreach ($values as $value)
                                                        {{ $value['value'] }}
                                                    @endforeach
                                                </span></td>
                                            <td>
                                                {{ $option_data->buy_price . ' ' . trans('market.qar') }}
                                            </td>
                                            <td>{{ $option_data->qnt == -1 ? trans('market.unlimited') : $option_data->qnt }}
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>



                        <h6 class="font-weight-semibold">{{ trans('market.product_options') }}
                            {{ '(' . trans('market.optional') . ')' }}</h6>

                        <div class="table-responsive border rounded mb-3">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ trans('market.name') }}</th>
                                        <th>{{ trans('market.price') }}</th>
                                        <th>{{ trans('market.quantity') }}</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($product->options as $option)
                                        @if ($option->type == 'checkbox')
                                            <tr>
                                                <td>{{ $option->id }}</td>
                                                <td><span class="font-weight-semibold">{{ $option->name }}</span></td>
                                                <td>
                                                    {{ $option->price }} {{ trans('market.qar') }}
                                                </td>
                                                <td>-</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>


                </div>
                <!-- /task overview -->




            </div>
            <!-- /left content -->


            <!-- Right sidebar component -->
            <div
                class="sidebar sidebar-light bg-transparent sidebar-component sidebar-component-right wmin-lg-350 border-0 shadow-none order-1 order-lg-2 sidebar-expand-lg">

                <!-- Sidebar content -->
                <div class="sidebar-content">

                    <!-- product details -->
                    <div class="card">
                        <div class="card-header bg-transparent">
                            <span class="card-title font-weight-semibold">{{ trans('market.product_details') }}</span>
                        </div>

                        <table class="table table-borderless table-xs my-2">
                            <tbody>
                                <tr>
                                    <td><i class="icon-briefcase mr-2"></i> {{ trans('market.name') }}:</td>
                                    <td class="text-right">{{ $product->name }}</td>
                                </tr>
                                <tr>
                                    <td><i class="icon-circles2 mr-2"></i> {{ trans('market.statue') }} : </td>
                                    <td class="text-right">
                                        @if ($product->state == 'offline')
                                            <span class="badge  mr-2 bg-danger border-danger"
                                                style="color:white;">{{ trans('market.' . $product->state) }}</span>
                                        @else
                                            <span class="badge mr-2 bg-success border-success"
                                                style="color:white;">{{ trans('market.' . $product->state) }}</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td><i class="icon-color-sampler mr-2"></i> {{ trans('market.category') }}:</td>
                                    <td class="text-right">{{ $product->category != null ? $product->category->name : trans('market.no_category') }}</td>
                                </tr>

                                <tr>
                                    <td><i class="icon-price-tags2 mr-2"></i> {{ trans('market.offer_price') }}</td>
                                    <td class="text-right"><a
                                            href="#">{{ $product->sale_price }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td><i class="icon-alarm-add mr-2"></i> {{ trans('market.created_at') }}:</td>
                                    <td class="text-right text-muted">{{ $product->created_at->diffForHumans() }}</td>
                                </tr>

                            </tbody>
                        </table>

                    </div>
                    <!-- /task details -->


                    <!-- Attached files -->

                    <div class="card">
                        <div class="card-header bg-transparent">
                            <span class="card-title font-weight-semibold">{{ trans('market.images') }}</span>
                        </div>

                        <div class="card-body">

                            <div class="pt-3 mb-3">

                                <div class="row">
                                    @foreach ($product->images as $image)
                                        <div class="col-sm-4">
                                            <div class="mt-3 card-img-actions">
                                                <a href="{{ $image->image_path }}" data-popup="lightbox">
                                                    <img src="{{ $image->image_path }}"
                                                        class="img-fluid rounded card-img img-fluid" alt="">
                                                    <span class="card-img-actions-overlay card-img">
                                                        <i class="icon-plus3"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- /attached files -->

                </div>
                <!-- /sidebar content -->

            </div>
            <!-- /right sidebar component -->

        </div>
        <!-- /inner container -->

    </div>
    <!-- /content area -->
@endsection

@push('scripts')
    <script>
        // Initialize
    </script>
@endpush

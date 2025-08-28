@extends('market.layout.app')

@section('content')
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h6 class="page-title mb-0">
                    {{ $page_name }}
                </h6>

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
                    <a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
                    <a href="{{ route('admin.market.home') }}"
                        class="breadcrumb-item">{{ trans('market.home') }}</a>
                    <span class="breadcrumb-item active-page">{{ $page_name }}</span>
                </div>

                <a href="#breadcrumb_elements"
                    class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto"
                    data-bs-toggle="collapse">
                    <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
                </a>
            </div>

            <div class="collapse d-lg-block ms-lg-auto" id="breadcrumb_elements">

            </div>
        </div>
    </div>
    <!-- /page header -->

    <div class="content ">
        <!-- Basic datatable -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header widget-color" style="color: white">
                        <h5 class="card-title">{{ trans('market.order') . ' ' . '#' . $order->id }}</h5>

                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="d-flex">
                                    <i class="ph-hash me-2 opacity-75"></i>
                                    <h6>{{ trans('market.order_number') }}</h6>
                                </div>
                                <div class="justify-center ms-1">{{ $order->id }}</div>
                            </div>
                            <div class="col-lg-4">
                                <div class="d-flex">
                                    <i class="ph-gear-six me-2 opacity-75"></i>
                                    <h6>{{ trans('market.order_statue') }}</h6>
                                </div>

                                <div class="justify-center ms-1">
                                    <span class="badge  widget-color">
                                        {{ trans('market.' . $order->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="d-flex">
                                    <i class="ph-calendar me-2 opacity-75"></i>
                                    <h6>{{ trans('market.order_time') }}</h6>
                                </div>
                                <div class="justify-center ms-1">{{ $order->created_at->format('H:i a') }}</div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header widget-color text-white border-bottom-0">
                        <h6 class="mb-0">{{ trans('market.customer_details') }}</h6>
                    </div>

                    <div class="card-body">
                        <div class="list-group-item hstack gap-3">
                            <a href="#" class="status-indicator-container">
                                <img src="{{ $order->user->profile_img }}" class="w-40px h-40px rounded-pill"
                                    alt="">
                            </a>

                            <div class="flex-fill">
                                <div class="fw-semibold">{{ $order->user->name }}</div>
                                <span class="text-muted fw-semibold">{{ $order->user->phone }}</span>
                                <br>
                                <span class="text-muted fw-semibold">{{ $order->user->email }}</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header widget-color text-white border-bottom-0">
                        <h6 class="mb-0">{{ trans('market.delivery_details') }}</h6>
                    </div>

                    <div class="card-body">
                        @if ($order->delivery_type == 'to_address')
                            <div class="d-flex">
                                <i class="ph-map-pin me-2 opacity-75"></i>
                                <h6>{{ $order->order_address['area']['en'] . ',' . $order->order_address['street'], ',' . $order->order_address['building'] }}</h6>
                            </div>

                            @if($order->lang != null && $order->lat != null)

                                <div class="d-flex">
                                    <a href="#" target="__blanck">{{ trans('market.location_on_map') }}</a>
                                </div>

                            @endif


                        @else
                            <div class="d-flex">
                                <h6>{{ trans('market.from_market') }}</h6>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header widget-color text-white border-bottom-0">
                        <h6 class="mb-0">{{ trans('market.payment_details') }}</h6>
                    </div>

                    <div class="card-body">
                        <div class="d-flex">
                            <span class="badge  widget-color me-1">{{ trans('market.' . $order->payment_type) }} </span>
                            <span class="badge  widget-color">
                                {{ $order->payment == 0 ? trans('market.wait_pay') : trans('market.completed') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ trans('market.products') }}</h5>
                </div>

                <div class="mb-3">
                    <div class="table-responsive">
                        <table class="table text-nowrap">
                            <thead>
                                <tr>
                                    <th colspan="2">{{ trans('market.product_name') }}</th>
                                    <th>{{ trans('market.product_options') }}</th>
                                    <th>{{ trans('market.quantity') }}</th>
                                    <th>{{ trans('market.price') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-light">
                                    <td colspan="7" class="fw-semibold">{{ trans('market.products_count') }}</td>
                                    <td class="text-end">
                                        <span
                                            class="badge bg-secondary rounded-pill">{{ 'X' . $order->items->count() }}</span>
                                    </td>
                                </tr>

                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="pe-0" style="width: 45px;">
                                            <a href="#">
                                                <img src="{{ $item->product->images[0]->image_path }}"
                                                    height="60" alt="">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" class="d-block fw-semibold">{{ $item->product->name }}</a>
                                            <div class="d-inline-flex align-items-center text-muted fs-sm">
                                                <span class="bg-secondary rounded-pill p-1 me-1"></span>
                                                {{ '#' . $item->product->id }}
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $option = App\Models\Market\ProductOption::where(
                                                    'id',
                                                    $item->product_quantite_id,
                                                )->first();
                                            @endphp

                                            @if ($option)
                                                @foreach ($option->option_value_id as $key => $val)
                                                    <div class="d-flex mb-1">
                                                        <a href="#" class="d-block fw-semibold">
                                                            {{ App\Models\Market\Option::where('id', $val)->first()->name }} </a> :
                                                        {{ App\Models\Market\OptionValue::where('id', $key)->first()->name }}

                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="fw-bold">
                                                    {!! mb_strimwidth($item->product->description, 0, 50, '...') !!}
                                                </div>
                                            @endif


                                            @if ($item->order_details)
                                                @foreach ($item->order_details as $details)
                                                    <div class="d-flex mb-1">
                                                        <i class="ph-check-circle text-success me-2"></i>
                                                        {{ App\Models\Market\Option::where('id', $details)->first()->name }}
                                                    </div>
                                                @endforeach
                                            @endif

                                        </td>
                                        <td>

                                        </td>

                                        <td>{{ $item->quantity }}</td>

                                        <td>
                                            <h6 class="mb-0">
                                                {{ trans('market.coin') . ' ' . $item->product_price * $item->quantity }}
                                            </h6>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>



            </div>
        </div>

        <div class="row">
            <div class="card">

                <div class="card-header">
                    <h5 class="mb-0">{{ trans('market.order_price') }}</h5>
                </div>

                    <div class="mb-3">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>{{ trans('market.subtotal') }}:</th>
                                        <td class="text-end">{{ trans('market.coin') . ' ' . $order->part_price }}</td>
                                    </tr>

                                    @if ($order->discount != 0)
                                        <tr>
                                            <th>{{ trans('market.discount') }} <span
                                                    class="fw-normal">({{ $order->discount }}%): </span></th>
                                            <td class="text-end">

                                                    {{ $order->discount }}

                                            </td>
                                        </tr>
                                    @endif

                                    @if ($order->delivery_type == 'to_address')
                                        <tr>
                                            <th>{{ trans('market.delivery_cost') }}:</th>
                                            <td class="text-end">

                                                    {{ trans('market.coin') . ' ' . $order->delivery_cost }}

                                            </td>
                                        </tr>
                                    @endif

                                    <tr>
                                        <th>{{ trans('market.total_cost') }}:</th>
                                        <td class="text-end text-primary">
                                            <h5 class="fw-semibold">{{ trans('market.coin') . ' ' . $order->total_cost }}</h5>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
            </div>
        </div>



    </div>
@endsection

@push('scripts')
@endpush

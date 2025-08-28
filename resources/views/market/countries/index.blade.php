@extends('market.layout.app')
<style>
    .center-txt {
        text-align: center;
    }
</style>
@section('content')
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    {{ $page_name }}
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
                    <a href="index.html" class="breadcrumb-item"><i class="ph-house"></i></a>
                    <a href="#" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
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
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">{{ $page_name }}</h5>
                {{-- <button type="button" class="{{ app()->getLocale() == "en" ? "btn-color-right ui-button jui-button-icon-right" : "btn-color-left ui-button jui-button-icon-left" }}" data-fouc=""><span class="ui-button-icon ui-icon icon-plus22"></span><span class="ui-button-icon-space"> </span>{{ trans('dashboard.Add') }}</button> --}}
                @if (Auth::user()->can('add-country'))
                    <div class="my-sm-auto ml-sm-auto mb-3 mb-sm-0">
                        <a type="button" href="{{ route('admin.countries.create') }}"
                            class="{{ app()->getLocale() == 'en' ? 'btn-color-right  jui-button-icon-right' : 'btn-color-left  jui-button-icon-left' }} btn w-100 w-sm-auto btn-grad">
                            {{ trans('dashboard.Add') }} <i class="ph-circles-three-plus"></i>
                        </a>
                    </div>
                @endif

            </div>
            <div class="table-responsive">
                <table id="countries-table" class="table datatable-basic">

                    <thead>
                        <tr>
                            <th>{{ trans('dashboard.id') }}</th>
                            <th>{{ trans('dashboard.name') }}</th>
                            <th>{{ trans('dashboard.sort_order') }}</th>
                            <th>{{ trans('dashboard.flag') }}</th>
                            <th class="text-center">{{ trans('market.market_active') }}</th>
                            <th class="text-center">{{ trans('market.delivery_cost') }}</th>
                        </tr>

                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>


        <!-- /basic datatable -->
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#countries-table').DataTable({
                processing: true,
                serverSide: true,
                bDestroy: true,
                paging: true,
                pageLength: 25,
                orderable: false,
                dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
                language: {
                    search: '<span>{{ trans('dashboard.filter') }}:</span> _INPUT_',
                    searchPlaceholder: '{{ trans('dashboard.type_search') }}',
                    lengthMenu: '<span>{{ trans('dashboard.show') }}:</span> _MENU_',
                    paginate: {
                        'first': 'First',
                        'last': 'Last',
                        'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;',
                        'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;'
                    }
                },
                ajax: '{!! route('admin.market.countries') !!}',
                deferRender: true,
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'sort_order'
                    },
                    {
                        data: 'image'
                    },
                    {
                        data: 'active',
                        className: 'center-txt'
                    },
                    {
                        data: 'actions',
                        className: 'center-txt'
                    },
                ]
            });
        });
    </script>


    <script>
        $('.table').on('click', '.activate-btn', function() {

            var id = $(this).attr('id').split('_')[1];
            var base_url = '<?php echo url('/'); ?>';

            $.ajax({
                url: base_url + '/admin/market/active/country/' + id,
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    $('#ajax-loading').html('<div class="spinner"></div>');
                },
                success: function(data) {

                    if (data["success"]) {

                        new Noty({
                            text: data['message'],
                            type: 'success'

                        }).show();

                        $('#ajax-loading').html('');
                        $('.table').DataTable().ajax.reload(null, true);

                    } else {
                        new Noty({
                            text: data['message'],
                            type: 'error'
                        }).show();
                    }

                }
            });

        });
    </script>

    <script>
        $('.table').on('click', '.delete-btn', function() {

            var id = $(this).attr('id').split('_')[1];
            var base_url = '<?php echo url('/'); ?>';
            console.log($(this).attr('id'));

            bootbox.confirm({
                title: '{!! trans('dashboard.confirm_delete') !!}',
                message: '{!! trans('dashboard.confirm_delete_msg') !!}',
                buttons: {
                    confirm: {
                        label: '{!! trans('dashboard.yes') !!}',
                        className: 'btn-primary'
                    },
                    cancel: {
                        label: '{!! trans('dashboard.cancel') !!}',
                        className: 'btn-link'
                    }
                },
                callback: function(result) {
                    if (result) {

                        $.ajax({
                            url: base_url + '/admin/delete-country/' + id,
                            type: 'get',
                            dataType: 'json',
                            success: function(data) {
                                console.log("succeess");
                                if (data["success"]) {

                                    new Noty({
                                        text: data['message'],
                                        type: 'success'
                                    }).show();

                                    window.location.reload();
                                } else {
                                    console.log("error");
                                    new Noty({
                                        text: data['message'],
                                        type: 'error'
                                    }).show();
                                }

                            }
                        });
                    }
                }
            });
        });
    </script>



    <script>
        $(function() {

            $('.table').on('click', '.edit-btn', function() {

                var country_id = $(this).attr('id').split('_')[1];
                var base_url = '<?php echo url('/'); ?>';
                var price = $('#delivery_price_' + country_id).val();

                bootbox.dialog({
                    title: '{!! trans('market.Update Delivery cost') !!}',
                    message: `<form action="">` +
                        `<div class="row mb-3">` +

                        `<label class="col-md-3 col-form-label mb-3">{!! trans('market.delivery_cost') !!}</label>` +
                        `<div class="col-md-6 mb-3">` +

                        `<input id="price" name="price"  type="number" placeholder="Delivery price"  value="` +price +`" oninput="this.value = Math.abs(this.value)"  class="form-control">` +

                        `</div>` +
                        `</div>` +
                        `</form>`,
                    buttons: {
                        success: {
                            label: 'Save',
                            className: 'btn-success',
                            callback: function() {

                                const price_data = document.querySelector(
                                    'input[name="price"]').value;
                                // console.log(answer);

                                $.ajax({
                                    url: base_url + '/admin/market/update-country-price/' + country_id,
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        "_token": "{{ csrf_token() }}",
                                        country_id: country_id,
                                        price: price_data,
                                    },
                                    success: function(data) {

                                        new Noty({
                                            text: data['message'],
                                            type: 'success'
                                        }).show();

                                        $('.table').DataTable().ajax.reload(null,true);
                                    }
                                });
                            }
                        }
                    }
                });
            });

        });
    </script>
@endpush

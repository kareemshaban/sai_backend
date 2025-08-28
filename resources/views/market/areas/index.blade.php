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
                <a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="{{ route('master.home') }}" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
                <a href="{{ route('master.city.all',["id"=>$city->id]) }}" class="breadcrumb-item">{{ $city->name }}</a>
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




{{-- success --}}

<div class="alert msg-alert bg-danger text-white alert-styled-right alert-dismissible" style="width:30% !important;display:none" id="error_layout">
	<span class="font-weight-semibold" id="error"></span>
</div>


<div class="content " >
        <!-- Basic datatable -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">{{ $page_name }}</h5>
                {{-- <button type="button" class="{{ app()->getLocale() == "en" ? "btn-color-right ui-button jui-button-icon-right" : "btn-color-left ui-button jui-button-icon-left" }}" data-fouc=""><span class="ui-button-icon ui-icon icon-plus22"></span><span class="ui-button-icon-space"> </span>{{ trans('dashboard.Add') }}</button> --}}

                @if (Auth::user()->can('add-city'))
                <div class="my-sm-auto ml-sm-auto mb-3 mb-sm-0">
                    <a type="button" href="{{  route('master.area.create',["id"=>$city->id]) }}" class="{{ app()->getLocale() == "en" ? "btn-color-right  jui-button-icon-right" : "btn-color-left  jui-button-icon-left" }} btn w-100 w-sm-auto btn-grad">
                        {{ trans('dashboard.Add') }} <i class="ph-circles-three-plus"></i>
                    </a>
                </div>
                @endif


            </div>
            <div class="table-responsive">
                <table id="areas-table" class="table datatable-basic">
                    <input type="hidden" id="city_id" name="city_id" value="{{ $city->id }}"/>
                    <thead>
                        <tr>
                            <th>{{ trans('dashboard.id') }}</th>
                            <th>{{ trans('dashboard.name') }}</th>
                            <th>{{ trans('dashboard.active') }}</th>
                            <th class="text-center">{{ trans('dashboard.actions') }}</th>
                        </tr>

                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- /basic datatable #000119 #0d32ec -->
</div>


@endsection

@push('scripts')

<script>
    $(function() {
        var base_url = '<?php echo url('/'); ?>';
        $('#areas-table').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            paging : true,
            pageLength : 25,
            orderable: false,
            dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
            language: {
                search: '<span>{{ trans('dashboard.filter') }}:</span> _INPUT_',
                searchPlaceholder: '{{ trans('dashboard.type_search') }}',
                lengthMenu: '<span>{{ trans('dashboard.show') }}:</span> _MENU_',
                paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
            },
            ajax: {
                type: 'GET',
                url: base_url+'/master/area/all/'+$('#city_id').val(),
            },
            deferRender : true,
            columnDefs: [{
                "targets": "_all"
            }],
            columns: [
                { data: 'id' },
                { data: 'name' },
                { data: 'active', className: 'center-txt' },
                {
                    data: 'action',
                    name: 'action',
                    orderable: true,
                    searchable: true,
                    className: 'center-txt',
                }
            ]
        });
    });
</script>


<script>
    $('.table').on('click','.delete-btn',function(){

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
            callback: function (result) {
                if(result){

                    $.ajax({
                            url: base_url+'/master/area/delete/'+id,
                            type: 'get',
                            dataType: 'json',
                            success: function(data)
                            {
                                if(data["success"]){

                                        new Noty({
                                            text: data['message'],
                                            type: 'success'
                                        }).show();

                                    window.location.reload();
                                }
                                else{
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

$('.table').on('click','.activate-btn',function(){

    var id = $(this).attr('id').split('_')[1];
    var base_url = '<?php echo url('/'); ?>';

        $.ajax({
                url: base_url+'/master/area/activate/'+id,
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    $('#ajax-loading').html('<div class="spinner"></div>');
                },
                success: function(data)
                {

                    if(data["success"]){

                        new Noty({
                            text: data['message'],
                            theme: 'bg-teal',

                        }).show();

                        $('#ajax-loading').html('');
                        $('.table').DataTable().ajax.reload(null,true);

                    }
                    else{
                        new Noty({
                                text: data['message'],
                                type: 'error'
                            }).show();
                    }

                }
        });

});

</script>

@endpush







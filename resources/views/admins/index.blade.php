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

                <div class="my-sm-auto ml-sm-auto mb-3 mb-sm-0">

                    @if (Auth::user()->can('add-admin'))
                    <a type="button" href="{{ route('admin.admin.create') }}" class="{{ app()->getLocale() == "en" ? "btn-color-right  jui-button-icon-right" : "btn-color-left  jui-button-icon-left" }} btn w-100 w-sm-auto add-btn">{{ trans('dashboard.Add') }} <i class="icon-add"></i></a>
                    @endif 

                    @if (Auth::user()->can('add-role'))
                    <a type="button" style="{{ app()->getLocale() == "en" ? 'margin-right: 1%;' : 'margin-left: 1%;'}}" href="{{ route('admin.roles.index') }}" class="{{ app()->getLocale() == "en" ? "btn-color-right  jui-button-icon-right" : "btn-color-left  jui-button-icon-left" }} btn w-100 w-sm-auto btn-grad">{{ trans('dashboard.add_role') }} <i class="ph-circles-three-plus"></i> </a>
                    @endif
                </div>

            </div>

            <table  class="users-table table ">
                <thead>

                    <tr>
                        <th>{{ trans('dashboard.id') }}</th>
                        <th>{{ trans('dashboard.name') }}</th>
                        <th>{{ trans('dashboard.email') }}</th>
                        <th>{{ trans('dashboard.created_at') }}</th>
                        <th>{{ trans('dashboard.statue') }}</th>
                        <th class="text-center">{{ trans('dashboard.actions') }}</th>
                    </tr>

                </thead>
                <tbody>
                </tbody>
            </table>

        </div>







        <!-- /basic datatable -->
</div>


@endsection

@push('scripts')

    <script>
        $(function() {
            $('.users-table').DataTable({
                autoWidth: false,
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
                ajax: '{!! route('admin.admins') !!}',
                deferRender : true,
                columns: [
                    { data: 'id' },
                    { data: 'name'},
                    { data: 'email' },
                    { data: 'created_at' },
                    { data: 'active' },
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
                            url: base_url+'/admin/admin/delete/'+id,
                            type: 'GET',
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
            console.log($(this).attr('id'));

                $.ajax({
                        url: base_url+'/admin/blocked/'+id,
                        type: 'GET',
                        dataType: 'json',
                        beforeSend: function() {
                            $('#ajax-loading').html('<div class="spinner"></div>');
                        },
                        success: function(data)
                        {

                            if(data["success"]){

                                console.log("trrrrrrrrr");

                                new Noty({
                                    text: data['message'],
                                    theme: 'bg-teal',

                                }).show();

                                if(data['active'] == 1)
                                {
                                    $('#blocked-badge').addClass('ph-user-minus');
                                }
                                else{
                                    $('#blocked-badge').addClass('ph-user-plus');
                                }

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







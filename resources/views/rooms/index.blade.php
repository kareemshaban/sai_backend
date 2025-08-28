@extends('layout.app')
<style>
    .center-txt{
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
                <table id="tags-table" class="table datatable-basic">

                    <thead>
                        <tr>
                            <th>{{ trans('dashboard.id') }}</th>
                            <th>{{ trans('dashboard.reference_id') }}</th>
                            <th>{{ trans('dashboard.chat_name') }}</th>
                             <th>{{ trans('dashboard.room_level') }}</th>
                            <th>{{ trans('dashboard.chat_image') }}</th>
                            <th>{{ trans('dashboard.owner') }}</th>
                            <th>{{ trans('dashboard.tag') }}</th>
                            <th>{{ trans('dashboard.country') }}</th>
                            <th>{{ trans('dashboard.members_count') }}</th>
                            <th>{{ trans('dashboard.reports') }}</th>
                            <th>{{ trans('dashboard.total_gold') }}</th>
                            <th>{{ trans('dashboard.created_at') }}</th>
                            <th class="text-center">{{ trans('dashboard.actions') }}</th>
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
            $('#tags-table').DataTable({
                processing: true,
                serverSide: true,
                bDestroy: true,
                paging : true,
                pageLength : 25,
                order: [[0, 'desc']],
                dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
                language: {
                    search: '<span>{{ trans('dashboard.filter') }}:</span> _INPUT_',
                    searchPlaceholder: '{{ trans('dashboard.type_search') }}',
                    lengthMenu: '<span>{{ trans('dashboard.show') }}:</span> _MENU_',
                    paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
                },
                ajax: '{!! route('admin.rooms') !!}',
                deferRender : true,
                columns: [
                    { data: 'id' },
                    { data: 'reference_id', className: 'center-txt'},
                    { data: 'room_name', className: 'center-txt' },
                    { data: 'room_level_id', className: 'center-txt' },
                    { data: 'room_image' , className: 'center-txt'},
                    { data: 'owner_id', className: 'center-txt' },
                    { data: 'tag_id', className: 'center-txt' },
                    { data: 'country', className: 'center-txt'},
                    { data: 'members_count', className: 'center-txt' },
                    { data: 'reports', className: 'center-txt' },
                    { data: 'total_gold', className: 'center-txt' },
                    { data: 'created_at', className: 'center-txt'},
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
                                url: base_url+'/admin/room-delete/'+id,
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

@endpush






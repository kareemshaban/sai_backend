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
                <a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="{{ route('market.home',["slug"=>$market->slug]) }}" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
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

            <table  class="users-table table ">
                <thead>
                  <input type="hidden" name="slug" id="slug" value="{{ $market->slug }}" />
                    <tr>
                        <th>{{ trans('dashboard.id') }}</th>
                        <th>{{ trans('dashboard.name') }}</th>
                        <th>{{ trans('dashboard.phone') }}</th>
                        <th>{{ trans('dashboard.email') }}</th>
                        <th>{{ trans('dashboard.created_at') }}</th>
                        <th>{{ trans('dashboard.orders') }}</th>
                        <th>{{ trans('dashboard.active') }}</th>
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
            var base_url = '<?php echo url('/'); ?>';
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
                ajax: {
                    type : 'get',
                    url : base_url+'/market/'+$('#slug').val()+'/customer/all'
                },
                deferRender : true,
                columns: [
                    { data: 'id' },
                    { data: 'name'},
                    { data: 'phone' },
                    { data: 'email' },
                    { data: 'created_at' },
                    { data: 'orders' },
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
    
@endpush







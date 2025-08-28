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
                    <a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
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


            </div>
            <div class="table-responsive">
                <table id="tags-table" class="table datatable-basic">
                    <input type="hidden" name="slug" id="slug" value="{{ $market->slug }}" />
                    <thead>
                        <tr>
                            <th>{{ trans('dashboard.id') }}</th>
                            <th>{{ trans('dashboard.name') }}</th>
                            <th class="text-center">{{ trans('dashboard.custom/fix') }}</th>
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
            var base_url = '<?php echo url('/'); ?>';
            $('#tags-table').DataTable({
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
                ajax: {
                    type : 'get',
                    url : base_url+'/market/'+$('#slug').val()+'/category/all'
                },
                deferRender: true,
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'active',
                        className: 'center-txt'
                    }
                ]
            });
        });
    </script>


    <script>
        $('.table').on('click', '.activate-btn', function() {

            var id = $(this).attr('id').split('_')[1];

            var base_url = '<?php echo url('/'); ?>';
            console.log($(this).attr('id'));

            $.ajax({
                url: base_url + '/market/'+$('#slug').val()+'/category/customize/' + id,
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
@endpush

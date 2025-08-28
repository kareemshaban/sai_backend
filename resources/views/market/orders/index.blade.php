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
                <a href="{{ route('admin.market.home') }}" class="breadcrumb-item">{{ trans('market.home') }}</a>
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
            	  <!-- Invoice archive -->
					<div class="card">
						<div class="card-header bg-transparent header-elements-inline">
							<h6 class="card-title">{{ $page_name }}</h6>
							<input type="hidden" id="statue" name="statue" value="{{ $statue }}">
                            <input type="hidden" id="slug" name="statue" value="{{ $market->slug }}">
						</div>

						<table id="orders-table" class="table table-lg invoice-archive">
							<thead>

								<tr>
                                        <th>{{ trans('market.id') }}</th>
                                        <th>{{ trans('market.user_info') }}</th>
                                        <th>{{ trans('market.statue') }}</th>
                                        <th>{{ trans('market.payment_statue') }}</th>
                                        <th>{{ trans('market.total_cost') }}</th>
                                        <th>{{ trans('market.created_at') }}</th>
                                        <th class="text-center">{{ trans('market.actions') }}</th>
					            </tr>

							</thead>
							<tbody>

				            </tbody>
			            </table>
					</div>
					<!-- /invoice archive -->
            <!-- /basic datatable -->

    </div>
@endsection
@push('scripts')
<script>
    $(function() {
        var base_url = '<?php echo url('/'); ?>';
        $('#orders-table').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            paging : true,
            pageLength : 25,
            order: [[0, 'desc']] ,
            dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
            language: {
                search: '<span>{{ trans('market.filter') }}:</span> _INPUT_',
                searchPlaceholder: '{{ trans('market.type_search') }}',
                lengthMenu: '<span>{{ trans('market.show') }}:</span> _MENU_',
                paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
            },
            ajax: {
                type: "GET",
                url: base_url+'/admin/market/order/'+$('#statue').val(),
            },
            deferRender : true,
            columns: [
                { data: 'id' },
                { data: 'user_id'},
                { data: 'status' },
                { data: 'payment' },
                { data: 'total_cost' },
                { data: 'created_at' },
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
    $('.table').on('click', '.delete-btn', function() {

        var id = $(this).attr('id').split('_')[1];
        var base_url = '<?php echo url('/'); ?>';
        console.log($(this).attr('id'));

        bootbox.confirm({
            title: '{!! trans('market.confirm_delete') !!}',
            message: '{!! trans('market.confirm_delete_msg') !!}',
            buttons: {
                confirm: {
                    label: '{!! trans('market.yes') !!}',
                    className: 'btn-primary'
                },
                cancel: {
                    label: '{!! trans('market.cancel') !!}',
                    className: 'btn-link'
                }
            },
            callback: function(result) {
                if (result) {

                    $.ajax({
                        url: base_url + '/admin/market/order/delete/' + id,
                        type: 'get',
                        dataType: 'json',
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
                }
            }
        });
    });
</script>

@endpush



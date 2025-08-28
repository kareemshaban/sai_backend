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
                {{-- <button type="button" class="{{ app()->getLocale() == "en" ? "btn-color-right ui-button jui-button-icon-right" : "btn-color-left ui-button jui-button-icon-left" }}" data-fouc=""><span class="ui-button-icon ui-icon icon-plus22"></span><span class="ui-button-icon-space"> </span>{{ trans('dashboard.Add') }}</button> --}}

            </div>

           <div class="table-responsive">  
            <table  class="users-table table">
                <thead>

                    <tr>
                        <th>{{ trans('dashboard.id') }}</th>
                        <th>{{ trans('dashboard.name') }}</th>
                        <th>{{ trans('dashboard.gold_value') }}</th>
                        <th>{{ trans('dashboard.reference_id') }}</th>
                        <th>{{ trans('dashboard.phone') }}</th>
                        <th>{{ trans('dashboard.profile_img') }}</th>
                        <th>{{ trans('dashboard.created_at') }}</th>
                        <th>{{ trans('dashboard.statue') }}</th>
                          <th>{{ trans('dashboard.reports') }}</th>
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
            $('.users-table').DataTable({
                autoWidth: false,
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
                ajax: '{!! route('admin.users') !!}',
                deferRender : true,
                columns: [
                    { data: 'id' },
                    { data: 'name'},
                    { data: 'gold_value'},
                    { data: 'reference_id'},
                    { data: 'phone' },
                    { data: 'profile_img' },
                    { data: 'created_at' },
                    { data: 'active' },
                    { data: 'reports' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true,
                      className: 'center-txt'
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
                        url: base_url+'/admin/user-delete/'+id,
                        type: 'GET',
                        dataType: 'json',
                            success: function(data)
                            {
                                
                                
                                  new Noty({
                                                text: data['message'],
                                                type: 'success'
                                            }).show();

                                        window.location.reload();
                            }
                        });
                }
            }
        });
    });

</script>

<script>
      
      $(function() {
          
         $('.table').on('click','.edit-btn',function(){
             
                var user_id = $(this).attr('id').split('_')[1];
                var base_url = '<?php echo url('/'); ?>';
                var gold_val = $('#gold_val_user_'+user_id).val();
               
                bootbox.dialog({
                        title: '{!! trans("dashboard.edit_gold") !!}',
                        message: `<form action="">` +
                                    `<div class="row mb-3">` +

                                     `<label class="col-md-4 col-form-label">{!! trans("dashboard.youre_balance") !!}</label>` +
                                        `<div class="col-md-8 mb-3">` +
                                        
                                            `<input type="number"  value=`+gold_val+`  class="form-control" readonly>` +
                                            
                                        `</div>` +

                                        
                                        `<label class="col-md-2 col-form-label mb-3">{!! trans("dashboard.gold_value") !!}</label>` +
                                        `<div class="col-md-8 mb-3">` +
                                         
                                            `<input id="gold_val" name="gold_val"  type="number" placeholder="Enter gold value" min="0" oninput="this.value = Math.abs(this.value)"  class="form-control">` +
                                            
                                        `</div>` +
                                    `</div>` +
                                `</form>`,
                        buttons: {
                            success: {
                                label: 'Save',
                                className: 'btn-success',
                                callback: function () {
                                    
                                    const gold_val = document.querySelector('input[name="gold_val"]').value;
                                    // console.log(answer);
                                    
                                      $.ajax({
                                        url: base_url+'/admin/update-gold/'+user_id,
                                        type: 'POST',
                                        dataType: 'json',
                                        data: {
                                                "_token": "{{ csrf_token() }}",
                                                id: user_id,
                                                gold_value: gold_val,
                                            },
                                            success: function(data)
                                            {
                                               
                                                     new Noty({
                                                        text: data['message'],
                                                        type: 'success'
                                                    }).show();
        
                                                window.location.reload();
                                              
                                            }
                                        });
                                    
                                    // const name = document.querySelector('#name').value;
                                    // const answer = document.querySelector('input[name="awesomeness"]:checked').value;
                                    // bootbox.alert({
                                    //     title: 'Hello ' + name + '!',
                                    //     message: 'You have chosen <strong>' + answer + '</strong>.'
                                    // });
                                }
                            }
                        }
                    }
                );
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







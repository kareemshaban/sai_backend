

<?php $__env->startSection('content'); ?>

<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                <?php echo e($page_name); ?>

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
                <a href="#" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                <span class="breadcrumb-item active-page"><?php echo e($page_name); ?></span>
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
                <h5 class="card-title"><?php echo e($page_name); ?></h5>
            </div>

            <table  class="notifications-table table ">
                <thead>
                    <tr>
               
                        <th><?php echo e(trans('dashboard.notification_title')); ?></th>
                        <th><?php echo e(trans('dashboard.received_at')); ?></th>
                        <th><?php echo e(trans('dashboard.read_at')); ?></th>
                        <th class="text-center"><?php echo e(trans('dashboard.actions')); ?></th>
                    </tr>

                </thead>
                <tbody>
                </tbody>
            </table>

        </div>

        <!-- /basic datatable -->
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

    <script>
        $(function() {
            $('.notifications-table').DataTable({
                autoWidth: false,
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all"
                }],
                processing: true,
                serverSide: true,
                bDestroy: true,
                paging : true,
                pageLength : 25,
                order: [[1, 'desc']],
                dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
                language: {
                    search: '<span><?php echo e(trans('dashboard.filter')); ?>:</span> _INPUT_',
                    searchPlaceholder: '<?php echo e(trans('dashboard.type_search')); ?>',
                    lengthMenu: '<span><?php echo e(trans('dashboard.show')); ?>:</span> _MENU_',
                    paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
                },
                ajax: '<?php echo route('admin.all.notifications'); ?>',
                deferRender : true,
                columns: [
                   
                    { data: 'data'},
                    { data: 'created_at' },
                    { data: 'read_at',className: 'center-txt' },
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
                title: '<?php echo trans('dashboard.confirm_delete'); ?>',
                message: '<?php echo trans('dashboard.confirm_delete_msg'); ?>',
                buttons: {
                    confirm: {
                        label: '<?php echo trans('dashboard.yes'); ?>',
                        className: 'btn-primary'
                    },
                    cancel: {
                        label: '<?php echo trans('dashboard.cancel'); ?>',
                        className: 'btn-link'
                    }
                },
                callback: function (result) {
                    if(result){

                            $.ajax({
                            url: base_url+'/admin/delete-notification/'+id,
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

<?php $__env->stopPush(); ?>







<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\notifications\all_notifications.blade.php ENDPATH**/ ?>
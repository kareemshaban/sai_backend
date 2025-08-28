<style>
    .center-txt {
        text-align: center;
    }
</style>
<?php $__env->startSection('content'); ?>
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    <?php echo e($page_name); ?>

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
                    <a href="#" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                    <span class="breadcrumb-item active-page"><?php echo e($page_name); ?></span>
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
                <h5 class="card-title"><?php echo e($page_name); ?></h5>
                


            </div>
            <div class="table-responsive">
                <table id="tags-table" class="table datatable-basic">
                    <input type="hidden" name="slug" id="slug" value="<?php echo e($market->slug); ?>" />
                    <thead>
                        <tr>
                            <th><?php echo e(trans('dashboard.id')); ?></th>
                            <th><?php echo e(trans('dashboard.name')); ?></th>
                            <th class="text-center"><?php echo e(trans('dashboard.custom/fix')); ?></th>
                        </tr>

                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>


        <!-- /basic datatable -->
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
                    search: '<span><?php echo e(trans('dashboard.filter')); ?>:</span> _INPUT_',
                    searchPlaceholder: '<?php echo e(trans('dashboard.type_search')); ?>',
                    lengthMenu: '<span><?php echo e(trans('dashboard.show')); ?>:</span> _MENU_',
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\categories\index.blade.php ENDPATH**/ ?>
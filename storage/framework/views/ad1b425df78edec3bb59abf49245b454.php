<style>
    .center-txt{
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

            <a href="#page_header" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

    </div>

    <div class="page-header-content d-lg-flex border-top">
        <div class="d-flex">
            <div class="breadcrumb py-2">
                <a href="<?php echo e(route('admin.market.home')); ?>" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="<?php echo e(route('admin.market.home')); ?>" class="breadcrumb-item"><?php echo e(trans('market.home')); ?></a>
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

                <div class="my-sm-auto ml-sm-auto mb-3 mb-sm-0">
                    <a type="button" href="<?php echo e(route('admin.market.product.create')); ?>" class="<?php echo e(app()->getLocale() == "en" ? "btn-color-right  jui-button-icon-right" : "btn-color-left  jui-button-icon-left"); ?> btn w-100 w-sm-auto btn-grad">
                        <?php echo e(trans('market.Add')); ?> <i class="ph-circles-three-plus"></i>
                    </a>
                </div>

            </div>
            <div class="table-responsive">
                <table id="markets-table" class="table datatable-basic">
                    <thead>
                        <input  type="hidden" name="slug" id="slug" value="<?php echo e($slug); ?>"/>
                        <tr>
                            <th><?php echo e(trans('market.id')); ?></th>
                            <th><?php echo e(trans('market.name')); ?></th>
                            <th><?php echo e(trans('market.image')); ?></th>
                            <th><?php echo e(trans('market.sku')); ?></th>
                            <th><?php echo e(trans('market.state')); ?></th>
                            <th class="text-center"><?php echo e(trans('market.price')); ?></th>
                            <th class="text-center"><?php echo e(trans('market.sale_price')); ?></th>
                            <th class="text-center"><?php echo e(trans('market.quantity')); ?></th>
                            <th class="text-center"><?php echo e(trans('market.created_at')); ?></th>
                            <th class="text-center"><?php echo e(trans('market.actions')); ?></th>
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
            $('#markets-table').DataTable({
                processing: true,
                serverSide: true,
                bDestroy: true,
                paging : true,
                pageLength : 25,
                order: [[0, 'desc']] ,
                dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
                language: {
                    search: '<span><?php echo e(trans('market.filter')); ?>:</span> _INPUT_',
                    searchPlaceholder: '<?php echo e(trans('market.type_search')); ?>',
                    lengthMenu: '<span><?php echo e(trans('market.show')); ?>:</span> _MENU_',
                    paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
                },
                ajax: {
                    type : 'get',
                    url : base_url+'/admin/market/product/all'
                },
                deferRender : true,
                columns: [
                    { data: 'id',className: 'center-txt', },
                    { data: 'name',className: 'center-txt',},
                    { data: 'image',className: 'center-txt',},
                    { data: 'sku',className: 'center-txt', },
                    { data: 'state',className: 'center-txt', },
                    { data: 'buy_price',className: 'center-txt', },
                    { data: 'offer_price',className: 'center-txt', },
                    { data: 'quantity',className: 'center-txt', },
                    { data: 'created_at',className: 'center-txt', },
                    {
                        data: 'actions',
                        name: 'actions',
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
                title: '<?php echo trans('market.confirm_delete'); ?>',
                message: '<?php echo trans('market.confirm_delete_msg'); ?>',
                buttons: {
                    confirm: {
                        label: '<?php echo trans('market.yes'); ?>',
                        className: 'btn-primary'
                    },
                    cancel: {
                        label: '<?php echo trans('market.cancel'); ?>',
                        className: 'btn-link'
                    }
                },
                callback: function (result) {
                    if(result){

                        $.ajax({
                                url: base_url+'/admin/market/product/delete/'+id,
                                type: 'get',
                                dataType: 'json',
                                success: function(data)
                                {
                                    if(data["success"]){

                                        new Noty({
                                            text: data['message'],
                                            type: 'success'
                                        }).show();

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
                    url: base_url+'/admin/market/product/active-category/'+id,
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

<?php $__env->stopPush(); ?>







<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\products\all-product.blade.php ENDPATH**/ ?>
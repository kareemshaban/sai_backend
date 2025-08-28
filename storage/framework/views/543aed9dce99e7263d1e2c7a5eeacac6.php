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
                <a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="<?php echo e(route('market.home',["slug"=>$market->slug])); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
                <a href="<?php echo e(route('market.cities',["slug"=>$market->slug])); ?>" class="breadcrumb-item"><?php echo e($city->name); ?></a>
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






<div class="alert msg-alert bg-danger text-white alert-styled-right alert-dismissible" style="width:30% !important;display:none" id="error_layout">
	<span class="font-weight-semibold" id="error"></span>
</div>


<div class="content " >
        <!-- Basic datatable -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><?php echo e($page_name); ?></h5>
                


            </div>
            <div class="table-responsive">
                <table id="areas-table" class="table datatable-basic">
                    <input type="hidden" id="city_id" name="city_id" value="<?php echo e($city->id); ?>"/>
                    <input type="hidden" name="slug" id="slug" value="<?php echo e($market->slug); ?>" />
                    <thead>
                        <tr>
                            <th><?php echo e(trans('dashboard.id')); ?></th>
                            <th><?php echo e(trans('dashboard.name')); ?></th>
                            <th><?php echo e(trans('dashboard.price')); ?></th>
                            <th><?php echo e(trans('dashboard.active')); ?></th>
                            <th class="text-center"><?php echo e(trans('dashboard.actions')); ?></th>
                        </tr>

                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- /basic datatable #000119 #0d32ec -->
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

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
                search: '<span><?php echo e(trans('dashboard.filter')); ?>:</span> _INPUT_',
                searchPlaceholder: '<?php echo e(trans('dashboard.type_search')); ?>',
                lengthMenu: '<span><?php echo e(trans('dashboard.show')); ?>:</span> _MENU_',
                paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
            },
            ajax: {
                    type : 'get',
                    url : base_url+'/market/'+$('#slug').val()+'/areas/'+$('#city_id').val()
                },
            deferRender : true,
            columnDefs: [{
                "targets": "_all"
            }],
            columns: [
                { data: 'id' },
                { data: 'name' },
                { data: 'price', className: 'center-txt' },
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


<?php $__env->stopPush(); ?>







<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\cities\areas.blade.php ENDPATH**/ ?>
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
                <a href="<?php echo e(route('admin.market.home')); ?>" class="breadcrumb-item"><?php echo e(trans('market.home')); ?></a>
                <a href="<?php echo e(route('admin.market.order.index',["type"=>$order->status])); ?>" class="breadcrumb-item"><?php echo e(trans('market.orders')); ?></a>
                <a href="<?php echo e(route('admin.market.order.index',["type"=>$order->status])); ?>" class="breadcrumb-item"><?php echo e("#".$order->id); ?></a>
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

<div class="content">
    <div class="row">
        <div class="col-lg-10">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><?php echo e($page_name); ?></h5>
                </div>

                <div class="card-body">

                    <form id="order-form" action="<?php echo e(route('admin.market.order.update',["id"=>$order->id])); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>



                        <div class="form-group mb-3">
                            <label class="mb-1"><?php echo e(trans('market.payment_statue')); ?><span class="text-danger">*</span></label>
                            <input type="hidden" id="payment_statue_input" value="<?php echo e($order->payment == 1 ? "paid" : "unpaid"); ?>">

                            <select id="payment-statue" name="payment_statue" class="form-control select" data-minimum-results-for-search="Infinity">
                                <option value="paid"><?php echo e(trans('market.paid')); ?></option>
                                <option value="unpaid"><?php echo e(trans('market.unpaid')); ?></option>
                            </select>

                        </div>



                        <div class="form-group mb-3">
                            <label class="mb-1"><?php echo e(trans('market.order_statue')); ?><span class="text-danger">*</span></label>
                            <input type="hidden" id="order_statue_input" value="<?php echo e($order->status); ?>">

                            <select id="order-statue" name="order_statue" class="form-control select" data-minimum-results-for-search="Infinity">
                                <option value="new_order"><?php echo e(trans('market.new_order')); ?></option>
                                <option value="under_preparation"><?php echo e(trans('market.under_preparation_orders')); ?></option>
                                <option value="ready_for_dispatch"><?php echo e(trans('market.ready_for_dispatch_orders')); ?></option>
                                <option value="in_delivery"><?php echo e(trans('market.delivery_orders')); ?></option>
                                <option value="finished"><?php echo e(trans('market.finished_orders')); ?></option>
                                <option value="canceled"><?php echo e(trans('market.cancelled_orders')); ?></option>
                            </select>

                        </div>

                        <div class="text-right mb-3">
                            <button type="submit" class="btn submit-btn"><?php echo e(trans('market.submit')); ?> <i class="icon-paperplane ml-2"></i></button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
    $(document).ready(function() {

        $('#payment-statue').select2({

        });
        $('#order-statue').select2({

        });

        $("#payment-statue").val($('#payment_statue_input').val()).trigger('change');
        $("#order-statue").val($('#order_statue_input').val()).trigger('change');
    });
</script>

<script>
    // Initialize
    $(document).ready(function() {
        $('#order-form').validate({
                ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
                errorClass: 'validation-invalid-label',
                successClass: 'validation-valid-label',
                validClass: 'validation-valid-label',
                highlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                unhighlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                success: function(label) {
                    label.addClass('validation-valid-label').text('Success.'); // remove to hide Success message
                },

                // Different components require proper error label placement
                errorPlacement: function(error, element) {

                    // Unstyled controls
                    if (element.parents().hasClass('form-check')) {
                        error.appendTo( element.closest('.form-check').parent() );
                    }

                    // Input with icons and Select2
                    else if (element.parents().hasClass('form-group-feedback') || element.hasClass('select2-hidden-accessible')) {
                        error.appendTo( element.parent() );
                    }

                    // Input group and custom controls
                    else if (element.parent().is('.custom-file, .custom-control') || element.parents().hasClass('input-group')) {
                        error.appendTo( element.parent().parent() );
                    }

                    // Other elements
                    else {
                        error.insertAfter(element);
                    }
                },
                rules: {
                    payment_statue: {
                        required: true,
                    },
                    order_statue: {
                        required: true,
                    },
                },
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\orders\edit.blade.php ENDPATH**/ ?>
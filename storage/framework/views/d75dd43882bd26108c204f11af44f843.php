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
                <a href="<?php echo e(route('admin.redeem.requests',["type"=>$redeem->statue])); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.redeem-requests')); ?></a>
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
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-header bg-transparent header-elements-sm-inline py-sm-0">
                        <h6 class="card-title py-sm-3"><?php echo e(trans('dashboard.request_id').': '.'#'.$redeem->id); ?>


                        </h6>

                    </div>


                    <div class="card-body tab-content">


                        <h4><?php echo e(trans('dashboard.user_details')); ?></h4>
                        <div class="card card-body ">
                            <div class="list-feed">



                                <div class="list-feed-item border-success">
                                    <?php echo e(trans('dashboard.user_name')); ?> : <strong><?php echo e($redeem->user->name); ?></strong>
                                </div>



                                <div class="list-feed-item border-success">
                                    <?php echo e(trans('dashboard.phone')); ?> : <strong><?php echo e($redeem->user->phone); ?></strong>
                                </div>


                                <div class="list-feed-item border-success">
                                    <?php echo e(trans('dashboard.reference_id')); ?> : <strong><?php echo e($redeem->user->reference_id); ?></strong>
                                </div>

                                <div class="list-feed-item border-success">
                                    <?php echo e(trans('dashboard.redeem_value')); ?> : <strong><?php echo e($redeem->redeem_value ." ".trans('dashboard.coin')); ?></strong>
                                </div>

                                <div class="list-feed-item border-success">
                                    <?php echo e(trans('dashboard.redeem_value_total')); ?> : <strong><?php echo e($total_value ." ".trans('dashboard.unit')); ?></strong>
                                </div>

                            </div>
                        </div>



                </div>


                    <div class="card-body tab-content">


                            <h4><?php echo e(trans('dashboard.transfer_details')); ?> <span class="badge bg-secondary"><?php echo e($redeem->transfer_type); ?></span> </h4>
                            <div class="card card-body ">
                                <div class="list-feed">

                                    <?php if($redeem->transfer_type == "bank"): ?>

                                    <div class="list-feed-item border-success">
                                        <?php echo e(trans('dashboard.holder_name')); ?> : <strong><?php echo e($redeem->account_info['name']); ?></strong>
                                    </div>

                                    <div class="list-feed-item border-success">
                                        <?php echo e(trans('dashboard.iban')); ?> : <strong><?php echo e($redeem->account_info['iban']); ?></strong>
                                    </div>

                                    <div class="list-feed-item border-success">
                                        <?php echo e(trans('dashboard.bank_name')); ?> : <strong><?php echo e($redeem->account_info['bank_name']); ?></strong>
                                    </div>

                                    <div class="list-feed-item border-success">
                                        <?php echo e(trans('dashboard.country')); ?> : <strong><?php echo e($redeem->account_info['country']); ?></strong>
                                    </div>

                                    <?php else: ?>

                                    <div class="list-feed-item border-success">
                                        <?php echo e(trans('dashboard.paypal_id')); ?> : <strong><?php echo e($redeem->account_info['paypal_id']); ?></strong>
                                    </div>

                                    <?php endif; ?>

                                </div>
                            </div>



                    </div>
                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\redeem-requests\view.blade.php ENDPATH**/ ?>
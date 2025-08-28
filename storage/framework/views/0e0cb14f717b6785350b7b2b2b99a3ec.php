<?php $__env->startSection('content'); ?>

<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                Home - <span class="fw-normal">Dashboard</span>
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
                <a href="#" class="breadcrumb-item">Home</a>
                <span class="breadcrumb-item active-page">Dashboard</span>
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


<!-- Content area -->
<div class="content">

    <!-- Simple statistics -->


    <div class="row">

        <div class="col-sm-6 col-xl-3">
            <div class="card card-body">
                <div class="d-flex align-items-center">
                    <i class="statistics ph-users-three ph-2x text-indigo me-3"></i>

                    <div class="flex-fill text-end">
                        <h4 class="mb-0"><?php echo e($userCount); ?></h4>
                        <span class="text-muted"><?php echo e(trans('dashboard_mazad.members')); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-fill">
                        <h4 class="mb-0"><?php echo e($chatCount); ?></h4>
                        <span class="text-muted"><?php echo e(trans('dashboard.chatrooms')); ?></span>
                    </div>

                    <i class="statistics  ph ph-chat-circle-dots ph-2x text-primary ms-3" ></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-fill">
                        <h4 class="mb-0"><?php echo e($tagCount); ?></h4>
                        <span class="text-muted"><?php echo e(trans('dashboard.tags')); ?></span>
                    </div>

                    <i class="statistics ph ph-hash ph-2x text-primary ms-3"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-fill">
                        <h4 class="mb-0"><?php echo e($giftCount); ?></h4>
                        <span class="text-muted"><?php echo e(trans('dashboard.gifts')); ?></span>
                    </div>

                    <i class="statistics ph ph-gift ph-2x text-danger ms-3" ></i>
                </div>
            </div>
        </div>
    </div>



</div>
<!-- /content area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views/home.blade.php ENDPATH**/ ?>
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
                <a href="" class="breadcrumb-item"><i class="ph-house"></i></a>
                <a href="<?php echo e(route('master.home')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.home')); ?></a>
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


            		<!-- Table header styling -->
					<div class="card">


						<div class="table-responsive">
							<table class="table">
                                <thead>
                                    <tr class="bg-primary widget-color text-white">
                                        <th><?php echo e(trans("dashboard.id")); ?></th>
                                        <th><?php echo e(trans("dashboard.name")); ?></th>
                                        <th><?php echo e(trans("dashboard.statue")); ?></th>
                                        <th><?php echo e(trans("dashboard.created_at")); ?></th>
                                        <th class="text-center"><?php echo e(trans("dashboard.actions")); ?></th>
                                    </tr>
                                </thead>


                                    <tbody>

                                        <?php $__currentLoopData = $payment_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($type->id); ?></td>
                                            <td><?php echo e($type->name); ?></td>
                                            <td><?php echo e($type->is_active == 1 ? trans('dashboard.disable') : trans('dashboard.enable')); ?></td>
                                            <td><?php echo e($type->created_at); ?></td>
                                            <td class="text-center">
                                                <?php if(Auth::user()->can('edit-payment')): ?>
                                                    <div class="list-icons">


                                                        <a href="<?php echo e(route('master.set.statue',["statue"=>'enable',"id"=>$type->id])); ?>" class="badge <?php echo e($type->is_active == 0 ? 'bg-success' : 'bg-danger'); ?>"><?php echo e($type->is_active == 0 ? trans('dashboard.set-enable') : trans('dashboard.set-disable')); ?></a>
                                                        <a href="<?php echo e(route('master.payment.edit',$type->id)); ?>" class="badge bg-success"><?php echo e(trans("dashboard.edit")); ?></a>

                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </tbody>

							</table>
						</div>
					</div>
					<!-- /table header styling -->
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('master.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\payments_type\index.blade.php ENDPATH**/ ?>
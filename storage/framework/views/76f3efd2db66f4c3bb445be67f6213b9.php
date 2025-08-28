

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
                
                <div class="table-responsive">
							<table class="table">
								<thead>
									<tr class="bg-indigo text-white">
									 <th><?php echo e(trans("dashboard.id")); ?></th>
                                        <th><?php echo e(trans("dashboard.name")); ?></th>
                                        <th><?php echo e(trans("dashboard.created_at")); ?></th>
                                        <th class="text-center"><?php echo e(trans("dashboard.actions")); ?></th>
									</tr>
								</thead>
								<tbody>
								   <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($page->id); ?></td>
                                            <td><?php echo e($page->name); ?></td>
                                            <td><?php echo e($page->created_at); ?></td>
                                            <td class="text-center">
                                                <a href="<?php echo e(route('admin.page.edit',$page->id)); ?>" class="text-indigo">
													<i class="ph-gear"></i>
												</a>

                                            </td>
                                        </tr>
                                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</tbody>
							</table>
						</div>

               
            </div>
            <!-- /basic datatable -->
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views/app-pages/index.blade.php ENDPATH**/ ?>
<?php $__env->startSection('content'); ?>

    <!-- Content area -->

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
                    
                    <?php if(Auth::user()->can('add-role')): ?>
                     <div class="my-sm-auto ml-sm-auto mb-3 mb-sm-0">
                        <a type="button" href="<?php echo e(route('admin.new.role')); ?>" class="<?php echo e(app()->getLocale() == "en" ? "btn-color-right  jui-button-icon-right" : "btn-color-left  jui-button-icon-left"); ?> btn w-100 w-sm-auto btn-grad"><?php echo e(trans('dashboard.Add')); ?> <i class="ph-circles-three-plus"></i> </a>
                    </div>
                    <?php endif; ?>
                    
                    
                </div>
            <div class="table-responsive">
                <table id="categories-table" class="table datatable-basic">
                    <thead>

                        <tr>
                            <th><?php echo e(trans('dashboard.id')); ?></th>
                            <th><?php echo e(trans('dashboard.role')); ?></th>
                            <th class="text-center"><?php echo e(trans('dashboard.actions')); ?></th>
                        </tr>

                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <tr>
                                <td><?php echo e($role->id); ?></td>
                                <td><?php echo e($role->name); ?></td>
                                <td class="text-center">
                                    <div class="list-icons">
                                        <?php if(auth()->user()->can('edit-role')): ?> 
                                        <a href="<?php echo e(route('admin.roles.show',$role->id)); ?>"  class="list-icons-item text-teal"><i class="ph ph-eye"></i></a>
                                        
                                        <?php if($role->id != '3'): ?>
                                          <a href="<?php echo e(route('admin.new.edit.role',$role->id)); ?>"    class="list-icons-item text-primary"><i class="ph ph-pencil-line"></i></a>
                                        <?php endif; ?>

                                        <?php endif; ?> 


                                        <?php if(auth()->user()->can('delete-role')): ?> 
                                        
                                        <?php if($role->id != '3'): ?>
                                        <a href="<?php echo e(route('admin.roles.delete',$role->id)); ?>"  class="list-icons-item text-danger delete-btn"><i class="ph ph-trash"></i></a>
                                        <?php endif; ?>

                                        <?php endif; ?> 
                                    </div>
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

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\roles\index.blade.php ENDPATH**/ ?>
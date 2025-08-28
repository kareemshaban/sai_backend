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
                <a href="<?php echo e(route('admin.market.home')); ?>" class="breadcrumb-item"><?php echo e(trans('market.home')); ?></a>
                <a href="<?php echo e(route('admin.market.product.all')); ?>" class="breadcrumb-item"><?php echo e($product->name); ?></a>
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

    <!-- Content area -->
    <div class="content">

        <!-- Inner container -->
        <div class="d-flex align-items-stretch align-items-lg-start flex-column flex-lg-row">

            <!-- Left content -->
            <div class="flex-1 order-2 order-lg-1" style="margin-right: 2%">

                <!-- Task overview -->
                <div class="card">
                    <div class="card-header header-elements-lg-inline">
                        <h5 class="card-title">#<?php echo e($product->id); ?>: <?php echo e($product->name); ?></h5>

                    </div>

                    <div class="card-body">

                        <h6 class="font-weight-semibold"><?php echo e(trans('market.description')); ?></h6>
                        <p class="mb-3"><?php echo $product->description; ?></p>

                        <h6 class="font-weight-semibold"><?php echo e(trans('market.product_options')); ?>

                            <?php echo e('(' . trans('market.required') . ')'); ?></h6>

                        <?php $__currentLoopData = $product->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($option->type == 'select'): ?>
                                <h6> <strong><?php echo e($option->name . ' : '); ?></strong>

                                    <?php $__currentLoopData = $option->option_values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo e($value->name . ' ,'); ?>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </h6>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <div class="table-responsive border rounded mb-3">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><?php echo e(trans('market.description')); ?></th>
                                        <th><?php echo e(trans('market.price')); ?></th>
                                        <th><?php echo e(trans('market.quantity')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php $__currentLoopData = $quantities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php

                                            $values = [];
                                            $keys = collect($option_data->option_value_id)->keys();

                                            foreach ($keys as $key) {
                                                $value = collect($option_data->option_value_id)[$key];
                                                $option_val = App\Models\OptionValue::find($key)->name;
                                                $option_name = App\Models\Option::find($value)->name;

                                                array_push($values, ['value' => $option_val]);
                                            }

                                        ?>

                                        <tr>
                                            <td><?php echo e($option_data->id); ?></td>
                                            <td><span class="font-weight-semibold">
                                                    <?php $__currentLoopData = $values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php echo e($value['value']); ?>

                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </span></td>
                                            <td>
                                                <?php echo e($option_data->buy_price . ' ' . trans('market.qar')); ?>

                                            </td>
                                            <td><?php echo e($option_data->qnt == -1 ? trans('market.unlimited') : $option_data->qnt); ?>

                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </tbody>
                            </table>
                        </div>



                        <h6 class="font-weight-semibold"><?php echo e(trans('market.product_options')); ?>

                            <?php echo e('(' . trans('market.optional') . ')'); ?></h6>

                        <div class="table-responsive border rounded mb-3">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><?php echo e(trans('market.name')); ?></th>
                                        <th><?php echo e(trans('market.price')); ?></th>
                                        <th><?php echo e(trans('market.quantity')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php $__currentLoopData = $product->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($option->type == 'checkbox'): ?>
                                            <tr>
                                                <td><?php echo e($option->id); ?></td>
                                                <td><span class="font-weight-semibold"><?php echo e($option->name); ?></span></td>
                                                <td>
                                                    <?php echo e($option->price); ?> <?php echo e(trans('market.qar')); ?>

                                                </td>
                                                <td>-</td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                    </div>


                </div>
                <!-- /task overview -->




            </div>
            <!-- /left content -->


            <!-- Right sidebar component -->
            <div
                class="sidebar sidebar-light bg-transparent sidebar-component sidebar-component-right wmin-lg-350 border-0 shadow-none order-1 order-lg-2 sidebar-expand-lg">

                <!-- Sidebar content -->
                <div class="sidebar-content">

                    <!-- product details -->
                    <div class="card">
                        <div class="card-header bg-transparent">
                            <span class="card-title font-weight-semibold"><?php echo e(trans('market.product_details')); ?></span>
                        </div>

                        <table class="table table-borderless table-xs my-2">
                            <tbody>
                                <tr>
                                    <td><i class="icon-briefcase mr-2"></i> <?php echo e(trans('market.name')); ?>:</td>
                                    <td class="text-right"><?php echo e($product->name); ?></td>
                                </tr>
                                <tr>
                                    <td><i class="icon-circles2 mr-2"></i> <?php echo e(trans('market.statue')); ?> : </td>
                                    <td class="text-right">
                                        <?php if($product->state == 'offline'): ?>
                                            <span class="badge  mr-2 bg-danger border-danger"
                                                style="color:white;"><?php echo e(trans('market.' . $product->state)); ?></span>
                                        <?php else: ?>
                                            <span class="badge mr-2 bg-success border-success"
                                                style="color:white;"><?php echo e(trans('market.' . $product->state)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td><i class="icon-color-sampler mr-2"></i> <?php echo e(trans('market.category')); ?>:</td>
                                    <td class="text-right"><?php echo e($product->category != null ? $product->category->name : trans('market.no_category')); ?></td>
                                </tr>

                                <tr>
                                    <td><i class="icon-price-tags2 mr-2"></i> <?php echo e(trans('market.offer_price')); ?></td>
                                    <td class="text-right"><a
                                            href="#"><?php echo e($product->sale_price); ?></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td><i class="icon-alarm-add mr-2"></i> <?php echo e(trans('market.created_at')); ?>:</td>
                                    <td class="text-right text-muted"><?php echo e($product->created_at->diffForHumans()); ?></td>
                                </tr>

                            </tbody>
                        </table>

                    </div>
                    <!-- /task details -->


                    <!-- Attached files -->

                    <div class="card">
                        <div class="card-header bg-transparent">
                            <span class="card-title font-weight-semibold"><?php echo e(trans('market.images')); ?></span>
                        </div>

                        <div class="card-body">

                            <div class="pt-3 mb-3">

                                <div class="row">
                                    <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-sm-4">
                                            <div class="mt-3 card-img-actions">
                                                <a href="<?php echo e($image->image_path); ?>" data-popup="lightbox">
                                                    <img src="<?php echo e($image->image_path); ?>"
                                                        class="img-fluid rounded card-img img-fluid" alt="">
                                                    <span class="card-img-actions-overlay card-img">
                                                        <i class="icon-plus3"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- /attached files -->

                </div>
                <!-- /sidebar content -->

            </div>
            <!-- /right sidebar component -->

        </div>
        <!-- /inner container -->

    </div>
    <!-- /content area -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        // Initialize
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\products\show.blade.php ENDPATH**/ ?>
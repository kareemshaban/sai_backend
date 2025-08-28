<?php $__env->startSection('content'); ?>
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h6 class="page-title mb-0">
                    <?php echo e($page_name); ?>

                </h6>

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
                    <a href="<?php echo e(route('admin.market.home')); ?>"
                        class="breadcrumb-item"><?php echo e(trans('market.home')); ?></a>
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
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header widget-color" style="color: white">
                        <h5 class="card-title"><?php echo e(trans('market.order') . ' ' . '#' . $order->id); ?></h5>

                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="d-flex">
                                    <i class="ph-hash me-2 opacity-75"></i>
                                    <h6><?php echo e(trans('market.order_number')); ?></h6>
                                </div>
                                <div class="justify-center ms-1"><?php echo e($order->id); ?></div>
                            </div>
                            <div class="col-lg-4">
                                <div class="d-flex">
                                    <i class="ph-gear-six me-2 opacity-75"></i>
                                    <h6><?php echo e(trans('market.order_statue')); ?></h6>
                                </div>

                                <div class="justify-center ms-1">
                                    <span class="badge  widget-color">
                                        <?php echo e(trans('market.' . $order->status)); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="d-flex">
                                    <i class="ph-calendar me-2 opacity-75"></i>
                                    <h6><?php echo e(trans('market.order_time')); ?></h6>
                                </div>
                                <div class="justify-center ms-1"><?php echo e($order->created_at->format('H:i a')); ?></div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header widget-color text-white border-bottom-0">
                        <h6 class="mb-0"><?php echo e(trans('market.customer_details')); ?></h6>
                    </div>

                    <div class="card-body">
                        <div class="list-group-item hstack gap-3">
                            <a href="#" class="status-indicator-container">
                                <img src="<?php echo e($order->user->profile_img); ?>" class="w-40px h-40px rounded-pill"
                                    alt="">
                            </a>

                            <div class="flex-fill">
                                <div class="fw-semibold"><?php echo e($order->user->name); ?></div>
                                <span class="text-muted fw-semibold"><?php echo e($order->user->phone); ?></span>
                                <br>
                                <span class="text-muted fw-semibold"><?php echo e($order->user->email); ?></span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header widget-color text-white border-bottom-0">
                        <h6 class="mb-0"><?php echo e(trans('market.delivery_details')); ?></h6>
                    </div>

                    <div class="card-body">
                        <?php if($order->delivery_type == 'to_address'): ?>
                            <div class="d-flex">
                                <i class="ph-map-pin me-2 opacity-75"></i>
                                <h6><?php echo e($order->order_address['area']['en'] . ',' . $order->order_address['street'], ',' . $order->order_address['building']); ?></h6>
                            </div>

                            <?php if($order->lang != null && $order->lat != null): ?>

                                <div class="d-flex">
                                    <a href="#" target="__blanck"><?php echo e(trans('market.location_on_map')); ?></a>
                                </div>

                            <?php endif; ?>


                        <?php else: ?>
                            <div class="d-flex">
                                <h6><?php echo e(trans('market.from_market')); ?></h6>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header widget-color text-white border-bottom-0">
                        <h6 class="mb-0"><?php echo e(trans('market.payment_details')); ?></h6>
                    </div>

                    <div class="card-body">
                        <div class="d-flex">
                            <span class="badge  widget-color me-1"><?php echo e(trans('market.' . $order->payment_type)); ?> </span>
                            <span class="badge  widget-color">
                                <?php echo e($order->payment == 0 ? trans('market.wait_pay') : trans('market.completed')); ?>

                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><?php echo e(trans('market.products')); ?></h5>
                </div>

                <div class="mb-3">
                    <div class="table-responsive">
                        <table class="table text-nowrap">
                            <thead>
                                <tr>
                                    <th colspan="2"><?php echo e(trans('market.product_name')); ?></th>
                                    <th><?php echo e(trans('market.product_options')); ?></th>
                                    <th><?php echo e(trans('market.quantity')); ?></th>
                                    <th><?php echo e(trans('market.price')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-light">
                                    <td colspan="7" class="fw-semibold"><?php echo e(trans('market.products_count')); ?></td>
                                    <td class="text-end">
                                        <span
                                            class="badge bg-secondary rounded-pill"><?php echo e('X' . $order->items->count()); ?></span>
                                    </td>
                                </tr>

                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="pe-0" style="width: 45px;">
                                            <a href="#">
                                                <img src="<?php echo e($item->product->images[0]->image_path); ?>"
                                                    height="60" alt="">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" class="d-block fw-semibold"><?php echo e($item->product->name); ?></a>
                                            <div class="d-inline-flex align-items-center text-muted fs-sm">
                                                <span class="bg-secondary rounded-pill p-1 me-1"></span>
                                                <?php echo e('#' . $item->product->id); ?>

                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                                $option = App\Models\Market\ProductOption::where(
                                                    'id',
                                                    $item->product_quantite_id,
                                                )->first();
                                            ?>

                                            <?php if($option): ?>
                                                <?php $__currentLoopData = $option->option_value_id; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="d-flex mb-1">
                                                        <a href="#" class="d-block fw-semibold">
                                                            <?php echo e(App\Models\Market\Option::where('id', $val)->first()->name); ?> </a> :
                                                        <?php echo e(App\Models\Market\OptionValue::where('id', $key)->first()->name); ?>


                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php else: ?>
                                                <div class="fw-bold">
                                                    <?php echo mb_strimwidth($item->product->description, 0, 50, '...'); ?>

                                                </div>
                                            <?php endif; ?>


                                            <?php if($item->order_details): ?>
                                                <?php $__currentLoopData = $item->order_details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="d-flex mb-1">
                                                        <i class="ph-check-circle text-success me-2"></i>
                                                        <?php echo e(App\Models\Market\Option::where('id', $details)->first()->name); ?>

                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>

                                        </td>
                                        <td>

                                        </td>

                                        <td><?php echo e($item->quantity); ?></td>

                                        <td>
                                            <h6 class="mb-0">
                                                <?php echo e(trans('market.coin') . ' ' . $item->product_price * $item->quantity); ?>

                                            </h6>
                                        </td>

                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>



            </div>
        </div>

        <div class="row">
            <div class="card">

                <div class="card-header">
                    <h5 class="mb-0"><?php echo e(trans('market.order_price')); ?></h5>
                </div>

                    <div class="mb-3">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th><?php echo e(trans('market.subtotal')); ?>:</th>
                                        <td class="text-end"><?php echo e(trans('market.coin') . ' ' . $order->part_price); ?></td>
                                    </tr>

                                    <?php if($order->discount != 0): ?>
                                        <tr>
                                            <th><?php echo e(trans('market.discount')); ?> <span
                                                    class="fw-normal">(<?php echo e($order->discount); ?>%): </span></th>
                                            <td class="text-end">

                                                    <?php echo e($order->discount); ?>


                                            </td>
                                        </tr>
                                    <?php endif; ?>

                                    <?php if($order->delivery_type == 'to_address'): ?>
                                        <tr>
                                            <th><?php echo e(trans('market.delivery_cost')); ?>:</th>
                                            <td class="text-end">

                                                    <?php echo e(trans('market.coin') . ' ' . $order->delivery_cost); ?>


                                            </td>
                                        </tr>
                                    <?php endif; ?>

                                    <tr>
                                        <th><?php echo e(trans('market.total_cost')); ?>:</th>
                                        <td class="text-end text-primary">
                                            <h5 class="fw-semibold"><?php echo e(trans('market.coin') . ' ' . $order->total_cost); ?></h5>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
            </div>
        </div>



    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\orders\show.blade.php ENDPATH**/ ?>
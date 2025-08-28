<?php $__env->startSection('content'); ?>
    <!-- Page header -->
    <div class="page-header page-header-light shadow">
        <div class="page-header-content d-lg-flex">
            <div class="d-flex">
                <h4 class="page-title mb-0">
                    <?php echo e($page_name); ?>

                </h4>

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
                    <a href="" class="breadcrumb-item"><i class="ph-house"></i></a>
                    <a href="<?php echo e(route('admin.market.home')); ?>"
                        class="breadcrumb-item"><?php echo e(trans('market.home')); ?></a>
                    <a href="<?php echo e(route('admin.market.product.all')); ?>"
                        class="breadcrumb-item"><?php echo e(trans('market.products')); ?></a>

                    <a href="<?php echo e(route('admin.market.product.all')); ?>"
                        class="breadcrumb-item"><?php echo e($option->product->name); ?></a>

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
        <?php echo Form::open([
            'route' => ['admin.market.option.optional.update', ['id' => $option->id]],
            'method' => 'PUT',
            'files' => true,
            'enctype' => 'multipart/form-data',
        ]); ?>


        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title primary-title"> <?php echo e(__('market.edit')); ?> <?php echo e(__('market.option')); ?>

                            <?php echo e(__('market.optinal')); ?>

                        </h5>
                    </div>

                    <div class="card-body">


                        <fieldset class="mb-3">


                            <div class="form-group row mb-3">
                                <label class="col-form-label col-lg-3"><?php echo e(__('market.name_en')); ?> <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-9">
                                    <div class="input-group">

                                            <span class="input-group-text password"><i class="ph ph-pencil-circle"></i></span>


                                        <?php echo Form::text('name_en', $option->getTranslation('name', 'en'), [
                                            'required' => 'required',
                                            'placeholder' => __('market.name_en'),
                                            'class' => 'form-control name_en',
                                            'required',
                                            'id' => 'name_en',
                                        ]); ?>


                                    </div>
                                </div>
                                <span id="message">

                                </span>

                            </div>




                            <div class="form-group row mb-3">
                                <label class="col-form-label col-lg-3"><?php echo e(__('market.name_ar')); ?> <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-9">
                                    <div class="input-group">

                                            <span class="input-group-text password"><i class="ph ph-pencil-circle"></i></span>

                                        <?php echo Form::text('name_ar', $option->getTranslation('name', 'ar'), [
                                            'required' => 'required',
                                            'placeholder' => __('market.name_ar'),
                                            'class' => 'form-control name_ar',
                                            'required',
                                            'id' => 'name_ar',
                                        ]); ?>


                                    </div>
                                </div>
                                <span id="message">

                                </span>

                            </div>


                            <div class="form-group row mb-3">
                                <label class="col-form-label col-lg-3"><?php echo e(__('market.price')); ?> <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-9">
                                    <div class="input-group">

                                            <span class="input-group-text password"><i class="ph ph-currency-dollar"></i></span>

                                        <?php echo Form::text('price', $option->price, [
                                            'required' => 'required',
                                            'placeholder' => __('market.price'),
                                            'class' => 'form-control price',
                                            'required',
                                            'id' => 'price',
                                        ]); ?>


                                    </div>
                                </div>
                                <span id="message">

                                </span>

                            </div>

                            

                        </fieldset>


                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="title title-card">
                            <?php echo e(__('market.save_option')); ?>

                        </h6>
                        <p class="sub-description"><?php echo e(__('market.reset_desc')); ?></p>
                        <p class="sub-description"><?php echo e(__('market.save_desc')); ?></p>
                        <div class="d-flex justify-content-end align-items-center">
                            <button type="reset" class="btn btn-light btn_reset"
                                id="reset"><?php echo e(__('market.reset')); ?> <i class="icon-reload-alt ml-2"></i></button>
                            <button type="submit" class="btn  btn w-100 w-sm-auto btn-grad"><?php echo e(__('market.edit')); ?> <i
                                    class="ph ph-paper-plane"></i></button>
                        </div>
                    </div>

                </div>
            </div>

        </div>


            <?php echo Form::close(); ?>

            <!-- Content area -->

        </div>
    <?php $__env->stopSection(); ?>


    <script>
        // vailte image

        size_not_vailed = 'The Size must be equel or Less than 1mg';
    </script>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\products\edit_optinal_option.blade.php ENDPATH**/ ?>
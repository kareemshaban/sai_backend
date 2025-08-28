<?php $__env->startSection('content'); ?>



    <!-- dashboard header -->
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
    <!-- /dashboard header -->

    <style>
        .datatable-scroll-wrap {
            min-height: max-content !important;
        }

        .input_width {
            width: 50px !important;
        }

        .table_options {
            font-size: 12px !important;
        }

    </style>


    <script src="<?php echo e(asset('global_assets/js/plugins/editors/ckeditor/ckeditor.js')); ?>"></script>

    
    <div class="content" id="add_product">

        <?php echo Form::open(['route' => ['admin.market.product.update', ["id" =>$product->id]], 'method' => 'PUT', 'files' => true]); ?>


        
        <div class="row">
            
            <div class="col-8">



                <div class='card'>

                    <div class='card-body'>

                        <h6 class="card-title title">
                            <?php echo e(__('market.product information')); ?></h6>
                        


                        <div class="form-group row mb-3">

                            <input type="hidden" name="market_slug" value="<?php echo e($market->slug); ?>" id="market_slug">


                            <label class="custom-control  custom-checkbox mb-2">
                                <input type="checkbox" class="form-check-input checkbox-custom" id="is_feautred" value="1"
                                    name="is_feautred" <?php echo e($product->is_feautred == 1 ? 'checked' : ''); ?>>
                                <span class="custom-control-label"><?php echo e(__('market.is_feautred')); ?></span>
                            </label>



                            <label class="col-form-label col-lg-3"><?php echo e(__('market.name_en')); ?> <span
                                    class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ph-clipboard-text"></i></span>

                                    <?php echo Form::text('name_en', $product->getTranslation('name', 'en'), [
                                        'required' => 'required',
                                        'placeholder' => __('market.name_en'),
                                        'class' => 'form-control name_en',
                                        'required',
                                        'id' => 'name_en',
                                    ]); ?>

                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-form-label col-lg-3"><?php echo e(__('market.name_ar')); ?> <span
                                    class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ph-clipboard-text"></i></span>
                                    <?php echo Form::text('name_ar', $product->getTranslation('name', 'ar'), [
                                        'required' => 'required',
                                        'placeholder' => __('market.name_ar'),
                                        'class' => 'form-control name_en',
                                        'required',
                                        'id' => 'name_en',
                                    ]); ?>

                                </div>
                            </div>
                        </div>






                        <div class="form-group row mb-3">
                            <label class="col-form-label col-lg-3"><?php echo e(__('market.description_en')); ?> <span
                                    class="text-danger"></span></label>
                            <div class="col-lg-9">
                                <div class="input-group">

                                    <?php echo Form::textarea('description_en', $product->getTranslation('description', 'en'), [
                                        'placeholder' => __('market.description'),
                                        'class' => 'ckeditor form-control summernote-height',
                                        'id' => 'description_en',
                                    ]); ?>

                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-form-label col-lg-3"><?php echo e(__('market.description_ar')); ?> <span
                                    class="text-danger"></span></label>
                            <div class="col-lg-9">
                                <div class="input-group">

                                    <?php echo Form::textarea('description_ar', $product->getTranslation('description', 'ar'), [
                                        'placeholder' => __('market.description'),
                                        'class' => 'ckeditor form-control summernote-height',
                                        'id' => 'description_en',
                                    ]); ?>

                                </div>
                            </div>
                        </div>



                    </div>
                    
                </div>
                


                
                
                <div class="card">

                    <div class="card-body">
                        <h6 class="card-title title">
                            <?php echo e(__('market.media')); ?>

                        </h6>

                        
                        <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>


                        <div class="file-preview">




                            <div class=" file-drop-zone clearfix">

                                <div class="file-preview-thumbnails clearfix" id="preview-parent">


                                </div>

                                <div class="image-upload " align="center"
                                    style="width=80;
                            height=80;
                            ">

                                    <div class="d-inline-block">
                                        <label for="input_images" class="label_image">
                                            <img class="img-fluid " width=80 height=80 id="image_previewlogo"
                                                src="<?php echo e(asset('images/add_image.png')); ?>" />


                                            <div class="card-img-actions-overlay card-img rounded-circle">
                                                <i class="icon-pluss22" style="font-size:30px;"></i>
                                            </div>
                                            <a class="btn btn_market action-button media-btn">
                                                <?php echo e(__('market.add')); ?>

                                            </a>
                                            <p class="description">
                                                <?php echo e(__('market.product_image')); ?>

                                            </p>

                                            <p class="description">
                                                <?php echo e(__('market.img_validation')); ?>

                                            </p>
                                        </label>
                                    </div>
                                    <input type="file" name="images[]" id="input_images" multiple
                                        accept=".jpg , .gif , .png, .jpeg, .svg, .webp" style="display:none;">
                                </div>

                                


                            </div>
                        </div>
                        <!--end dropzone-->
                        <br>
                        <h6 class="title title-card"><?php echo e(__('market.product images')); ?></h6>
                        <div class="row">
                            <?php $i_img = 0; ?>
                            <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div style="display:none;">

                                    <input type="text" name="delete_image[]" value="false"
                                        id='delete_image<?php echo e($image->id); ?>' />
                                </div>
                                <div class="col-xl-3 col-sm-6" id="<?php echo e($image->id); ?>">
                                    <div class="card">
                                        <div class="card-img-actions">
                                            <?php
                                            ?>


                                            <img id="output<?php echo e($image->id); ?>" class="card-img-top img-fluid"
                                                src="<?php echo e($image->image_path); ?>" alt=""width="200" height="200">
                                            <div class="card-img-actions-overlay card-img-top">
                                                <?php if($i_img > 0): ?>
                                                    <button onclick="delFunction_image('<?php echo e($image->id); ?>')"
                                                        class="btn btn-danger ml-3"><i
                                                            class="ph ph-trash"></i></button>
                                                <?php endif; ?>
                                                <a class="btn btn-outline-white border-2 btn-icon rounded-pill ml-2"
                                                    style=" width:95px;">
                                                    <?php
                                                    $image_edit = 'edit_image[]';
                                                    ?>
                                                    <input type="file" accept="image/*"
                                                        onchange="loadFile(event,'<?php echo e($image->id); ?>');"
                                                        name="<?php echo e($image_edit); ?>" value="<?php echo e($image->image); ?>" />
                                                </a>
                                                <input type="text" style="display:none;" name="edit_image_id[]"
                                                    value="false" id='image_replace<?php echo e($image->id); ?>' />

                                            </div>
                                        </div>


                                    </div>
                                </div>


                                <?php $i_img++; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <br>
                    </div>
                    <!--end file upload-->
                    


                </div>
                
                
                
                
                


                
                <div class=card>

                    <div class=card-body>
                        <h6 class="card-title title">
                            <?php echo e(__('market.pricing')); ?>

                        </h6>


                        


                        <div class="form-group row mb-3">
                            <label class="col-form-label col-lg-3"><?php echo e(__('market.price')); ?> <span
                                    class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <div class="input-group">

                                        <span class="input-group-text"><i class="ph-pencil"></i></span>

                                    <?php echo Form::number('price', $product->buy_price, [
                                        'placeholder' => __('market.price'),
                                        'class' => 'form-control',
                                        'min' => '0',
                                        'id' => 'price',
                                        'step' => '0.01',
                                    ]); ?>

                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-form-label col-lg-3"><?php echo e(__('market.sale_price')); ?> <span
                                    class="text-danger">(<?php echo e(__('market.optional')); ?>)</span></label>
                            <div class="col-lg-9">
                                <div class="input-group">

                                        <span class="input-group-text"><i class="ph-pencil"></i></span>

                                    <?php echo Form::number('sale_price', $product->sale_price, [
                                        'placeholder' => __('market.sale_price'),
                                        'class' => 'form-control',
                                        'min' => '0',
                                        'id' => 'sale_price',
                                        'step' => '0.01',
                                    ]); ?>

                                </div>
                            </div>
                        </div>

                        <label class="custom-control  custom-checkbox mb-2">
                            <input type="checkbox" class="custom-control-input" id="free_delivery"
                                value="<?php echo e($product->is_delivery == 0 ? '1' : '1'); ?>" name="free_delivery"
                                <?php echo e($product->is_delivery == 0 ? 'checked' : ''); ?>>
                            <span class="custom-control-label"><?php echo e(__('market.free delivey if product in cart')); ?></span>
                        </label>
                    </div>
                </div>
                
                

                
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title title">
                            <?php echo e(__('market.Inventory')); ?>

                        </h6>

                        <div class="form-group row mb-3">
                            <label class="col-form-label col-lg-3"><?php echo e(__('market.sku')); ?> <span
                                    class="text-danger">(<?php echo e(__('market.optional')); ?>)</span></label>
                            <div class="col-lg-9">
                                <div class="input-group">

                                        <span class="input-group-text"><i class="ph ph-barcode"></i></span>

                                    <?php echo Form::text('sku', $product->code, [
                                        'placeholder' => __('market.sku'),
                                        'class' => 'form-control',
                                        'min' => '0',
                                    ]); ?>

                                </div>
                            </div>
                        </div>



                        <label class="custom-control  custom-checkbox mb-2">
                            <input type="checkbox" class="form-check-input checkbox-custom"
                                <?php echo e($product->quantity == -1 ? 'checked' : ''); ?> id="unlim" onchange="unlim_qnt('unlim');">
                            <span class="custom-control-label"><?php echo e(__('market.This product is always available')); ?></span>
                        </label>

                        <label class="custom-control  custom-checkbox mb-2">
                            <input type="checkbox" class="form-check-input checkbox-custom" id="lim"
                                onchange="lim_qnt('lim');" <?php echo e($product->quantity != -1 ? 'checked' : ''); ?>>
                            <span
                                class="custom-control-label"><?php echo e(__('market.This product has limited quantity Enter product quantity')); ?></span>
                        </label>

                        <div id="qnt_div" style="display:<?php echo e($product->quantity == -1 ? 'none' : 'block'); ?>;">
                            
                            <p class="card-title description">
                                <?php echo e(__('market.description_outof stock')); ?>

                            </p>
                            <div class="form-group row mb-3">
                                <label class="col-form-label col-lg-3"><?php echo e(__('market.out_stock')); ?> <span
                                        class="text-danger">(<?php echo e(__('market.optional')); ?>)</span></label>
                                <div class="col-lg-9">
                                    <div class="input-group">

                                            <span class="input-group-text"><i class="ph ph-codesandbox-logo"></i></span>

                                        <?php echo Form::number('out_stock', $product->quantity_out, [
                                            'placeholder' => __('market.out_stock'),
                                            'class' => 'form-control',
                                            'min' => '0',
                                            'id' => 'out_stock',
                                        ]); ?>

                                    </div>
                                </div>
                            </div>

                            </p>
                            <div class="form-group row mb-3">
                                <label class="col-form-label col-lg-3"><?php echo e(__('market.qnt')); ?> <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-9">
                                    <div class="input-group">

                                            <span class="input-group-text"><i class="ph ph-codesandbox-logo"></i></span>

                                        <?php echo Form::number('qnt', $product->quantity, [
                                            'placeholder' => __('market.qnt'),
                                            'class' => 'form-control',
                                            'min' => '-1',
                                            'id' => 'qnt',
                                        ]); ?>

                                    </div>
                                </div>
                            </div>
                            <label class="custom-control  custom-checkbox mb-2">
                                <?php if($product->min_order_qnt > 1 || $product->max_order_qnt): ?>
                                    <input type="checkbox" class="form-check-input checkbox-custom" id="lim_order"
                                        onchange="lim_orderfun();" checked>
                                <?php else: ?>
                                    <input type="checkbox" class="form-check-input checkbox-custom" id="lim_order"
                                        onchange="lim_orderfun();">
                                <?php endif; ?>
                                <span
                                    class="custom-control-label"><?php echo e(__('market.Limit this product quantity when added to cart')); ?></span>
                            </label>

                            <p class="sub_description">
                                <?php echo e(__('market.Set a maximum or minimum quantity for this product that your customer may add to their cart')); ?>

                            </p>
                            <?php if($product->min_order_qnt > 1 || $product->max_order_qnt): ?>
                                <div class='row' id="qnt_order">
                                <?php else: ?>
                                    <div class='row' id="qnt_order" style="display:none;">
                            <?php endif; ?>

                            
                            <div class="col-6">
                                <div class="form-group row ">
                                    <label class="col-form-label col-lg-6"><?php echo e(__('market.min_order')); ?> <span
                                            class="text-danger">(<?php echo e(__('market.optional')); ?>)</span></label>
                                    <div class="col-lg-6">
                                        <div class="input-group">

                                                <span class="input-group-text"><i class="ph ph-equals"></i></span>

                                            <?php echo Form::number('min_order', $product->min_order_qnt, [
                                                'placeholder' => __('market.min_order'),
                                                'class' => 'form-control',
                                                'min' => '0',
                                                'id' => 'min_order',
                                            ]); ?>

                                        </div>
                                    </div>
                                    <p class="sub_description"> <?php echo e(__('market.Leave blank to disable')); ?></p>

                                </div>

                            </div>

                            <div class="col-6">
                                <div class="form-group row">
                                    <label class="col-form-label col-lg-6"><?php echo e(__('market.max_order')); ?> <span
                                            class="text-danger">(<?php echo e(__('market.optional')); ?>)</span></label>
                                    <div class="col-lg-6">
                                        <div class="input-group">

                                                <span class="input-group-text"><i class="ph ph-equals"></i></span>

                                            <?php echo Form::number('max_order', $product->max_order_qnt, [
                                                'placeholder' => __('market.max_order'),
                                                'class' => 'form-control',
                                                'min' => '0',
                                                'id' => 'max_order',
                                            ]); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            

                            
                            
                        </div>

                        
                    </div>


                </div>

            </div>
            
            

            

            <div class="card">
                <div class="card-body">

                    <h6 class="card-title title">
                        <?php echo e(__('market.Variants')); ?> <strong class="description_option">
                            <?php echo e(__('market.option description')); ?>

                        </strong>
                    </h6>

                    

                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="form-check-input checkbox-custom" id="option_check" onchange="show_options();"
                            value='1'>
                        <label class="custom-control-label"
                            for="option_check"><?php echo e(__('market.This product has multiple options, like different sizes or colors')); ?></label>
                        

                    </div>
                    <br>
                    
                    <div id="visible_option">




                    </div>
                    
                </div>
                
            </div>
            


        </div>
        

        
        <div class="col-4">
            
            <div class="card">
                <div class="card-body">
                    <h6 class="title title-card">
                    </h6>

                    <div class="form-group ">
                        <label class="col-form-label col-lg-6"><?php echo e(__('market.categories')); ?> <span
                                class="text-danger">*</span></label>
                        <div class="col-lg-12">
                            <div class="input-group">

                                <select id="categories_select_list" value="<?php echo e(old('category_id')); ?>" name="category_id" class="form-control select-search form-control-lg" required>

                                    <?php if($product->category != null): ?>

                                    <option value="<?php echo e($product->category_id); ?>" selected><?php echo e($product->category->name); ?></option>

                                    <?php endif; ?>

                                </select>

                            </div>
                        </div>

                    </div>
                    <!-- end category -->


                </div>
            </div>

            <div class="card">
                <div class="card-body">

                    <div class="form-group">
                        <label><?php echo e(__('market.state')); ?></label>
                        <select data-placeholder="<?php echo e(__('market.select state')); ?>"
                            class="form-control select select-icons" data-fouc name="state">

                            <option value="online" data-icon='icon-unlocked2' class="online"><?php echo e(__('market.online')); ?>

                            </option>
                            <option value="offline" data-icon='icon-lock2' class="offline"><?php echo e(__('market.offline')); ?>

                            </option>
                        </select>
                    </div>


                    <h6 class="title title-card">
                        <?php echo e(__('market.save_option')); ?>

                    </h6>
                    <p class="sub-description">
                        <strong>
                            <?php echo e(trans('market.reset')); ?>:
                        </strong>
                        <?php echo e(trans('market.reset_desc')); ?>

                    </p>

                    <p class="sub-description">
                        <strong>
                           <?php echo e(trans('market.save')); ?>:
                        </strong>
                        <?php echo e(trans('market.save_desc')); ?>

                    </p>

                    <p class="sub-description">
                        <strong>
                            <?php echo e(trans('market.close')); ?>:
                        </strong>
                            <?php echo e(trans('market.close_desc')); ?>

                        </p>

                        <p class="sub-description"><?php echo e(trans('market.prod_desc')); ?></p>

                    

                    <div class="d-flex justify-content-center align-items-center mt-3">

                        <button type="reset" class="btn btn-light btn_reset2"
                            id="reset"><?php echo e(__('market.reset')); ?> <i class="icon-reload-alt ml-2"></i></button>

                        <button type="submit" class="btn btn-primary btn_market"
                            style="margin-left: 3%;"><?php echo e(__('market.save')); ?> <i
                                class="icon-paperplane icon_submit_btn ml-2"></i></button>
                    </div>
                </div>
            </div>

        </div>

        <?php echo Form::close(); ?>



        <?php if(count($options) > 0): ?>
        <div class="card ">
            

            <div class="card-body">
                <h6 class="card-title title">
                    <?php echo e(__('market.Variants')); ?>

                </h6>
                <table class="table datatable-button-html5-basic table-striped">
                    <thead>
                        <tr>
                            <th><?php echo e(__('market.id')); ?></th>
                            <th><?php echo e(__('market.option')); ?></th>
                            <th><?php echo e(__('market.detailes')); ?></th>
                            <th style="width:270px;"><?php echo e(__('market.actions')); ?></th>

                        </tr>
                    </thead>
                    <tbody>

                        <?php $__currentLoopData = $product_options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($option->id); ?></td>
                                <td><?php echo e($option->name); ?></td>
                                <td>

                                    <?php $__currentLoopData = $option->option_values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <p><?php echo e($value->name); ?></p>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>
                                <td>
                                    <a class="btn btn-primary"
                                        href="<?php echo e(route('admin.market.option.edit',["id"=>$option->id])); ?>"><?php echo e(__('market.edit')); ?>

                                    </a>

                                    <?php echo Form::open([
                                        'method' => 'DELETE',
                                        'route' => ['admin.market.option.delete', ["id"=>$option->id]],
                                        'style' => 'display:inline',
                                    ]); ?>

                                    <?php echo Form::submit(__('market.delete'), ['class' => 'btn btn-danger']); ?>

                                    <?php echo Form::close(); ?>


                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>
                </table>
            </div>
            
        </div>
        <?php endif; ?>

        <div class="row">
            
            <?php if(count($product_optinal_options) > 0): ?>
                <div class="col-lg-6">
                    
                    <div class="card ">
                        
                        <div class="card-body">
                            <h6 class="card-title title">
                                <?php echo e(__('market.Variants')); ?>

                            </h6>
                            <table class="table datatable-button-html5-basic table-striped">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('market.id')); ?></th>
                                        <th><?php echo e(__('market.option')); ?></th>
                                        <th><?php echo e(__('market.price')); ?></th>
                                        <th style="width:270px;"><?php echo e(__('market.actions')); ?></th>

                                    </tr>
                                </thead>
                                <tbody>

                                    <?php $__currentLoopData = $product_optinal_options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($option->id); ?></td>
                                            <td><?php echo e($option->name); ?></td>
                                            <td>

                                                <?php echo e($option->price); ?>

                                            </td>
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?php echo e(route('admin.market.option.optional.edit',["id"=>$option->id])); ?>"><?php echo e(__('market.edit')); ?>

                                                </a>

                                                <?php echo Form::open([
                                                    'method' => 'DELETE',
                                                    'route' => ['admin.market.option.delete', ["id"=>$option->id]],
                                                    'style' => 'display:inline',
                                                ]); ?>

                                                <?php echo Form::submit(__('market.delete'), ['class' => 'btn btn-danger']); ?>

                                                <?php echo Form::close(); ?>


                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                    
                </div>
            <?php endif; ?>
            


        </div>

        
    </div>

    
    </div>
    
    </div>

    

    


    


    


    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

    <script>
        product_id = <?php echo e(\Illuminate\Support\Js::from($product->id)); ?>;

        var market_id = 0;

        // DataTransfer allows updating files in input
        var dataTransfer = new DataTransfer()

        const input = document.querySelector('#input_images')

        input.addEventListener('change', () => {
            console.log('111')
            let files = input.files

            for (let i = 0; i < files.length; i++) {
                // A new upload must not replace images but be added
                dataTransfer.items.add(files[i])
                let reader, preview, previewImage
                reader = new FileReader()
                // Generate previews using FileReader


                preview = document.createElement('div')
                preview_content = document.createElement('div')

                footer = document.createElement('div')
                file_name = files[i].name
                file_size = files[i].size
                footer.innerHTML = `
        <div class="file-thumbnail-footer">

        <div class="file-footer-caption" title="` + file_name + `">
        <div class="file-caption-info">` + file_name + `</div>
        <div class="file-size-info"> <samp>(` + file_size + ` MB)</samp></div>
    </div>
<div class="file-actions">
    <div class="file-footer-buttons">
 </div>
</div>

<div class="clearfix"></div>
        `

                previewImage = document.createElement('img')

                previewImage.classList.add('img_product')
                deleteButton = document.createElement('button')
                orderInput = document.createElement('input')

                preview.classList.add('file-preview-frame', 'krajee-default', 'kv-preview-thumb');

                preview_content.classList.add('kv-file-content');


                preview.classList.add('div_image');
                deleteButton.classList.add('delete_btn_image');
                // deleteButton.innerHTML=`<i class="icon-trash"></i><?php echo e(__('page.delete')); ?>`;
                document.querySelector('#preview-parent').appendChild(preview)
                deleteButton.setAttribute('data-index', i)
                preview.setAttribute('data-index', i)
                preview.setAttribute('data-template', 'images')
                deleteButton.setAttribute('onclick', 'deleteImage(this)')
                deleteButton.innerText = 'x'
                orderInput.type = 'hidden'
                orderInput.name = 'images_order[' + files[i].name + ']'
                orderInput.value = files[i];
                preview.appendChild(deleteButton)

                preview_content.appendChild(previewImage)
                preview_content.appendChild(footer)

                preview.appendChild(preview_content)

                preview.appendChild(orderInput)
                reader.readAsDataURL(files[i])
                reader.onloadend = () => {
                    previewImage.src = reader.result

                }

            }

            // Update order values for all images
            updateOrder()
            // Finally update input files that will be sumbitted
            input.files = dataTransfer.files;

            console.log('input.files :  ', input.files[i].name);
        })

        const updateOrder = () => {
            $input = document.querySelector('#input_images');
            let orderInputs = document.querySelectorAll('input[name^="images_order"]')
            let deleteButtons = document.querySelectorAll('button[data-index]')
            let div_images = document.querySelectorAll('div[data-index]')

            for (let i = 0; i < orderInputs.length; i++) {
                if (div_images[i].classList.contains('col-4')) {
                    // div_images[i].classList.remove('col-4');
                    // div_images[i].classList.remove('first_image');
                    //.first_image
                    // div_images[i].classList.add('col-2');

                }
                orderInputs[i].value = [i];

                deleteButtons[i].dataset.index = [i]
                div_images[i].dataset.index = [i]
                if (i == 0) {
                    // div_images[i].classList.add('col-4');
                    div_images[i].classList.add('first_image');


                } else if (div_images[i].classList.contains('first_image')) {
                    div_images[i].classList.remove('first_image');
                }

            }
            const input = document.querySelector('#input_images')

            input.files = dataTransfer.files;

            console.log('input.files :  ', input.files);
        }

        const deleteImage = (item) => {
            // Remove image from DataTransfer and update input
            dataTransfer.items.remove(item.dataset.index)
            input.files = dataTransfer.files
            // Delete element from DOM and update order
            item.parentNode.remove()
            updateOrder()
        }

        // I make the images sortable by means of SortableJS
        const el = document.getElementById('preview-parent')
        new Sortable(el, {
            animation: 150,

            // Update order values every time a change is made
            onEnd: (event) => {
                updateOrder()
            }
        })
    </script>
<?php $__env->stopSection(); ?>
<script>
    function lim_qnt($id) {

        lim_element = document.getElementById($id)
        unlim_element = document.getElementById('unlim')
        qnt = document.getElementById('qnt_div')
        qnt_val = document.getElementById('qnt')
        if (lim_element.checked == true) {
            unlim_element.checked = false;
            qnt.style = 'display:block !important';
            console.log('lim1');
            qnt_val.value = <?php echo e(\Illuminate\Support\Js::from($product->quantity)); ?>;
        } else {
            unlim_element.checked = true;
            qnt.style = 'display:none !important';
            console.log('unlim1');
            qnt_val.value = -1;

        }


    }

    function unlim_qnt($id) {
        unlim_element = document.getElementById($id)
        lim_element = document.getElementById('lim')
        qnt = document.getElementById('qnt_div')
        qnt_val = document.getElementById('qnt')
        if (unlim_element.checked == true) {
            lim_element.checked = false;
            qnt.style = 'display:none !important';
            qnt_val.value = -1;
            console.log('unlim');
        } else {
            lim_element.checked = true;
            qnt.style = 'display:block !important';
            qnt_val.value = <?php echo e(\Illuminate\Support\Js::from($product->quantity)); ?>;
            console.log('lim');
        }
    }
</script>


<script>
    function add_new_option_market(id) {
        console.log('selected');
        element_select = document.getElementById('option' + id);
        console.log('selected', element_select.value);
        $select_values = document.getElementById('option_values' + id);
        if (element_select.value == '+') {
            element = document.getElementById('new_market_option' + id);
            element.style = "display:block";
            $select_values.innerHtml = `<option value="+"><?php echo e(__('market.add_new')); ?></option>`
        } else {
            option_id = element_select.value;

            get_values(id, option_id);
        }
    }


    function add_new_attrubite_market(id) {
        console.log('selected');
        element_select = document.getElementById('attrubite' + id);
        console.log('selected', element_select.value);
        $select_values = document.getElementById('attrubite_values' + id);
        if (element_select.value == '+') {
            element = document.getElementById('new_market_attrubite' + id);
            element.style = "display:block";
        } else {
            attrubite_id = element_select.value;
            $select_values = document.getElementById('attrubite_values' + id);
            $select_values.innerHTML = ``;
            get_attrubite_values(id, attrubite_id);
        }
    }

    function post_new_option_market(id) {
        name_ar = document.getElementById('market_option_name_ar' + id);
        name_en = document.getElementById('market_option_name_en' + id);

        //element.style="display:block";

        console.log('name_en: ', name_en.value);
        console.log('name_ar: ', name_ar.value);
        ///////////////////////////
        $html = ``;
        $url = "/api/market/add_new_option_market";
        $html2 = ``;
        $.ajax({
            type: 'post',
            dataType: "json",
            data: {
                'name_en': name_en.value,
                'name_ar': name_ar.value,
            },
            url: $url,
            accepts: "application/json; charset=utf-8 ;ar;",
            beforeSend: function() {},
            headers: {
                'Accept-Language': lang,
                // "Authorization": "Bearer "+user_id,
            },
            success: function(data) {



                console.log('added');
                console.log('success', data.code);
                console.log('success', data.message);
                if (data.code == 1) {
                    console.log('data: ', data)
                    $option_value = data.data.id;
                    $option_text = data.data.name;
                    const option = document.createElement('option');
                    option.value = $option_value;
                    option.text = $option_text;
                    element = document.getElementById('option' + id);
                    option.setAttribute('selected', true);
                    element.appendChild(option);

                    element_div = document.getElementById('new_market_option' + id);
                    element_div.style = "display:none;";

                    $select_values = document.getElementById('option_values' + id);
                    $select_values.innerHTML = `<option value="+"><?php echo e(__('market.add_new')); ?></option>`;
                } else {
                    element_msg = document.getElementById('new_market_option_msg' + id);
                    element_msg.innerHTML = data.message;
                }





            }
        }).complete(function(data) {
            //   document.getElementById("loading").style.display = "none";

        });

        ///end submit


        /////////////////////////////
    }


    var lang = <?php echo e(\Illuminate\Support\Js::from(app()->getLocale())); ?>;

    function get_values(id, option_id) {

        $select_values = document.getElementById('option_values' + id);


        //get value for option
        var lang = <?php echo e(\Illuminate\Support\Js::from(app()->getLocale())); ?>;
        var market_id = <?php echo e(\Illuminate\Support\Js::from($product->market_id)); ?>;
        $html = ``;
        $url = "/api/market/option_values/" + option_id;
        $html2 = ``;
        $.ajax({
            type: 'get',
            dataType: "json",

            url: $url,
            accepts: "application/json; charset=utf-8 ;ar;",
            beforeSend: function() {
                console.log('beforeeeeee');
                //  $select_values.innerHtml=``;


            },
            headers: {
                'Accept-Language': lang,
                // "Authorization": "Bearer "+user_id,
            },
            success: function(data) {
                console.log('added');
                console.log('success', data);

                //change value in values options

                if (data.code == 1) {
                    $select_values.innerHTML = `<option value="+">
<?php echo e(__('market.add new')); ?>

  </option>
  `;
                    for (var key in data.data) {
                        console.log('value: ', data.data[key]);


                        var value = data.data[key];
                        var option = document.createElement("option");
                        option.text = value.name;
                        option.value = value.id;
                        $html += `<option value="` + value.id + `">
` + value.name + `
</option>
`;


                    }
                    $select_values.innerHTML += $html;
                    console.log('html:   ', $html);

                } else {

                }

            }
        }).complete(function(data) {

        });


        //end get value

    }



    ///get vakues attrubites


    //end attrubites values

    //join values
    count = 0;

    //////
    function join_values() {
        product_id = <?php echo e(\Illuminate\Support\Js::from($product->id)); ?>;
        //  $value= document.getElementById('option_values0').val()
        var selectedValues = [];
        for (i = 0; i <= count; i++) {
            if (document.getElementById('option_values' + i))
                $("#option_values" + i + " :selected").each(function() {
                    selectedValues.push($(this).val());
                });
        }
        console.log('joins', selectedValues);
        //get price qnt min order maxorder offer price
        ///////////////////////////////////////////////////
        //get join value
        $url = "/api/market/join_values";
        $html2 = ``;
        $.ajax({
            type: 'post',
            dataType: "json",
            data: {
                'options': selectedValues,
                'product_id': product_id,
            },
            url: $url,
            accepts: "application/json; charset=utf-8 ;ar;",
            beforeSend: function() {
                console.log('beforeeeeee');
            },
            headers: {
                'Accept-Language': lang,
                // "Authorization": "Bearer "+user_id,
            },
            success: function(data) {
                $html = ``;
                console.log('data: ', data);

                element = document.getElementById('join_value_name')

                element.innerHTML = ``;
                price = document.getElementById('price');
                // price_offer = document.getElementById('offer_price');
                qnt = document.getElementById('qnt')
                min_order = document.getElementById('min_order');
                max_order = document.getElementById('max_order');
                out_stock = document.getElementById('out_stock');
                un_lim = '';
                // if(out_stock.value<0)
                // {
                //     out_stock.value=0;
                // }
                if (qnt.value == -1) {
                    un_lim = 'checked';
                }
                for (var key in data) {


                    value = data[key];
                    const div = document.createElement('tr');
                    div.id = "tr" + key;
                    $html = `
       <td class="td_options">
            ` + key + `
            </td>
        <td class="td_options">
            ` + value.name + `
            <input class="input_width" type="hidden" name="option_value[` + key + `][values]"  value="` + value
                        .values + `"    />
            </td>
            <td class="td_options">
                <label class="custom-control  custom-checkbox mb-2" >
                        <input type="checkbox" class="form-check-input checkbox-custom"  id="ignore` + key +
                        `" onchange="ignore_option('` + key + `');">
                        <span class="custom-control-label"><?php echo e(__('market.ignore')); ?></span>
                </label>
                </td>


                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][price]', '`+price.value+`', [
                        'placeholder' => __('market.price'),
                        'class' => 'form-control',
                        'required',
                        'min' => '0',
                        'step' => '0.01',
                        'class' => 'input_width',
                        'id' => 'price`+key+`',
                        'step' => '0.01',
                    ]); ?>

                </td>

                <td class="td_options">
                <label class="custom-control  custom-checkbox mb-2" >
                        <input type="checkbox" class="form-check-input checkbox-custom"  id="unlimoption` + key +
                        `" onchange="unlim_qnt_options('` + key + `');">
                        <span class="custom-control-label"><?php echo e(__('market.unlimited_quenity')); ?></span>
                </label>
                </td>


                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][qnt]', '`+0+`', [
                        'placeholder' => __('market.qnt'),
                        'class' => 'form-control',
                        'required',
                        'min' => '-1',
                        'class' => 'input_width',
                        'id' => 'qnt`+key+`',
                    ]); ?>

                </td>

                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][min_qnt_order]', '`+min_order.value+`', [
                        'placeholder' => __('market.qnt'),
                        'class' => 'form-control',
                        'min' => '0',
                        'class' => 'input_width',
                        'id' => 'min_qnt_order`+key+`',
                    ]); ?>

                </td>
                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][max_qnt_order]', '`+max_order.value+`', [
                        'placeholder' => __('market.qnt'),
                        'class' => 'form-control',
                        'min' => '0',
                        'class' => 'input_width',
                        'id' => 'max_qn_order`+key+`',
                    ]); ?>

                </td>
                <td class="td_options">
                <?php echo Form::number('option_value[`+key+`][out_stock]', '`+out_stock.value+`', [
                    'placeholder' => __('market.qnt'),
                    'class' => 'form-control',
                    'min' => '0',
                    'class' => 'input_width',
                    'id' => 'out_stock`+key+`',
                ]); ?>


                </td>


    `;
                    // console.log('out_stock ',key,' ',out_stock.value)
                    div.innerHTML = $html;
                    element.appendChild(div);
                    //change style
                    if (qnt.value == -1) {
                        //////////////////////////////////////////////////////

                        element_qnt = document.getElementById('qnt' + key);
                        element_check = document.getElementById('unlimoption' + key);
                        element_check.checked = true;
                        if (element_check.checked == true) {
                            element_qnt.value = -1;
                            element_qnt.style = 'display:none;';
                        } else {
                            element_qnt.value = 0;
                            element_qnt.style = 'display:block;'
                        }

                        //////////////////////////////////////////////////////////////

                    }
                    /////////
                }


            }
        }).complete(function(data) {
            //   document.getElementById("loading").style.display = "none";
            //    console.log('complateeeeeeeeee');
        });
    }

    /////////////////////////////
    var count2 = 0;
    /// add option optional to
    function add_optional_value() {
        element = document.getElementById('options_optional');
        const div = document.createElement('div');
        count2++;
        div.id = 'optinal' + count2;
        div.innerHTML = `





        
        <div >
         <a type="button" class="action-button remove_btn2" onclick="remove_optinal(` + count2 + `)">
            <i class="icon-trash  icon_btn"></i>
            <?php echo e(__('market.delete')); ?></a>
        <h6 class="card-title title" >
           <?php echo e(__('market.option')); ?> <?php echo e(__('market.optinal')); ?>   ` + count2 + `
            </h6>
            </div>

            <div class="form-group row mb-3">
                <label class="col-form-label col-lg-3"><?php echo e(__('market.name_en')); ?> <span class="text-danger">*</span></label>
                <div class="col-lg-9">
                    <div class="input-group">

                        <span class="input-group-text"><i class="ph ph-pencil"></i></span>

                        <?php echo Form::text('options_optional[`+count2+`][name_en]', null, [
                            'placeholder' => __('market.name_en'),
                            'class' => 'form-control',
                            'required',
                            'min-leangth' => '3',
                        ]); ?>

                    </div>
                </div>

         </div>



        
            <div class="form-group row mb-3">
                <label class="col-form-label col-lg-3"><?php echo e(__('market.name_ar')); ?> <span class="text-danger">*</span></label>
                <div class="col-lg-9">
                    <div class="input-group">
                            <span class="input-group-text"><i class="ph ph-pencil"></i></span>

                        <?php echo Form::text('options_optional[`+count2+`][name_ar]', null, [
                            'placeholder' => __('market.name_ar'),
                            'class' => 'form-control',
                            'required',
                            'min' => '0',
                        ]); ?>

                    </div>
                </div>

         </div>


        


            <div class="form-group row mb-3">
                <label class="col-form-label col-lg-3"><?php echo e(__('market.price')); ?> <span class="text-danger">*</span></label>
                <div class="col-lg-9">
                    <div class="input-group">

                            <span class="input-group-text"><i class="ph ph-currency-dollar"></i></span>

                        <?php echo Form::number('options_optional[`+count2+`][price]', 0, [
                            'placeholder' => __('market.min_order'),
                            'class' => 'form-control',
                            'required',
                            'min' => '0',
                            'step' => '0.01',
                        ]); ?>

                    </div>
                </div>
            </div>

            


  `;

        element.appendChild(div);
    }


    ///add_attrubite_value()
    count3 = 0;

    function add_attrubite() {
        //
        count3++;
        element = document.getElementById('attrubites');

        //

        const div_master = document.createElement('div');
        //attrubite
        const div = document.createElement('div');
        const div2 = document.createElement('div');


        const select_attrubite = document.createElement('select');
        option_attrubite.setAttribute('id', 'attrubite' + count3);
        option_attrubite.classList.add(['form-control', 'select', 'select-search']);
        const option_attrubite = document.createElement('option');
        option_attrubite.text = "+Add";
        option_attrubite.value = '+';
        select_attrubite.appendChild('option_attrubite');
        div.classList.add('col-4');
        div.appendChild(select_attrubite);
        div_master.appendChild(div);

        //end attrubite

        //add select values
        const select_attrubite2 = document.createElement('select');
        option_attrubite2.setAttribute('id', 'attrubite_value' + count3);
        option_attrubite2.setAttribute('multiple', 'multiple');

        option_attrubite2.classList.add(['form-control', 'select', 'select-search']);
        const option_attrubite2 = document.createElement('option');
        option_attrubite2.text = "+Add";
        option_attrubite2.value = '+';
        select_attrubite2.appendChild('option_attrubite');
        div2.classList.add('col-8');
        div2.appendChild(select_attrubite);
        //end select values
        div_master.appendChild(div2);

        ///
        element.appendChild(div_master);
        ///////
        ////////////////

    }
    //////////////add new attrubite to market

    function add_new_option() {
        console.log('gggggggggggg');
        count++;
        element = document.getElementById("options");
        const div = document.createElement('div');
        div.id = "options" + count;
        //div.add_attrubite("id","options"+count)
        $html = `

<div id="new_market_option` + count + `" style="display:none;" class=" popup_form">

    <div class="card form-popup">

        <div class="card-body ">

            <h6 class="card-title title">
                <?php echo e(__('market.add_new option')); ?>

            </h6>
            <p class="msg-error" id="new_market_option_msg` + count +
            `">
            </p>

                <form id="option_market_form">
                <div class="form-group row mb-3">
                    <label class="col-form-label col-lg-6"><?php echo e(__('market.name_en')); ?> <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                        <div class="input-group">
                                <span class="input-group-text"><i class="ph ph-tag"></i></span>

                            <?php echo Form::text('name_en_option', null, [
                                'placeholder' => __('market.name_en'),
                                'class' => 'form-control',
                                'min' => '3',
                                'max' => '150',
                                'id' => 'market_option_name_en`+count+`',
                            ]); ?>

                        </div>
                    </div>
            </div>

            <div class="form-group row mb-3">
                <label class="col-form-label col-lg-6"><?php echo e(__('market.name_ar')); ?> <span class="text-danger">*</span></label>
                <div class="col-lg-6">
                    <div class="input-group">

                            <span class="input-group-text"><i class="ph ph-tag"></i></span>

                        <?php echo Form::text('name_ar_option', null, [
                            'placeholder' => __('market.name_ar'),
                            'class' => 'form-control',
                            'min' => '3',
                            'max' => '150',
                            'id' => 'market_option_name_ar`+count+`',
                        ]); ?>

                    </div>
                </div>
        </div>




    <div class="d-flex justify-content-end align-items-center">
        <input id="postSubmit" class="btn btn_market btn ml-3" type="button" value="<?php echo e(__('market.save')); ?>" onclick="post_new_option_market(` + count +
            `);">
        <input  type="button"  class="close_btn btn " value="<?php echo e(__('market.close')); ?>" onclick="close_form('new_market_option` + count + `')">

        </div>

    </form>
        </div>
    </div>
  </div>


  <div id="new_market_option_value` + count + `" style="display:none;" class="popup_form">

    <div class="card form-popup">

        <div class="card-body">
            <h6 class="card-title title">
                <?php echo e(__('market.add_new value')); ?>

            </h6>
<p class="msg-error" id="new_market_option_value_msg` + count +
            `">
            </p>
                <form id="option_market_form">
                <div class="form-group row mb-3">
                    <label class="col-form-label col-lg-6"><?php echo e(__('market.name_en')); ?> <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                        <div class="input-group">

                                <span class="input-group-text"><i class="ph ph-tag"></i></span>

                            <?php echo Form::text('name_en_value', null, [
                                'placeholder' => __('market.name_en'),
                                'class' => 'form-control',
                                'required',
                                'min' => '3',
                                'max' => '150',
                                'id' => 'market_option_value_name_en`+count+`',
                            ]); ?>

                        </div>
                    </div>
            </div>

            <div class="form-group row mb-3">
                <label class="col-form-label col-lg-6"><?php echo e(__('market.name_ar')); ?> *</span></label>
                <div class="col-lg-6">
                    <div class="input-group">

                            <span class="input-group-text"><i class="ph ph-tag"></i></span>

                        <?php echo Form::text('name_ar-value', null, [
                            'placeholder' => __('market.name_ar'),
                            'class' => 'form-control',
                            'required',
                            'min' => '3',
                            'max' => '150',
                            'id' => 'market_option_value_name_ar`+count+`',
                        ]); ?>

                    </div>
                </div>
        </div>





        <div class="d-flex justify-content-end align-items-center">
        <input id="postSubmit" class="btn_market btn ml-3" type="button" value="<?php echo e(__('market.save')); ?>" onclick="post_new_option_value_market(` + count +
            `);">
        <input  type="button"  class="close_btn btn" value="<?php echo e(__('market.close')); ?>" onclick="close_form('new_market_option_value` + count + `');">

        </div>
    </form>
        </div>
    </div>
  </div>

 <a class="btn remove_btn" onclick="remove_option('` + count + `')">
            <i class="icon-trash  icon_btn"></i>
            <?php echo e(__('market.delete')); ?></a>
    <div class="row">
        
    <div class="col-4">

        <div class="form-group">
                <label><?php echo e(__('market.option')); ?> ` + count +
            `</label>
                <select data-placeholder="<?php echo e(__('market.select option')); ?>"  class="form-control select select-search options_values"  id="option` + count +
            `" onchange="add_new_option_market('` + count + `');" name="options[` + count +
            `][id]">

                    <option></option>
                    <option value="+"><i class=icon-plus-circle2 ></i> + <?php echo e(__('market.add_new option')); ?></option>

                        <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $market_option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($market_option->id); ?>"> <?php echo e($market_option->name); ?></option>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
        </div>
</div>
        
        <div class="col-8">

                <div class="form-group">
                        <label><?php echo e(__('market.values')); ?></label>
                        <select data-placeholder="Select a value..." multiple="multiple" class="form-control select" id="option_values` + count + `" onchange="change_value(` + count +
            `)" name="options[` + count + `][values][]" required>
                        <option></option>

                        </select>
                </div>

                
        </div>
    </div>



        `;
        div.innerHTML = $html;
        element.appendChild(div);
        // console.log('element : ',element.innerHTML);

        //

        //   $("#option_values1").select2('data', {id: 120, text: 'text'});
        $id_value = '#option_values' + count;
        $($id_value).select2({
            createTag: function(params) {
                // Don't offset to create a tag if there is no @ symbol
                if (params.term.indexOf('@') === -1) {
                    // Return null to disable tag creation
                    return null;
                }

                return {
                    id: params.term,
                    text: params.term
                }
            }
        })
        //        $("#option_values1").select2({
        //     width:'240px',
        //     allowClear:true,
        //     formatNoMatches: function(term) {
        //         /* customize the no matches output */
        //         return "<input class='form-control' id='newTerm' value='"+1+"'><a href='#' id='addNew' class='btn btn-default'>Create</a>"
        //     }
        //   })
        //
    }

    ///////////////////
    function add_new_option_value(id) {

        name_en = element = document.getElementById('market_option_value_name_en' + id);
        name_ar = element = document.getElementById('market_option_value_name_ar' + id);


        name_en.value = null;
        name_ar.value = null;

        element = document.getElementById('new_market_option_value' + id);
        element.style = "display:block;";

    }

    //add new option value
    function post_new_option_value_market(id) {
        $name_en = document.getElementById('market_option_value_name_en' + id);
        $name_ar = document.getElementById('market_option_value_name_ar' + id);
        $option_id = document.getElementById('option' + id);


        //
        $url = "/api/market/add_new_option_value_market";
        $.ajax({
            type: 'post',
            dataType: "json",
            data: {
                'name_en': $name_en.value,
                'name_ar': $name_ar.value,
                'market_id': market_id,
                'option_id': $option_id.value,
            },
            url: $url,
            accepts: "application/json; charset=utf-8 ;ar;",
            beforeSend: function() {},
            headers: {
                'Accept-Language': lang,
                // "Authorization": "Bearer "+user_id,
            },
            success: function(data) {
                console.log('added');
                console.log('success', data.code);
                console.log('success', data.message);
                if (data.code == 1) {
                    console.log('data: ', data)
                    $option_value = data.data.id;
                    $option_text = data.data.name;
                    const option = document.createElement('option');
                    option.value = $option_value;
                    option.text = $option_text;
                    element = document.getElementById('option_values' + id);
                    option.setAttribute('selected', true);
                    element.appendChild(option);

                    element_div = document.getElementById('new_market_option_value' + id);
                    element_div.style = "display:none;";

                    join_values();
                } else {
                    element_msg = document.getElementById('new_market_option_value_msg' + id);
                    element_msg.innerHTML = data.message;
                }
            }
        }).complete(function(data) {
            //   document.getElementById("loading").style.display = "none";
        });

        console.log('test');
    }


    ///end add new option value
    //show_options

    function show_options() {
        console.log('*************');
        check_element = document.getElementById('option_check');
        option_div = document.getElementById('visible_option');


        $html = `

<div id="options">
        

</div>
        <h6 class="add_option " onclick="add_new_option();">
            + <?php echo e(__('market.add_option')); ?>

        </h6>

<br>
<hr>

<div id="table_pricing">
<h6 class="title card-title">
    <?php echo e(__('market.pricing option')); ?>

</h6>
<div class="table-responsive">
<table class="table table-striped  table_options">
    <thead style="background-color : #DCBC6C!important" >
        <tr>
            <th class="td_options"><?php echo e(__('market.id')); ?></th>
            <th class="td_options"><?php echo e(__('market.option')); ?></th>
            <th class="td_options"><?php echo e(__('market.ignore')); ?></th>
            <th class="td_options"><?php echo e(__('market.price')); ?></th>

            <th class="td_options"><?php echo e(__('market.unlimited_quenity')); ?></th>
            <th class="td_options"><?php echo e(__('market.quenity')); ?></th>
            <th class="td_options"><?php echo e(__('market.minquenity')); ?></th>
            <th class="td_options"><?php echo e(__('market.maxquenity')); ?></th>
            <th class="td_options"><?php echo e(__('market.out_stock')); ?></th>


        </tr>
    </thead>
    <tbody id="join_value_name">
<tr></tr>
    </tbody>
    </table>

    <div id="loading_options_name" class="text-center">
        <img src="<?php echo e(asset('images/options_value_table.jpg')); ?>">
    </div>
</div>

</div>

<br>

<hr>
<br>
<div id="options_optional">

    <h6 class="title card-title">
         <?php echo e(__('market.addtional_options')); ?>

    </h6>
    <p class="sub_description"><?php echo e(__('market.options optinal description')); ?></p>
      
        </div>

        <h6 class="add_option" onclick="add_optional_value();">
            + <?php echo e(__('market.add_option')); ?>

        </h6>
`;
        if (check_element.checked == true) {
            option_div.innerHTML = $html;
        } else {
            option_div.innerHTML = ``;
        }
    }



    //active optional option

    function remove_option(id) {
        const element = document.getElementById("options" + id);
        if (element)
            element.remove();
        join_values();
    }

    function remove_optinal(id) {
        console.log("optinal" + id);
        const element = document.getElementById("optinal" + id);
        element.remove();
    }



    function ignore_option(id) {
        check_element = document.getElementById('ignore' + id);
        tr_element = document.getElementById('tr' + id);
        price_element = document.getElementById('price' + id);
        qnt_element = document.getElementById('qnt' + id);





        if (check_element.checked == true) {
            tr_element.style = " text-decoration: line-through;";
            price_element.value = 0;
            qnt_element.value = 0;
        } else {
            tr_element.style = " text-decoration: none;";
        }
    }


    function close_form($id) {
        element = document.getElementById($id);
        element.style = "display:none;"
    }

    //lim_order

    function lim_orderfun() {
        //lim_order min_order  max_order
        min = element_check = document.getElementById('min_order');
        max = element_check = document.getElementById('max_order');
        element_check = document.getElementById('lim_order');
        element = document.getElementById('qnt_order');
        if (element_check.checked == true) {
            element.style = "display:inline-flex !important;"
        } else {
            element.style = "display:none !important;";
            min.value = 1;
            max.value = null;
        }


    }

    function unlim_qnt_options(id) {
        element = document.getElementById('qnt' + id);
        element_check = document.getElementById('unlimoption' + id);

        if (element_check.checked == true) {
            element.value = -1;
            element.style = 'display:none;';
        } else {
            element.value = 0;
            element.style = 'display:block;'
        }

    }

    //
    function change_value(id) {
        element = document.getElementById('option_values' + id);

        count_plus = 0;
        if (document.getElementById('option_values' + id))
            $("#option_values" + id + " :selected").each(function() {
                if (($(this).val() == '+')) {

                    $(this).remove(0);

                    count_plus++;
                }

            });


        if (count_plus > 0) {
            console.log('++++');
            add_new_option_value(id);

            // join_values();
            const option = document.createElement('option');
            option.value = '+';
            if (lang == 'ar') {
                option.text = 'إضافة قيمة جديدة';
            } else {
                option.text = 'Add New value';
            }
            document.getElementById('option_values' + id).appendChild(option);
            console.log(document.getElementById('option_values' + id).innerHTML);
        } else {
            join_values();
        }


        console.log('---------');
    }
    var market_id = 0;
</script>


<script>
    function delFunction_image($id) {

        const element = document.getElementById($id);
        element.remove();
        document.getElementById("delete_image" + $id).value = $id;
        // alert(11);
    }

    var loadFile = function(event, $id) {
        var output = document.getElementById('output' + $id);
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src) // free memory

        }

        document.getElementById('image_replace' + $id).value = $id;
    };
</script>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\products\edit.blade.php ENDPATH**/ ?>
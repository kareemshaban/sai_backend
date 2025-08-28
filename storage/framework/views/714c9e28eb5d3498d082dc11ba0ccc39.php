<?php $__env->startSection('content'); ?>
    <style>
        .input_width {
            width: 214% !important;
        }

        .table_options {
            font-size: 12px !important;
        }
    </style>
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


                    <a href="<?php echo e(route('admin.market.product.edit',["id"=>$product->id])); ?>"
                        class="breadcrumb-item"><?php echo e($product->name); ?></a>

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

    <?php echo Form::open([
        'route' => ['admin.market.option.update', ['id' => $option->id]],
        'method' => 'PUT',
        'files' => true,
    ]); ?>


    <div class="content row">



        <div class="col-lg-9">

            <input type="hidden" name="market_slug" value="<?php echo e($market->slug); ?>" id="market_slug">


            <div class="card">
                <div class="card-body">
                    <div class="card-header">
                        <h5 class="card-title title"> <?php echo e(__('market.update')); ?> <?php echo e(__('market.option')); ?>

                            <?php echo e($option->option); ?></h5>
                    </div>


                    <div class="row">
                        
                        <div class="col-lg-3">

                            <div class="form-group">
                                <label><?php echo e(__('market.option')); ?> : <?php echo e($option->name); ?></label>

                            </div>
                        </div>
                        
                        <div class="col-lg-9">
                            <div id="new_market_option_value" style="display:none;" class="popup_form">
                                <div class="card form-popup">

                                    <div class="card-body">
                                        <h6 class="card-title title">
                                            <?php echo e(__('market.add_new value')); ?>

                                        </h6>
                                        <i class="icon-cancel-circle2   icon_btn" style="color:red !important;"
                                            onclick="close_form('new_market_option_value')"></i>

                                        <form id="option_market_form">

                                            <div class="form-group row mb-3">
                                                <label class="col-form-label col-lg-6"><?php echo e(__('market.name_en')); ?> <span
                                                        class="text-danger">*</span></label>
                                                <div class="col-lg-6">
                                                    <div class="input-group">

                                                            <span class="input-group-text"><i class="ph ph-tag"></i></span>

                                                        <?php echo Form::text('name_en_value', null, [
                                                            'placeholder' => __('market.name_en'),
                                                            'class' => 'form-control',
                                                            'min' => '3',
                                                            'max' => '150',
                                                            'id' => 'market_option_value_name_en',
                                                        ]); ?>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-3">
                                                <label class="col-form-label col-lg-6"><?php echo e(__('market.name_ar')); ?>

                                                    *</span></label>
                                                <div class="col-lg-6">
                                                    <div class="input-group">

                                                            <span class="input-group-text"><i class="ph ph-tag"></i></span>

                                                        <?php echo Form::text('name_ar_value', null, [
                                                            'placeholder' => __('market.name_ar'),
                                                            'class' => 'form-control',
                                                            'min' => '3',
                                                            'max' => '150',
                                                            'id' => 'market_option_value_name_ar',
                                                        ]); ?>

                                                    </div>
                                                </div>
                                            </div>

                                            <input id="postSubmit" type="button"class="btn btn_market add-btn" style="color: white"
                                                value="<?php echo e(__('market.save')); ?>" onclick="post_new_option_value_market();">
                                            <input type="button" class="close_btn btn" value="<?php echo e(__('market.close')); ?>"
                                                onclick="close_form('new_market_option_value');">

                                        </form>
                                    </div>
                                </div>
                            </div>
                            

                            <div class="form-group mb-3">
                                <label><?php echo e(__('market.values')); ?></label>
                                <select data-placeholder="Select a value..." class="form-control select" id="option_values" onchange="join_values();" name="values[]" multiple required>
                                    <?php $__currentLoopData = $values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(in_array($value->id, $option->option_values->pluck('market_option_value_id')->all())): ?>
                                            <option value="<?php echo e($value->id); ?>" selected> <?php echo e($value->name); ?></option>
                                        <?php else: ?>
                                            <option value="<?php echo e($value->id); ?>"> <?php echo e($value->name); ?> </option>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <h6 class="btn add-btn add_value" onclick="add_new_option_value()" style="color: white">

                                + <?php echo e(__('market.add_new value')); ?>

                            </h6>
                            
                        </div>
                    </div>



                    <hr>
                    
                    <div id="table_pricing">
                        <h6 class="title card-title">
                            <?php echo e(__('market.pricing option')); ?>

                        </h6>
                        <div class="table-responsive">
                            <table class="table table-striped  table_options">
                                <thead style="background-color : #DCBC6C!important">
                                    <tr>
                                        <th class="th_options"><?php echo e(__('market.id')); ?></th>
                                        <th class="th_options"><?php echo e(__('market.option')); ?></th>
                                        <th class="th_options"><?php echo e(__('market.ignore')); ?></th>
                                        <th class="th_options"><?php echo e(__('market.price')); ?></th>
                                        <th class="th_options"><?php echo e(__('market.unlimited_quenity')); ?></th>
                                        <th class="th_options"><?php echo e(__('market.quenity')); ?></th>
                                        <th class="th_options"><?php echo e(__('market.minquenity')); ?></th>
                                        <th class="th_options"><?php echo e(__('market.maxquenity')); ?></th>
                                        <th class=""><?php echo e(__('market.out_stock')); ?></th>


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




                    <?php echo Form::close(); ?>


                </div>
            </div>

        </div>
        <!-- col 4 -->

        
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="title title-card">
                        <?php echo e(__('market.save_option')); ?>

                    </h6>
                    <p class="sub-description"><?php echo e(__('market.save product description')); ?></p>

                    <div class="d-flex justify-content-end align-items-center">
                        <button type="reset" class="btn btn-light btn_reset" id="reset"><?php echo e(__('market.reset')); ?>

                            <i class="icon-reload-alt ml-2"></i></button>
                        <button type="submit" class="btn  btn_market ml-3"><?php echo e(__('market.create')); ?> <i
                                class="icon-paperplane icon_submit_btn ml-2"></i></button>
                    </div>
                </div>
            </div>

        </div>
        

    </div>
    <?php echo Form::close(); ?>

<?php $__env->stopSection(); ?>


<script>

    var lang = <?php echo e(\Illuminate\Support\Js::from(app()->getLocale())); ?>;

    var $option_id = <?php echo e(\Illuminate\Support\Js::from($option->option_market_id)); ?>;
    var market_id = <?php echo e(\Illuminate\Support\Js::from($market->id)); ?>;
    var $product_id = <?php echo e(\Illuminate\Support\Js::from($product->id)); ?>;
    var $optionid = <?php echo e(\Illuminate\Support\Js::from($option->id)); ?>;

    function add_new_option_value() {

        name_en = element = document.getElementById('market_option_value_name_en');
        name_ar = element = document.getElementById('market_option_value_name_ar');


        name_en.value = null;
        name_ar.value = null;


        element = document.getElementById('new_market_option_value');
        element.style = "display:block;";

    }



    function post_new_option_value_market() {
        $name_en = document.getElementById('market_option_value_name_en');
        $name_ar = document.getElementById('market_option_value_name_ar');



        //
        $url = "/api/market/add_new_option_value_market";
        $.ajax({
            type: 'post',
            dataType: "json",
            data: {
                'name_en': $name_en.value,
                'name_ar': $name_ar.value,
                'option_id': $option_id,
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
                    element = document.getElementById('option_values');
                    option.setAttribute('selected', true);
                    element.appendChild(option);

                    element_div = document.getElementById('new_market_option_value');
                    element_div.style = "display:none;";

                    join_values();
                }
            }
        }).complete(function(data) {
            //   document.getElementById("loading").style.display = "none";
        });

        console.log('test');
    }


    function join_values() {

        //  $value= document.getElementById('option_values0').val()
        var selectedValues = [];
        //    for(i=0;i<=count;i++)

        if (document.getElementById('option_values'))
            $("#option_values :selected").each(function() {
                selectedValues.push($(this).val());
            });

        console.log('joins', selectedValues);
        //get price qnt min order maxorder offer price
        ///////////////////////////////////////////////////
        //get join value
        $url = "/api/market/join_values_edit_option";

        $html2 = ``;
        $.ajax({
            type: 'post',
            dataType: "json",
            data: {
                'options': selectedValues,
                'product_id': $product_id,
                'option_id': $option_id,
                'optionid' : $optionid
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
                    <?php echo Form::number('option_value[`+key+`][price]', '0', [
                        'placeholder' => __('market.price'),
                        'class' => 'form-control',
                        'required',
                        'min' => '0',
                        'step' => '0.01',
                        'class' => 'input_width',
                        'id' => 'price`+key+`',
                    ]); ?>

                </td>

                <td class="td_options">
                <label class="custom-control  custom-checkbox mb-2" >
                        <input type="checkbox" class="form-check-input checkbox-custom"  id="unlimoption` + key +
                        `" onchange="unlim_qnt_options('unlimoption` + key + `');">
                        <span class="custom-control-label"><?php echo e(__('market.limited_qnt')); ?></span>
                </label>
                </td>


                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][qnt]', 0, [
                        'placeholder' => __('market.qnt'),

                        'required',
                        'min' => '-1',

                        'id' => 'qnt`+key+`',
                    ]); ?>

                </td>

                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][min_qnt_order]', 0, [
                        'placeholder' => __('market.qnt'),

                        'min' => '0',

                        'id' => 'min_qnt_order`+key+`',
                    ]); ?>

                </td>
                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][max_qnt_order]', 0, [
                        'placeholder' => __('market.qnt'),

                        'min' => '0',

                        'id' => 'max_qn_order`+key+`',
                    ]); ?>

                </td>
                <td class="td_options">
                    <?php echo Form::number('option_value[`+key+`][out_stock]', 0, [
                        'placeholder' => __('market.qnt'),

                        'required',
                        'min' => '0',

                        'id' => 'out_stock`+key+`',
                    ]); ?>

                </td>


    `;
                    div.innerHTML = $html;
                    element.appendChild(div);


                }


            }
        }).complete(function(data) {
            //   document.getElementById("loading").style.display = "none";
            //    console.log('complateeeeeeeeee');
        });
    }


    function close_form($id) {
        elment = document.getElementById($id);
        element.style = 'display:none';
    }


    // Initialize with tags




</script>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\products\edit_option.blade.php ENDPATH**/ ?>
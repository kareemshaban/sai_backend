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
                <a href="<?php echo e(route('admin.room.levels')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.levels')); ?></a>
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
                <div class="card-header">
                    <h5 class="card-title"><?php echo e($page_name); ?></h5>
                </div>

                <div class="card-body">
                    <form id="tag-form" action="<?php echo e(route('admin.room.level.update',["id"=>$level->id])); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.name_en')); ?><span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="<?php echo e($level->getTranslation('name','en')); ?>" class="form-control" required>
                            <?php if($errors->has('name_en')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_en')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.name_ar')); ?><span class="text-danger">*</span></label>
                            <input type="text" name="name_ar" value="<?php echo e($level->getTranslation('name','ar')); ?>" class="form-control" required>
                            <?php if($errors->has('name_ar')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('name_ar')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.sort_order')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" value="<?php echo e($level->sort_order); ?>" min="0" value="0" class="form-control" required>
                        </div>

                        <div class="mb-3">

                            <div class="row">
                            <div class="col-lg-1">
                                <div class="mb-3">
                                    <a href="<?php echo e($level->image); ?>" target="__blanck">
                                        <img src="<?php echo e($level->image); ?>" width="50" height="50"  alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-lg-11">
                                <div class="mb-3">
                                    <input type="file" id="img-inp" name="image" class="form-control" accept="image/png, image/jpg, image/jpeg"  value="<?php echo e($level->image); ?>">
                                    <div class="form-text text-muted"><?php echo e(trans('dashboard.img_validation')); ?></div>
                                </div>
                            </div>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label><?php echo e(trans('dashboard.gold_value')); ?><span class="text-danger">*</span></label>
                            <input type="number" name="gold_value" value="<?php echo e($level->gold_price); ?>" class="form-control" required>
                            <?php if($errors->has('gold_value')): ?>
                            <div class="form-text text-danger"><?php echo e($errors->first('gold_value')); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <div class="fw-bold border-bottom pb-2 mb-3"><?php echo e(trans('dashboard.properties')); ?></div>
                            <div class="row">
								<div class="col-md-6">

									<div class="card-group-vertical">
										<div class="card border shadow-none">
											<div class="card-header">
												<h6 class="mb-0">
													<a data-bs-toggle="collapse" class="d-flex align-items-center text-body collapsed" href="#collapsible-card-indicator-left1" aria-expanded="false">
														<i class="ph-caret-down collapsible-indicator me-2"></i>
												                <?php echo e(trans('dashboard.room-capacity')); ?>

													</a>
												</h6>
											</div>

											<div id="collapsible-card-indicator-left1" class="collapse show" style="">
												<div class="card-body">

                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.value')); ?><span class="text-danger">*</span></label>
                                                        <input type="number" name="capacity_value" value="<?php echo e($level->capacity_property['value']); ?>" class="form-control" required>
                                                    </div>


                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_en')); ?></label>
                                                        <textarea name="capacity_description_en"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->capacity_property['description']['en']); ?>

                                                        </textarea>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                                                        <textarea name="capacity_description_ar"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->capacity_property['description']['ar']); ?>

                                                        </textarea>
                                                    </div>


 												</div>
											</div>
										</div>

										<div class="card border shadow-none">
											<div class="card-header">
												<h6 class="mb-0">
													<a class="collapsed d-flex align-items-center text-body" data-bs-toggle="collapse" href="#collapsible-card-indicator-left2">
														<i class="ph-caret-down collapsible-indicator me-2"></i>
                                                        <?php echo e(trans('dashboard.sort-room')); ?>

													</a>
												</h6>
											</div>

											<div id="collapsible-card-indicator-left2" class="collapse show">
												<div class="card-body">


                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.value')); ?><span class="text-danger">*</span></label>
                                                        <input type="number" name="sort_value" value="<?php echo e($level->sort_property['value']); ?>" class="form-control" required>
                                                    </div>


                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_en')); ?></label>
                                                        <textarea name="sort_description_en"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->sort_property['description']['en']); ?>

                                                        </textarea>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                                                        <textarea name="sort_description_ar"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->sort_property['description']['ar']); ?>

                                                        </textarea>
                                                    </div>

												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="col-md-6">

									<div class="card-group-vertical">
										<div class="card border shadow-none">
											<div class="card-header">
												<h6 class="mb-0">
													<a data-bs-toggle="collapse" class="d-flex align-items-center text-body collapsed" href="#collapsible-card-indicator-right1" aria-expanded="false">
                                                        <?php echo e(trans('dashboard.members-room')); ?>

														<i class="ph-caret-down collapsible-indicator ms-auto"></i>
													</a>
												</h6>
											</div>

											<div id="collapsible-card-indicator-right1" class="collapse show" style="">
												<div class="card-body">

                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.value')); ?><span class="text-danger">*</span></label>
                                                        <input type="number" name="members_value" value="<?php echo e($level->members_property['value']); ?>" class="form-control" required>
                                                    </div>


                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_en')); ?></label>
                                                        <textarea name="members_description_en"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->members_property['description']['en']); ?>

                                                        </textarea>
                                                    </div>


                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                                                        <textarea name="members_description_ar"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->members_property['description']['ar']); ?>

                                                        </textarea>
                                                    </div>


												</div>
											</div>
										</div>

										<div class="card border shadow-none">
											<div class="card-header">
												<h6 class="mb-0">
													<a class="d-flex align-items-center text-body collapsed" data-bs-toggle="collapse" href="#collapsible-card-indicator-right2" aria-expanded="false">
														<?php echo e(trans('dashboard.admins-room')); ?>

														<i class="ph-caret-down collapsible-indicator ms-auto"></i>
													</a>
												</h6>
											</div>

											<div id="collapsible-card-indicator-right2" class="collapse show" style="">
												<div class="card-body">

                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.value')); ?><span class="text-danger">*</span></label>
                                                        <input type="number" name="admins_value" value="<?php echo e($level->admins_property['value']); ?>" class="form-control" required>
                                                    </div>


                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_en')); ?></label>
                                                        <textarea name="admins_description_en"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->admins_property['description']['en']); ?>

                                                        </textarea>
                                                    </div>



                                                    <div class="mb-3">
                                                        <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                                                        <textarea name="admins_description_ar"  class="form-control"  rows="4" cols="4" >
                                                            <?php echo e($level->admins_property['description']['ar']); ?>

                                                        </textarea>
                                                    </div>


												</div>
											</div>
										</div>

									</div>
								</div>
							</div>
                        </div>


                        <div class="text-right mb-3">
                            <button type="submit" class="btn submit-btn"><?php echo e(trans('dashboard.submit')); ?> <i class="icon-paperplane ml-2"></i></button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize
    $(document).ready(function() {
        $('#tag-form').validate({
                ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
                errorClass: 'validation-invalid-label',
                successClass: 'validation-valid-label',
                validClass: 'validation-valid-label',
                highlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                unhighlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                success: function(label) {
                    label.addClass('validation-valid-label').text('Success.'); // remove to hide Success message
                },

                // Different components require proper error label placement
                errorPlacement: function(error, element) {

                    // Unstyled controls
                    if (element.parents().hasClass('form-check')) {
                        error.appendTo( element.closest('.form-check').parent() );
                    }

                    // Input with icons and Select2
                    else if (element.parents().hasClass('form-group-feedback') || element.hasClass('select2-hidden-accessible')) {
                        error.appendTo( element.parent() );
                    }

                    // Input group and custom controls
                    else if (element.parent().is('.custom-file, .custom-control') || element.parents().hasClass('input-group')) {
                        error.appendTo( element.parent().parent() );
                    }

                    // Other elements
                    else {
                        error.insertAfter(element);
                    }
                },
                rules: {
                    name_en: {
                        required: true,
                        minlength: 2,
                    },
                    name_ar: {
                        required: true,
                        minlength: 2,
                    },

                },
                messages: {

                    name_ar:{
                        required: 'this field is required',
                        minlength: 'min length is 2 char',
                    },
                    name_en:{
                        required: 'this field is required',
                        minlength: 'min length is 2 char',
                    },

                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\rooms\edit-level.blade.php ENDPATH**/ ?>
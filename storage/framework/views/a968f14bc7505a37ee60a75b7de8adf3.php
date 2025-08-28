<style>
.navbar-nav-link.active, .navbar-nav-link.show, .navbar-nav-link[aria-expanded=true] {
    color: var(--navbar-active-color);
    background-color: var(--navbar-active-bg)!important;
}


</style>
<?php $__env->startSection('content'); ?>

				<!-- Page header -->
				<div class="page-header page-header-light shadow">
					<div class="page-header-content d-lg-flex">
						<div class="d-flex">
							<h4 class="page-title mb-0">
								<span class="fw-normal"><?php echo e($page_name); ?></span>
							</h4>

							<a href="#page_header" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
								<i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
							</a>
						</div>

					</div>

					<div class="page-header-content d-lg-flex border-top">
						<div class="d-flex">
							<div class="breadcrumb py-2">
								<a href="#" class="breadcrumb-item"><i class="ph-house"></i></a>
								<a href="<?php echo e(route('admin.market.home',["slug"=>"sai-market"])); ?>" class="breadcrumb-item"><?php echo e(trans('market.home')); ?></a>
								<span class="breadcrumb-item active-page"><?php echo e($page_name); ?></span>
							</div>

							<a href="#breadcrumb_elements" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
								<i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
							</a>
						</div>


					</div>
				</div>
				<!-- /page header -->


				<!-- Cover area -->
				<div class="profile-cover">
					<div class="profile-cover-img" style="background-image: url(<?php echo e($market->market_cover); ?>)"></div>
					<div class="d-flex align-items-center text-center text-lg-start flex-column flex-lg-row position-absolute start-0 end-0 bottom-0 mx-3 mb-3">
						<div class="me-lg-3 mb-2 mb-lg-0">
							<a href="#">
								<img src="<?php echo e($market->logo); ?>" class="img-thumbnail rounded-circle shadow" width="100" height="100" alt="">
							</a>
						</div>

						<div class="profile-cover-text text-white">
				    		<h1 class="mb-0"><?php echo e($market->name); ?></h1>
				    		<span class="d-block">market</span>
						</div>

						<div class="ms-lg-auto mt-2 mt-lg-0">
							<div class="d-inline-flex">
								<a href="#" class="btn btn-light border-transparent shadow">
									<i class="ph-image me-2"></i>
									Cover image
								</a>

							</div>
						</div>
					</div>
				</div>
				<!-- /cover area -->


				<!-- Profile navigation -->
				<div class="navbar navbar-expand-lg border-bottom py-2">
					<div class="container-fluid">
						<ul class="nav navbar-nav flex-row flex-fill">
							<li class="nav-item me-1">
								<a href="#settings" class="navbar-nav-link navbar-nav-link-icon active rounded" data-bs-toggle="tab">
									<div class="d-flex align-items-center mx-lg-1">
										<i class="
                                        ph-address-book"></i>
										<span class="d-none d-lg-inline-block ms-2"><?php echo e(trans('market.market-info')); ?></span>
									</div>
								</a>
							</li>
							
							<li class="nav-item me-1">
								<a href="#activity" class="navbar-nav-link navbar-nav-link-icon rounded" data-bs-toggle="tab">
									<div class="d-flex align-items-center mx-lg-1">
										<i class="ph-gear"></i>
										<span class="d-none d-lg-inline-block ms-2">Settings</span>
									</div>
								</a>
							</li>

							<li class="nav-item d-lg-none ms-auto">
								<a href="#profile_nav" class="navbar-nav-link navbar-nav-link-icon collapsed rounded" data-bs-toggle="collapse">
									<i class="ph-caret-down collapsible-indicator"></i>
								</a>
							</li>
						</ul>


					</div>
				</div>
				<!-- /profile navigation -->


				<!-- Content area -->
				<div class="content">

					<!-- Inner container -->
					<div class="d-flex align-items-stretch align-items-lg-start flex-column flex-lg-row">

						<!-- Left content -->
						<div class="tab-content flex-fill order-2 order-lg-1">
							<div class="tab-pane fade" id="activity" style=" background-color: var(--navbar-active-bg) !important;">

								<!-- Sales stats -->
								<div class="card">

									<div class="card-header d-sm-flex">
										<h5 class="mb-0">Weekly statistics</h5>
										<div class="mt-2 mt-sm-0 ms-auto">

										</div>
									</div>


								</div>
								<!-- /sales stats -->

						    </div>



						    <div class="tab-pane fade active show" id="settings" style=" background-color: var(--navbar-active-bg) !important;">

								<!-- Profile info -->
								<div class="card">
									<div class="card-header">
										<h5 class="mb-0"><?php echo e(trans('market.market-info')); ?></h5>
									</div>

									<div class="card-body">
										<form id="basic-info" method="post" action="<?php echo e(route('admin.market.update.info',["slug"=>"sai-market"])); ?>" enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>
											<div class="row">

                                                <input type="hidden" id="slug" name="slug" value="<?php echo e($market->slug); ?>" class="form-control" readonly>
											</div>



											




				                        	<div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.logo')); ?></label>
														<input type="file" name="logo" value="<?php echo e($market->logo); ?>" class="form-control" >
				                                    	<div class="form-text text-muted"><?php echo e(trans('market.img_validation')); ?></div>
                                                        <?php if($errors->has('logo')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('logo')); ?></div>
                                                        <?php endif; ?>
				                                	</div>
												</div>

												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.market_cover')); ?></label>
														<input type="file" name="market_cover" value="<?php echo e($market->market_cover); ?>" class="form-control" >
				                                    	<div class="form-text text-muted"><?php echo e(trans('market.img_validation')); ?></div>
                                                        <?php if($errors->has('market_cover')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('market_cover')); ?></div>
                                                        <?php endif; ?>
				                                	</div>
												</div>
				                        	</div>


                                            <div class="row">

                                                <div class="col-lg-6">
													<div class="mb-3">
                                                        <label class="form-label"><?php echo e(trans('market.preparation_time_from')); ?></label>
														<input min=0 type="number" name="preparation_time_from" value="<?php echo e(json_decode($market->preparation_time_range,true)['from']); ?>" class="form-control" >
                                                        <div class="form-text text-muted"><?php echo e(trans('market.in_minutes')); ?></div>
                                                        <?php if($errors->has('preparation_time')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('preparation_time')); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
													<div class="mb-3">
                                                        <label class="form-label"><?php echo e(trans('market.preparation_time_to')); ?></label>
														<input min=0 type="number" name="preparation_time_to" value="<?php echo e(json_decode($market->preparation_time_range,true)['to']); ?>" class="form-control" >
                                                        <div class="form-text text-muted"><?php echo e(trans('market.in_minutes')); ?></div>
                                                        <?php if($errors->has('preparation_time')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('preparation_time')); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                            </div>


                                            <div class="row">
                                                <div class="col-lg-12">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.description_en')); ?></label>
                                                        <textarea name="description_en"  class="form-control editor" placeholder="Market description">
                                                            <?php echo $market->getTranslation('description','en'); ?>

                                                        </textarea>
                                                        <?php if($errors->has('description_en')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('description_en')); ?></div>
                                                        <?php endif; ?>
                                                    </div>
												</div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.description_ar')); ?></label>
                                                        <textarea name="description_ar"  class="form-control editor" placeholder="Market description">
                                                            <?php echo $market->getTranslation('description','ar'); ?>

                                                        </textarea>
                                                        <?php if($errors->has('description_ar')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('description_ar')); ?></div>
                                                        <?php endif; ?>
                                                    </div>
												</div>
                                            </div>

                                            <div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.payment_types')); ?></label>
                                                        <select name="payment_types[]" class="form-control select" multiple>

                                                            <option value="cash" <?php echo e(in_array('cash',json_decode($market->payment_type,true)) ? 'selected' : ''); ?> ><?php echo e(trans('market.cash')); ?></option>
                                                            <option value="card" <?php echo e(in_array('card',json_decode($market->payment_type,true)) ? 'selected' : ''); ?> ><?php echo e(trans('market.card')); ?></option>

                                                        </select>
                                                        <?php if($errors->has('payment_types')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('payment_types')); ?></div>
                                                        <?php endif; ?>
													</div>
												</div>
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.delivery_types')); ?></label>
                                                        <select multiple id="delivery" name="delivery_types[]" class="form-control select" required>
                                                                <option value="from_market" <?php echo e(in_array('from_market',json_decode($market->delivery_type,true)) ? 'selected' : ''); ?> ><?php echo e(trans('market.from_market')); ?></option>
                                                                <option value="to_address" <?php echo e(in_array('to_address', json_decode($market->delivery_type,true)) ? 'selected' : ''); ?> ><?php echo e(trans('market.to_address')); ?></option>
                                                        </select>
                                                        <?php if($errors->has('delivery_types')): ?>
                                                        <div class="form-text text-danger"><?php echo e($errors->first('delivery_types')); ?></div>
                                                        <?php endif; ?>
													</div>
												</div>

											</div>

                                            <div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.address_ar')); ?></label>
														<input type="text" id="address_ar" name="address_ar" value="<?php echo e($market->getTranslation('address','ar')); ?>"  class="form-control" required>
													</div>
												</div>
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.address_en')); ?></label>
														<input type="text" id="address_en" name="address_en" value="<?php echo e($market->getTranslation('address','en')); ?>" class="form-control" required>
													</div>
												</div>
											</div>


                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="mb-3">



                                                                <div class="form-group">
                                                                    <div id="us2" class="map-container"></div>
                                                                </div>




                                                                <div class="form-group">
                                                                    <label>Latitude:</label>
                                                                    <input type="text" class="form-control" value="<?php echo e($market->lat); ?>" name="lat" id="lat" required>
                                                                    <?php if($errors->has('lat')): ?>
                                                                    <div class="form-text text-danger"><?php echo e($errors->first('lat')); ?></div>
                                                                    <?php endif; ?>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Longitude:</label>
                                                                    <input type="text" class="form-control" value="<?php echo e($market->lng); ?>" name="lng" id="lng" required>
                                                                    <?php if($errors->has('lng')): ?>
                                                                    <div class="form-text text-danger"><?php echo e($errors->first('lng')); ?></div>
                                                                    <?php endif; ?>
                                                                </div>
                                                    </div>
                                                </div>
                                            </div>

					                        <div class="text-end">
					                        	 <button type="submit" class="btn btn-primary"><?php echo e(trans('market.save')); ?></button>
					                        </div>
										</form>
									</div>
								</div>
								<!-- /profile info -->


								<!-- Account settings -->
								<div class="card">
									<div class="card-header">
										<h5 class="mb-0"><?php echo e(trans('market.social_links')); ?></h5>
									</div>

									<div class="card-body">
										<form id="contacts-info" method="post" action="<?php echo e(route('admin.market.update.contacts',["slug"=>"sai-market"])); ?>" >
                                            <?php echo csrf_field(); ?>
											<div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.email')); ?></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-paper-plane-tilt
                                                                "></i></span>
                                                            <input type="text" name="contact_email" value="<?php echo e($market->contact_email); ?>" class="form-control" >
                                                        </div>
													</div>
												</div>

												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label"><?php echo e(trans('market.phone')); ?></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-phone"></i></span>
                                                            <input type="text" name="contact_phone" value="<?php echo e($market->contact_phone); ?>" class="form-control" required>
                                                        </div>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label"><?php echo e(trans('market.facebook')); ?></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-facebook-logo"></i></span>
                                                            <input type="text" name="facebook" value="<?php echo e($market->facebook); ?>" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>


											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label"><?php echo e(trans('market.youtube')); ?></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-youtube-logo"></i></span>
                                                            <input type="text" name="youtube" value="<?php echo e($market->youtube); ?>" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>


											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label"><?php echo e(trans('market.twitter')); ?></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-twitter-logo"></i></span>
                                                            <input type="text" name="twitter" value="<?php echo e($market->twitter); ?>" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>



											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label"><?php echo e(trans('market.instagram')); ?></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-instagram-logo"></i></span>
                                                            <input type="text" name="instagram" value="<?php echo e($market->instagram); ?>" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>

					                        <div class="text-end">
					                        	<button type="submit" class="btn btn-primary"><?php echo e(trans('market.save_change')); ?></button>
					                        </div>
				                        </form>
									</div>
								</div>
								<!-- /account settings -->

					    	</div>
						</div>
						<!-- /left content -->


						<!-- Right sidebar component -->
						<div class="sidebar sidebar-component sidebar-expand-lg bg-transparent shadow-none order-1 order-lg-2 ms-lg-3 mb-3">

							<!-- Sidebar content -->
							<div class="sidebar-content">



								<!-- Balance changes -->
                                <div class="card">
                                    <div class="sidebar-section-header border-bottom">
                                        <span class="fw-semibold"><?php echo e(trans('market.open_times')); ?></span>
                                    </div>

                                    <div class="nav nav-sidebar">
                                        <?php $__currentLoopData = $market->market_open_times; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $time): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link">
                                                <?php echo e($time->day->day.': '.\Carbon\Carbon::parse($time->from_time)->format('g:i A').' - '.\Carbon\Carbon::parse($time->to_time)->format('g:i A')); ?>

                                            </a>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
								<!-- /balance changes -->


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
    $(document).ready(function() {
        $('#basic-info').validate({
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
                    logo: {
                        extension: "jpg,jpeg,png",
                        filesize: 2,
                    },
                    market_name_en:{
                        required:true,
                        minlength: 2,
                    },
                    market_name_ar:{
                        required:true,
                        minlength: 2,
                    },
                    city_id:{
                        required:true,
                    },
                    area_id:{
                        required:true,
                    },
                    "categories[]":{
                        required:true,
                    },
                    market_cover: {
                        extension: "jpg,jpeg,png",
                        filesize: 2,
                    },
                    lat:{
                        required:true,
                    },
                    lng:{
                        required:true,
                    },

                },
                messages: {

                    logo: {
                        extension: "type of file not correct",
                        filesize: "file size more than 2 mega",
                    },
                    market_cover: {
                        extension: "type of file not correct",
                        filesize: "file size more than 2 mega",
                    },
                    market_name_en:{
                        required: 'this field is required',
                        minlength: 'min length is 2 char',
                    },
                    market_name_ar:{
                        required: 'this field is required',
                        minlength: 'min length is 2 char',
                    },
                    city_id:{
                        required: 'you must select your city',
                    },
                    area_id:{
                        required: 'you must select your area',
                    },
                    "categories[]":{
                        required: 'you must select at least one category',
                    },
                    lat:{
                        required: 'you must select your location',
                    },
                    lng:{
                        required: 'you must select your location',
                    },
                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });


    $(document).ready(function() {
        $('#contacts-info').validate({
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
                    email: {
                        required:true,
                        email:true,
                    },
                    phone:{
                        required:true,
                    }
                },
                messages: {
                    email:{
                        required: 'you must add your email',
                    },
                    phone:{
                        required: 'you must add your phone',
                    }
                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });

</script>
<script>
    // Clickable optgroups
  $('#types').select2({
      minimumResultsForSearch: Infinity,
      multiple: true,
  });
</script>

<script>


    $(document).ready(function() {
        var lat = $('#lat').val() != null ? $('#lat').val() : 46.15242437752303;
        var lng = $('#lng').val() != null ? $('#lng').val() : 2.7470703125;

        $('#us2').locationpicker({
            location: {latitude: lat , longitude: lng},
            radius: 0,
            inputBinding: {
                latitudeInput: $('#lat'),
                longitudeInput: $('#lng'),
                locationNameInput: $('#location')
            },
            enableAutocomplete: true,
            onchanged: function(currentLocation, radius, isMarkerDropped) {
               // alert("Location changed. New location (" + currentLocation.latitude + ", " + currentLocation.longitude + ")");
            }
        });

    });

</script>


<?php $__env->stopPush(); ?>

<?php echo $__env->make('market.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views/market/auth/profile.blade.php ENDPATH**/ ?>
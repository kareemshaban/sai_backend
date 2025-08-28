@extends('market.layout.app')

<style>
.navbar-nav-link.active, .navbar-nav-link.show, .navbar-nav-link[aria-expanded=true] {
    color: var(--navbar-active-color);
    background-color: var(--navbar-active-bg)!important;
}


</style>
@section('content')

				<!-- Page header -->
				<div class="page-header page-header-light shadow">
					<div class="page-header-content d-lg-flex">
						<div class="d-flex">
							<h4 class="page-title mb-0">
								<span class="fw-normal">{{ $page_name }}</span>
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
								<a href="{{ route('admin.market.home',["slug"=>"sai-market"]) }}" class="breadcrumb-item">{{ trans('market.home') }}</a>
								<span class="breadcrumb-item active-page">{{ $page_name }}</span>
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
					<div class="profile-cover-img" style="background-image: url({{ $market->market_cover }})"></div>
					<div class="d-flex align-items-center text-center text-lg-start flex-column flex-lg-row position-absolute start-0 end-0 bottom-0 mx-3 mb-3">
						<div class="me-lg-3 mb-2 mb-lg-0">
							<a href="#">
								<img src="{{ $market->logo }}" class="img-thumbnail rounded-circle shadow" width="100" height="100" alt="">
							</a>
						</div>

						<div class="profile-cover-text text-white">
				    		<h1 class="mb-0">{{ $market->name }}</h1>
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
										<span class="d-none d-lg-inline-block ms-2">{{ trans('market.market-info') }}</span>
									</div>
								</a>
							</li>
							{{-- <li class="nav-item me-1">
								<a href="#schedule" class="navbar-nav-link navbar-nav-link-icon rounded" data-bs-toggle="tab">
									<div class="d-flex align-items-center mx-lg-1">
										<i class="ph-calendar"></i>
										<span class="d-none d-lg-inline-block ms-2">
											Schedule
											<span class="badge bg-success rounded-pill ms-auto ms-lg-2">32</span>
										</span>
									</div>
								</a>
							</li> --}}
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
										<h5 class="mb-0">{{ trans('market.market-info') }}</h5>
									</div>

									<div class="card-body">
										<form id="basic-info" method="post" action="{{ route('admin.market.update.info',["slug"=>"sai-market"]) }}" enctype="multipart/form-data">
                                            @csrf
											<div class="row">

                                                <input type="hidden" id="slug" name="slug" value="{{ $market->slug }}" class="form-control" readonly>
											</div>



											{{-- <div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.city') }}</label>
                                                        <select id="cities_list" name="city_id" class="form-control" required>
                                                            @if ($market->area_id != null)
                                                            <option value="{{ $market->area->city_id }}" selected>{{ $market->area->city->name }}</option>
                                                            @endif
                                                        </select>
                                                        @if($errors->has('city_id'))
                                                        <div class="form-text text-danger">{{ $errors->first('city_id') }}</div>
                                                        @endif
													</div>
												</div>
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.area') }}</label>
                                                        <select id="areas_list" name="area_id" class="form-control" required>
                                                            @if ($market->area_id != null)
                                                                <option value="{{ $market->area_id }}" selected>{{ $market->area->name }}</option>
                                                            @endif
                                                        </select>
                                                        @if($errors->has('area_id'))
                                                        <div class="form-text text-danger">{{ $errors->first('area_id') }}</div>
                                                        @endif
													</div>
												</div>

											</div> --}}




				                        	<div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.logo') }}</label>
														<input type="file" name="logo" value="{{ $market->logo }}" class="form-control" >
				                                    	<div class="form-text text-muted">{{ trans('market.img_validation') }}</div>
                                                        @if($errors->has('logo'))
                                                        <div class="form-text text-danger">{{ $errors->first('logo') }}</div>
                                                        @endif
				                                	</div>
												</div>

												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.market_cover') }}</label>
														<input type="file" name="market_cover" value="{{ $market->market_cover }}" class="form-control" >
				                                    	<div class="form-text text-muted">{{ trans('market.img_validation') }}</div>
                                                        @if($errors->has('market_cover'))
                                                        <div class="form-text text-danger">{{ $errors->first('market_cover') }}</div>
                                                        @endif
				                                	</div>
												</div>
				                        	</div>


                                            <div class="row">

                                                <div class="col-lg-6">
													<div class="mb-3">
                                                        <label class="form-label">{{ trans('market.preparation_time_from') }}</label>
														<input min=0 type="number" name="preparation_time_from" value="{{ json_decode($market->preparation_time_range,true)['from'] }}" class="form-control" >
                                                        <div class="form-text text-muted">{{ trans('market.in_minutes') }}</div>
                                                        @if($errors->has('preparation_time'))
                                                        <div class="form-text text-danger">{{ $errors->first('preparation_time') }}</div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
													<div class="mb-3">
                                                        <label class="form-label">{{ trans('market.preparation_time_to') }}</label>
														<input min=0 type="number" name="preparation_time_to" value="{{ json_decode($market->preparation_time_range,true)['to'] }}" class="form-control" >
                                                        <div class="form-text text-muted">{{ trans('market.in_minutes') }}</div>
                                                        @if($errors->has('preparation_time'))
                                                        <div class="form-text text-danger">{{ $errors->first('preparation_time') }}</div>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>


                                            <div class="row">
                                                <div class="col-lg-12">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.description_en') }}</label>
                                                        <textarea name="description_en"  class="form-control editor" placeholder="Market description">
                                                            {!! $market->getTranslation('description','en') !!}
                                                        </textarea>
                                                        @if($errors->has('description_en'))
                                                        <div class="form-text text-danger">{{ $errors->first('description_en') }}</div>
                                                        @endif
                                                    </div>
												</div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.description_ar') }}</label>
                                                        <textarea name="description_ar"  class="form-control editor" placeholder="Market description">
                                                            {!! $market->getTranslation('description','ar') !!}
                                                        </textarea>
                                                        @if($errors->has('description_ar'))
                                                        <div class="form-text text-danger">{{ $errors->first('description_ar') }}</div>
                                                        @endif
                                                    </div>
												</div>
                                            </div>

                                            <div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.payment_types') }}</label>
                                                        <select name="payment_types[]" class="form-control select" multiple>

                                                            <option value="cash" {{ in_array('cash',json_decode($market->payment_type,true)) ? 'selected' : '' }} >{{ trans('market.cash') }}</option>
                                                            <option value="card" {{ in_array('card',json_decode($market->payment_type,true)) ? 'selected' : '' }} >{{ trans('market.card') }}</option>

                                                        </select>
                                                        @if($errors->has('payment_types'))
                                                        <div class="form-text text-danger">{{ $errors->first('payment_types') }}</div>
                                                        @endif
													</div>
												</div>
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.delivery_types') }}</label>
                                                        <select multiple id="delivery" name="delivery_types[]" class="form-control select" required>
                                                                <option value="from_market" {{ in_array('from_market',json_decode($market->delivery_type,true)) ? 'selected' : '' }} >{{ trans('market.from_market') }}</option>
                                                                <option value="to_address" {{ in_array('to_address', json_decode($market->delivery_type,true)) ? 'selected' : '' }} >{{ trans('market.to_address') }}</option>
                                                        </select>
                                                        @if($errors->has('delivery_types'))
                                                        <div class="form-text text-danger">{{ $errors->first('delivery_types') }}</div>
                                                        @endif
													</div>
												</div>

											</div>

                                            <div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.address_ar') }}</label>
														<input type="text" id="address_ar" name="address_ar" value="{{ $market->getTranslation('address','ar') }}"  class="form-control" required>
													</div>
												</div>
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.address_en') }}</label>
														<input type="text" id="address_en" name="address_en" value="{{ $market->getTranslation('address','en') }}" class="form-control" required>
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
                                                                    <input type="text" class="form-control" value="{{ $market->lat }}" name="lat" id="lat" required>
                                                                    @if($errors->has('lat'))
                                                                    <div class="form-text text-danger">{{ $errors->first('lat') }}</div>
                                                                    @endif
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Longitude:</label>
                                                                    <input type="text" class="form-control" value="{{ $market->lng }}" name="lng" id="lng" required>
                                                                    @if($errors->has('lng'))
                                                                    <div class="form-text text-danger">{{ $errors->first('lng') }}</div>
                                                                    @endif
                                                                </div>
                                                    </div>
                                                </div>
                                            </div>

					                        <div class="text-end">
					                        	 <button type="submit" class="btn btn-primary">{{ trans('market.save') }}</button>
					                        </div>
										</form>
									</div>
								</div>
								<!-- /profile info -->


								<!-- Account settings -->
								<div class="card">
									<div class="card-header">
										<h5 class="mb-0">{{ trans('market.social_links') }}</h5>
									</div>

									<div class="card-body">
										<form id="contacts-info" method="post" action="{{ route('admin.market.update.contacts',["slug"=>"sai-market"]) }}" >
                                            @csrf
											<div class="row">
												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.email') }}</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-paper-plane-tilt
                                                                "></i></span>
                                                            <input type="text" name="contact_email" value="{{ $market->contact_email }}" class="form-control" >
                                                        </div>
													</div>
												</div>

												<div class="col-lg-6">
													<div class="mb-3">
														<label class="form-label">{{ trans('market.phone') }}</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-phone"></i></span>
                                                            <input type="text" name="contact_phone" value="{{ $market->contact_phone }}" class="form-control" required>
                                                        </div>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ trans('market.facebook') }}</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-facebook-logo"></i></span>
                                                            <input type="text" name="facebook" value="{{ $market->facebook }}" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>


											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ trans('market.youtube') }}</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-youtube-logo"></i></span>
                                                            <input type="text" name="youtube" value="{{ $market->youtube }}" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>


											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ trans('market.twitter') }}</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-twitter-logo"></i></span>
                                                            <input type="text" name="twitter" value="{{ $market->twitter }}" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>



											<div class="row">
												<div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ trans('market.instagram') }}</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="ph-instagram-logo"></i></span>
                                                            <input type="text" name="instagram" value="{{ $market->instagram }}" class="form-control" >
                                                        </div>
                                                    </div>

												</div>
											</div>

					                        <div class="text-end">
					                        	<button type="submit" class="btn btn-primary">{{ trans('market.save_change') }}</button>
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
                                        <span class="fw-semibold">{{ trans('market.open_times') }}</span>
                                    </div>

                                    <div class="nav nav-sidebar">
                                        @foreach ($market->market_open_times as $time)
                                        <li class="nav-item">
                                            <a href="#" class="nav-link">
                                                {{ $time->day->day.': '.\Carbon\Carbon::parse($time->from_time)->format('g:i A').' - '.\Carbon\Carbon::parse($time->to_time)->format('g:i A') }}
                                            </a>
                                        </li>
                                        @endforeach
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

@endsection

@push('scripts')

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


@endpush

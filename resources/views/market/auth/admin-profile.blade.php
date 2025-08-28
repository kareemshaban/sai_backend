@extends('market.layout.app')

@section('content')
<!-- Content area -->
<div class="content">

    <!-- Inner container -->
    <div class="d-lg-flex align-items-lg-start">

        <!-- Left sidebar component -->
        <div class="sidebar sidebar-component sidebar-expand-lg bg-transparent shadow-none me-lg-3">

            <!-- Sidebar content -->
            <div class="sidebar-content">

                <!-- Navigation -->
                <div class="card">
                    <div class="sidebar-section-body text-center">
                        <div class="card-img-actions d-inline-block mb-3">
                            <img id="output" class="img-fluid rounded-circle" src="{{  getImagePath(auth()->user()->profile_img) }}" width="150" height="150" alt="">

                            <div class="card-img-actions-overlay card-img rounded-circle">
                                <a href="{{ getImagePath(auth()->user()->profile_img) }}" class="btn btn-outline-white btn-icon rounded-pill" data-bs-popup="lightbox" data-gallery="gallery1">
                                    <i class="ph-pencil"></i>
                                </a>
                            </div>

                        </div>

                        <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                        <span class="text-muted">{{ auth()->user()->email }}</span>
                    </div>

                    <ul class="nav nav-sidebar">
                        <li class="nav-item">
                            <a href="#update-profile" class="nav-link active" data-bs-toggle="tab">
                                <i class="ph-address-book me-2"></i>
                                {{ trans('dashboard.basic_info') }}

                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="#update-password" class="nav-link" data-bs-toggle="tab">
                                <i class="ph-password me-2"></i>
                                {{ trans('dashboard.password_update') }}

                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="#update-email" class="nav-link" data-bs-toggle="tab">
                                <i class="ph-user-circle me-2"></i>
                                {{ trans('dashboard.email_update') }}

                            </a>
                        </li>
                        <li class="nav-item-divider"></li>
                        <li class="nav-item">
                            <a href="{{ route('market.login',["slug"=>$market->slug]) }}" class="nav-link">
                                <i class="ph-sign-out me-2"></i>
                                {{ trans('dashboard.logout') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- /navigation -->

            </div>
            <!-- /sidebar content -->

        </div>
        <!-- /left sidebar component -->


        <!-- Right content -->
        <div class="tab-content flex-fill">


            <div class="tab-pane fade active show" id="update-profile">

                <!-- Account settings -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ trans('dashboard.basic_info') }}</h5>
                    </div>

                    <div class="card-body">
                        <form id="update-basic-form" method="POST" action="{{ route('market.admin.update.info',["slug"=>$market->slug]) }}" enctype="multipart/form-data">

                            @csrf

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ trans('dashboard.name') }}</label>
                                        <input name="username" type="text" value="{{ auth()->user()->name }}"  class="form-control">
                                        @if($errors->has('username'))
                                            <div class="form-text text-danger">{{ $errors->first('username') }}</div>
                                        @endif

                                    </div>
                                </div>

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">{{ trans('dashboard.profile_img') }}</label>
                                            <input name="profileimg" value="{{ auth()->user()->profile_img }}" type="file" class="form-control" onchange="loadFile(event)">
                                            @if($errors->has('profileimg'))
                                                <div class="form-text text-danger">{{ $errors->first('profileimg') }}</div>
                                            @endif

                                            <div class="form-text text-muted">{{ trans('dashboard.img_validation') }}</div>
                                        </div>
                                    </div>


                            </div>


                            <div class="text-end">
                                <button type="submit" class="btn add-btn">{{ trans('dashboard.save_change') }}</button>
                            </div>

                        </form>
                    </div>
                </div>
                <!-- /account settings -->
            </div>

           <div class="tab-pane fade" id="update-password">

                <!-- Account settings -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ trans('dashboard.password_update') }}</h5>
                    </div>

                    <div class="card-body">
                        <form id="update-password-form" method="POST" action="{{ route('market.update.password',["slug"=>$market->slug]) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ trans('dashboard.new_password') }}</label>
                                        <input id="new_password" name="newpassword" type="password" placeholder="Enter new password" class="form-control">
                                            @if($errors->has('newpassword'))
                                            <div class="form-text text-danger">{{ $errors->first('newpassword') }}</div>
                                            @endif

                                    </div>
                                </div>




                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ trans('dashboard.current_password') }}</label>
                                        <input name="currentpassword" type="password" value="password"  class="form-control">
                                             @if($errors->has('currentpassword'))
                                            <div class="form-text text-danger">{{ $errors->first('currentpassword') }}</div>
                                            @endif

                                    </div>
                                </div>

                            </div>


                            <div class="row">

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ trans('dashboard.password_verification') }}</label>
                                        <input id="confirm_password" name="confirmpassword" type="password" placeholder="Confirm new password" class="form-control">
                                            @if($errors->has('confirmpassword'))
                                            <div class="form-text text-danger">{{ $errors->first('confirmpassword') }}</div>
                                            @endif

                                    </div>
                                </div>

                            </div>



                            <div class="text-end">
                                <button type="submit" class="btn add-btn">{{ trans('dashboard.save_change') }}</button>
                            </div>

                        </form>
                    </div>
                </div>
                <!-- /account settings -->
            </div>

            <div class="tab-pane fade" id="update-email">

                <!-- Update email -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ trans('dashboard.email_update') }}</h5>
                    </div>

                    <div class="card-body">
                        <form id="update-email-form" action="{{ route('market.update.email',["slug"=>$market->slug]) }}" method="POST" enctype="multipart/form-data">

                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ trans('dashboard.current_email') }}</label>
                                        <input name="currentemail" type="email" placeholder="Your old email" class="form-control">
                                            @if($errors->has('currentemail'))
                                            <div class="form-text text-danger">{{ $errors->first('currentemail') }}</div>
                                            @endif
                                    </div>
                                </div>


                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ trans('dashboard.new_email') }}</label>
                                        <input name="newemail" type="email" placeholder="New email"  class="form-control">
                                           @if($errors->has('newemail'))
                                            <div class="form-text text-danger">{{ $errors->first('newemail') }}</div>
                                            @endif
                                    </div>
                                </div>

                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn add-btn">{{ trans('dashboard.save_change') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /Update email -->

            </div>

        </div>
        <!-- /right content -->

    </div>
    <!-- /inner container -->

</div>
<!-- /content area -->
@endsection

@push('scripts')

    <script>
      var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
          URL.revokeObjectURL(output.src) // free memory
        }
      };
    </script>

<script>

     $(document).ready(function() {

        $('#update-basic-form').validate({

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
                    username:{
                         required: true,
                    },
                    profileimg: {
                        extension: "jpg,jpeg,png,gif",
                        filesize: 2,
                    },



                },
                messages: {
                    username:{
                        required: "this field is required",
                    },
                    profileimg: {
                        extension: "type of file not correct",
                        filesize: "file size more than 2 mega",
                    }
                },
        });

        $('#update-password-form').validate({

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

                    newpassword: {

                        pwcheck: $('#new_password').val(),
                    },
                    confirmpassword: {

                        equalTo: "#new_password",
                        pwcheck: $('#confirm_password').val(),
                    },

                },
                messages: {
                    newpassword: {
                        pwcheck: "password must be more than or equal 8 char",

                    },
                    confirmpassword: {

                        equalTo: "password confirmation not confirm with password",
                    },
                },
        });

        $('#update-email-form').validate({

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

                    currentemail: {
                        required: true,
                        email: true,
                    },
                    newemail: {
                        required: true,
                        email: true,
                    },
                }
        });


        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });

        $.validator.addMethod("pwcheck",
        function(password) {
            return password.length >= 8;
        });


     });


</script>


@endpush

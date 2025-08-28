@extends('layout.app')

@section('content')
<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                {{ $page_name }}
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
                <a href="#" class="breadcrumb-item">{{ trans('dashboard.home') }}</a>
                <a href="{{ route('admin.admins') }}" class="breadcrumb-item">{{ trans('dashboard.admins') }}</a>
                <span class="breadcrumb-item active-page">{{ $page_name }}</span>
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
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">{{ $page_name }}</h5>
                    </div>

                    <div class="card-body">
                        <form id="add-admin-form" action="{{ route('admin.admin.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label>{{ trans('dashboard.name') }}</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                @if($errors->has('name'))
                                <div class="form-text text-danger">{{ $errors->first('name') }}</div>
                                @endif
                            </div>


                            <div class="form-group mb-3">
                                <label>{{ trans('dashboard.email') }}</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" >
                                @if($errors->has('email'))
                                <div class="form-text text-danger">{{ $errors->first('email') }}</div>
                                @endif
                            </div>
                            
                            <div class="form-group mb-3">
                                <label>{{ trans('dashboard.phone') }}</label>
                                <input type="phone" name="phone" class="form-control" value="{{ old('phone') }}" >
                                @if($errors->has('phone'))
                                <div class="form-text text-danger">{{ $errors->first('phone') }}</div>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ trans('dashboard.password') }}</label>
                                <input type="password" id="password" name="password" class="form-control" value="{{ old('password') }}" required>
                                @if($errors->has('password'))
                                <div class="form-text text-danger">{{ $errors->first('password') }}</div>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ trans('dashboard.roles') }}</label>
                                <select id="roles" class="form-control" name="roles[]" multiple required>
                                    @foreach ($roles as $role)
                                    <option value="{{$role->id}}">{{$role->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="text-right mb-3">
                                <button type="submit" class="btn btn-primary">{{ trans('dashboard.submit') }} <i
                                 class="icon-paperplane ml-2"></i></button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')

    <script>
    $(document).ready(function(){
        $('#roles').select2();
    });
    </script>
    <script>
        // Initialize
        $(document).ready(function() {

            $('#add-admin-form').validate({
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
                        name: {
                            required: true,
                            minlength: 2,
                        },
                        email: {
                            required: true,
                            checkemail: $('#email').val(),
                        },
                        phone: {
                            required: true,
                        },
                        password:{
                            required: true,
                            pwcheck: $('#password').val(),
                        }

                    },

            });

            $.validator.addMethod("checkemail",
            function(email) {
                var pattern = /^([a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+(\.[a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+)*|"((([ \t]*\r\n)?[ \t]+)?([\x01-\x08\x0b\x0c\x0e-\x1f\x7f\x21\x23-\x5b\x5d-\x7e\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|\\[\x01-\x09\x0b\x0c\x0d-\x7f\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))*(([ \t]*\r\n)?[ \t]+)?")@(([a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.)+([a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.?$/i;
                return pattern.test(email);
            });

            $.validator.addMethod("pwcheck",
            function(password) {
                return password.length >= 8;
            });

        });

    </script>

    <script>
        $(document).ready(function() {
            $('.custom-control-input').val('open');
            $('.custom-radio').on("change",'.custom-control-input',function(){
                $("input[name=statue]").val($(this).attr('id'));
                // not(this).val($(this).attr('id'));
            });
        });
    </script>

@endpush


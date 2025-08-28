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
                <a href="{{ route('admin.roles.index') }}" class="breadcrumb-item">{{ trans('dashboard.roles') }}</a>
                <span class="breadcrumb-item">{{ $page_name }}</span>
                <span class="breadcrumb-item active-page">{{ $role->name }}</span>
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
                        <form action="{{ route('admin.roles.update',$role->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label>{{ trans('dashboard.role') }}</label>
                                <input name="name" id="name" type="text" class="form-control" value="{{ $role->name }}" required>
                                @if($errors->has('name'))
                                <div class="form-text text-danger">{{ $errors->first('name') }}</div>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <label> {{ trans('dashboard.permissions') }} </label>

                                <select data-placeholder="select a permissions..." id="permissions" name="permissions[]" class="form-control select" multiple data-fouc>

                                    <optgroup label="{{ trans('dashboard.categories') }}">

                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "category" )
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach

                                    </optgroup>


                                    <optgroup label="{{ trans('dashboard.tags') }}">

                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "tag" )
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach

                                    </optgroup>
                                    
                                    
                                    <optgroup label="{{ trans('dashboard.pereferences') }}">

                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "pereference" )
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach

                                    </optgroup>
                                    
                                    
                                   <optgroup label="{{ trans('dashboard.chatrooms') }}">

                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "chatroom" )
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach

                                    </optgroup>
                                    
                                    <optgroup label="{{ trans('dashboard.gifts') }}">

                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "gift" )
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach

                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.country') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "country")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                  


                                     <optgroup label="{{ trans('dashboard.units') }}">

                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "unit" )
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach

                                    </optgroup>
                                    
                                    <optgroup label="{{ trans('dashboard.replacement_codes') }}">

                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "code" )
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach

                                    </optgroup>


                                    <optgroup label="{{ trans('dashboard.settings') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "setting")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.pages') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "page")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>


                                     <optgroup label="{{ trans('dashboard.coupons') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "coupon")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>


                                    <optgroup label="{{ trans('dashboard.admin-managment') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "admin")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.role-managment') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "role")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.user-managment') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "user")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>


                                    <optgroup label="{{ trans('dashboard.admin-managment') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "admin")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.notifications') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "notification")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.statistics') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "statistics")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.banners') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "banner")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="{{ trans('dashboard.profile') }}">
                                        @foreach ($permissions as $permission)
                                            @if ( explode("-",$permission->name)[1] == "email")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif

                                            @if ( explode("-",$permission->name)[1] == "password")
                                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'selected' : '' }}>{{ trans('dashboard.'.$permission->name) }}</option>
                                            @endif

                                        @endforeach
                                    </optgroup>


                                </select>
                                @if($errors->has('permissions'))
                                <div class="form-text text-danger">{{ $errors->first('permissions') }}</div>
                                @endif

                                <div class="custom-control custom-checkbox text-left mb-2 mt-2">
                                    <input  type="checkbox" class="custom-control-input" id="cc_lss_c">
                                    <label class="custom-control-label" for="cc_lss_c">{{ trans('dashboard.select-all') }}</label>
                                </div>

                            </div>

                            <div class="text-right mb-3">
                                <button type="submit" class="btn btn-primary">{{ trans('dashboard.submit') }}<i class="icon-paperplane ml-2"></i></button>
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
        // Clickable optgroups
        $(document).ready(function() {

        $("#permissions").select2({
            multiple: true,
            placeholder: "اختر الصلاحيات",
            minimumResultsForSearch: Infinity
        });

        $(document).on("click", ".select2-results__group", function(){


            var groupName = $(this).html();
            var options = $('#permissions option');

            $.each(options, function(key, value){

                if($(value)[0].parentElement.label.indexOf(groupName) >= 0){
                    $(value).prop("selected","selected");
                }

            });

            $("#permissions").trigger("change");
            $("#permissions").select2('close');

        });
    });

    $(document).ready(function() {
            $("#cc_lss_c").click(function(){
                if($("#cc_lss_c").is(':checked') ){ //select all
                    console.log("chickeed");
                    $("#permissions").find('option').prop("selected",true);
                    $("#permissions").trigger('change');
                } else { //deselect all
                    $("#permissions").find('option').prop("selected",false);
                    $("#permissions").trigger('change');
                }
           });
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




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
        <div class="col-lg-10">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ $page_name }}</h5>
                </div>

                <div class="card-body">
                    <form id="category-form" action="{{route('admin.send.notification')}}" method="POST" enctype="multipart/form-data">
                        
                        @csrf
                        
                        
                        <div class="form-group">
                            <label>{{ trans('dashboard.notification_title_en') }}</label>
                            
                            <div class="form-group form-group-feedback form-group-feedback-left">
								<input type="text" name="title_en" class="form-control form-control-sm"   required>
								<div class="form-control-feedback form-control-feedback-sm">
									<i class="icon-bubbles2"></i>
								</div>
							</div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>{{ trans('dashboard.notification_title_ar') }}</label>
                            
                            <div class="form-group form-group-feedback form-group-feedback-left">
								<input type="text" name="title_ar" class="form-control form-control-sm"   required>
								<div class="form-control-feedback form-control-feedback-sm">
									<i class="icon-bubbles2"></i>
								</div>
							</div>
                        </div>
                        
                         <div class="form-group mb-3">
                            <label>{{ trans('dashboard.notification_description_en') }}</label>
                            <textarea name="message_en" id="description_en" class="form-control"  value="{{ old('description') }}" style="width:800px; height:300px" >
                            </textarea>
                        </div>
                        
                         <div class="form-group mb-3">
                            <label>{{ trans('dashboard.notification_description_ar') }}</label>
                            <textarea name="message_ar" id="description_ar" class="form-control"  value="{{ old('description') }}" style="width:800px; height:300px" >
                            </textarea>
                        </div>
                        
                        
                         <div class="form-group mb-3">
                            <label class="form-label">{{ trans('dashboard.image') }} </label>
                            <input type="file" name="image" class="form-control" accept="image/png, image/jpg, image/jpeg" required>
                            <div class="form-text text-muted">{{ trans('dashboard.img_validation') }}</div>
                        </div>

                       

                        <div class="text-right mb-3">
                            <button type="submit" class="btn submit-btn">{{ trans('dashboard.submit') }} <i class="icon-paperplane ml-2"></i></button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')

    


@endpush


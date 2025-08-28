
<script src="https://sdk.amazonaws.com/js/aws-sdk-2.148.0.min.js"></script>
<style>
                .progress_test {
                  
                    width: 28%;
                    height: 15px;
                    box-shadow: 0 0 5px #8e1839;
                    background: white;
                    border-radius: 10px;
                    overflow: hidden;
                 
                    margin-top: 7%;
                }

                .bar {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 0;
                    height: 15px;
                    border-radius: 10px;
                    background: #8E1839;
                }

     </style>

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
                <a href="<?php echo e(route('admin.premium.category.privilges',["id"=>$category->id])); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.privileges')); ?></a>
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
        <div class="col-lg-10">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><?php echo e($page_name); ?></h5>
                </div>

                <div class="card-body">
                    <form id="tag-form" action="<?php echo e(route('admin.update.privilge',['category_id'=>$category->id,'privilege_id'=>$privileg_id])); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" id="path_name" name="path_name" value="<?php echo e($path_name); ?>">
                       <input type="hidden" id="category_id" name="category_id" value="<?php echo e($category->id); ?>">
                       <input type="hidden" id="category_name" name="category_name" value="<?php echo e($category->name); ?>">
  
                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                            <textarea name="description_ar" id="description_ar" class="form-control"   style="width:800px; height:300px" >
                                <?php echo e($privileg_category->getTranslation('description','ar')); ?>

                            </textarea>
                        </div>


                        <div class="form-group mb-3">
                            <label><?php echo e(trans('dashboard.description_en')); ?></label>
                            <textarea name="description_en" id="description_en" class="form-control"  style="width:800px; height:300px" >
                                <?php echo e($privileg_category->getTranslation('description','en')); ?>

                            </textarea>
                        </div>

                        <div class="mt-3">
        
                                <div class="mb-3">

                                    <label class="form-label"><?php echo e(trans('dashboard.file')); ?></label> 
                                    <input type="file" id="file" value="<?php echo e($privileg_category->file); ?>" name="file" class="form-control direct_upload" require>
                                    <div class="form-text text-muted"> Accepted format is : svga </div>

                                    <input type="hidden" name="file_name" id="file-name" value="">

                                </div>

                                <div class="mb-3">

                                   <div class="progress">
									<div class="progress-bar progress-bar-striped progress-bar-animated bg-purple"  aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                      <span class="uploaded-state"></span>
                                   </div>
								   </div>
                                </div>
        
                            </div>
        
                        </div>


                        <div class="text-right mb-3" style="margin-left: 2%;">
                            <button  class="btn submit-btn"><?php echo e(trans('dashboard.submit')); ?> <i class="icon-paperplane ml-2"></i></button>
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
                    gold_value:{
                        min: 0,
                        maxlength: 6,
                    },
                    image:{
                        filesize: 2,
                    },
                    video:{
                        extension: "mp4,svga",
                    }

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
                    gold_value:{
                        min: 'invalid number',
                        maxlength: 'max number length is 6',
                    },
                    image:{
        
                        filesize: 'max file size is 2 mega',
                    },
                     video: {
                        extension : 'invalid mime type',
                    }

                }
        });

        $.validator.addMethod('filesize', function (value, element, param) {
                return this.optional(element) || (element.files[0].size <= param * 1000000)
        });
    });
    
    
    $(document).ready(function() {
        
        $('#categories_select_list').on('change',function(){
            
            var category_id = $(this).val();
     
            if(category_id == '4')
            {
                if($('#video').attr('value') != '')
                {
                    //has value
                     $('#video').prop('required',false);
                }
                else{
                    
                    //no value
                     $('#video').prop('required',true);
                }
                
            }
            else{
                
                 $('#video').prop('required',false);
            }
        
        });
    });

</script>


<script>
        $(document).ready( function() {
            
            $('.submit-btn').on('click',function() {

                       $("#tag-form").valid();
            
                        // Based on Glacier's example: http://docs.aws.amazon.com/AWSJavaScriptSDK/guide/examples.html#Amazon_Glacier__Multi-part_Upload
                        AWS.config.update({
                            accessKeyId: "AKIAZULF3GWY6XXCIJP6",
                            secretAccessKey: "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",
                            "region": "eu-north-1" 
                        }); 

                        var s3 = new AWS.S3();
                        var file = $("#file")[0].files[0];
                        $('#file-name').val($('#category_id').val()+'-'+file.name);

                        var opts = {queueSize: 2, partSize: 1024 * 1024 * 10};

                        var s3 = new AWS.S3();
                        var file = $("#file")[0].files[0];
                        
                        var params = {
                            Bucket: 'arablivebucket/primeum/'+$('#category_name').val(),
                            Key: $('#category_id').val() + '-'+file.name,
                            ContentType: file.type,
                            Body: file
                        };

                     
 
                s3.upload(params, opts, function (err, data) {
                                        
                    $('#results').html(err ? console.log('error') : console.log('ok') + data.Location);
                        if(err){
                            console.log(err);
                        }else{
                            ///$('#video-name').val(Date.now()+'-'+file.name);
                        }

                }).on("httpUploadProgress", (progress) => {
                        let uploaded = parseInt((progress.loaded * 100) / progress.total);

                                $('.progress-bar').css('width', uploaded + '%');
                                $('.progress-bar').attr('aria-valuenow',uploaded);
                                $('.uploaded-state').html(uploaded+'%');


                            this.setState({
                                progress: uploaded,
                                uploadText: "Uploading...",
                                uploading: true,
                            });
                    }).on('complete',() => {
                        console.log('ok');
                        $('#tag-form').submit();
                    });      
            });   
            
        });
     
    </script>


<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\yalla\privileges\svga-premiume.blade.php ENDPATH**/ ?>
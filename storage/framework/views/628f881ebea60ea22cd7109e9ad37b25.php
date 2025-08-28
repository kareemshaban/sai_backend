

<?php $__env->startSection('content'); ?>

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
                <a href="<?php echo e(route('admin.pages')); ?>" class="breadcrumb-item"><?php echo e($page->name); ?></a>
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

<div class="content">
<div class="row">
    <div class="col-lg-10">

        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><?php echo e($page_name); ?></h5>
                
                <?php if($page->id == '4'): ?>
                   <div class="text-right mb-3">
                        <a  id="add_question" class="<?php echo e(app()->getLocale() == "en" ? "btn-color-right  jui-button-icon-right" : "btn-color-left  jui-button-icon-left"); ?> btn w-100 w-sm-auto btn-grad">
                            <?php echo e(trans('dashboard.add_question')); ?> <i class="ph-circles-three-plus"></i>
                        </a>
                    </div>
                <?php endif; ?>
                            
            </div>

            <div class="card-body">
                <form id="category-form" action="<?php echo e(route('admin.page.update',$page->id)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    
                <?php if($page->id != '4'): ?>
                
                
                    <div class="form-group mb-3">
                        <label><?php echo e(trans('dashboard.description_en')); ?></label>
                        <textarea name="description_en" id="description_en" class="editor"  rows="4" cols="4" >
                            <?php echo e($page->getTranslation('content','en')); ?>

                        </textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label><?php echo e(trans('dashboard.description_ar')); ?></label>
                        <textarea name="description_ar" id="description_ar" class="editor"  rows="4" cols="4" >
                            <?php echo e($page->getTranslation('content','ar')); ?>

                        </textarea>
                    </div>
                    
                <?php endif; ?>    
                    
                    <?php if($page->id == '4'): ?>
                    
                         <!--edit questions-->
                         <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <div class="card card-body mb-3">
                            
                                    <div class="card-header d-flex align-items-center mb-3">
            							<h6 class="mb-0">Question #<?php echo e($faq->id); ?> </h6>
            							
            						</div>
                                
                                    <div class="accordion ">
                                        
                    						<div class="accordion-item">
                    							<div class="accordion-header">
                    								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#question1" aria-expanded="false">
                    									<i class="ph-question me-2"></i>
                    							         Question in english
                    								</button>
                    							</div>
                    
                    							<div id="question1" class="accordion-collapse collapse" style="">
                    								<div class="accordion-body">
                    							          <div class="form-group mb-3">
                                                        
                                                            
                                                               <label><?php echo e(trans('dashboard.question_title_en')); ?></label>
                                                                <textarea name="en_question_title_edit_<?php echo e($faq->id); ?>" id="en_question_title_<?php echo e($faq->id); ?>" class="form-control"  rows="4" cols="4" ><?php echo e($faq->question_en); ?></textarea>
                                                                                
                                                            </div>
                                                            
                                                            <div class="form-group mb-3">
                                                        
                                                            
                                                               <label><?php echo e(trans('dashboard.question_answer_en')); ?></label>
                                                                <textarea name="en_question_answer_edit_<?php echo e($faq->id); ?>" id="en_question_answer_<?php echo e($faq->id); ?>" class="form-control"  rows="4" cols="4" ><?php echo e($faq->answer_en); ?></textarea>
                                                                                
                                                            </div>
                    								</div>
                    							</div>
                    						</div>
                    
                    						<div class="accordion-item">
                    							<div class="accordion-header">
                    								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#question2">
                    									<i class="ph-question me-2"></i>
                    									Question in arabic
                    								</button>
                    							</div>
                    
                    							<div id="question2" class="accordion-collapse collapse">
                    								<div class="accordion-body">
                    								    <div class="form-group mb-3">
                                                        
                                                            
                                                               <label><?php echo e(trans('dashboard.question_title_ar')); ?></label>
                                                                <textarea name="ar_question_title_edit_<?php echo e($faq->id); ?>" id="ar_question_title_<?php echo e($faq->id); ?>" class="form-control"  rows="4" cols="4" ><?php echo e($faq->question_ar); ?></textarea>
                                                                                
                                                            </div>
                                                            
                                                            <div class="form-group mb-3">
                                                        
                                                               <label><?php echo e(trans('dashboard.question_answer_ar')); ?></label>
                                                                <textarea name="ar_question_answer_edit_<?php echo e($faq->id); ?>" id="ar_question_answer_<?php echo e($faq->id); ?>" class="form-control"  rows="4" cols="4" ><?php echo e($faq->answer_ar); ?></textarea>
                                                                                
                                                            </div>
                    								</div>
                    							</div>
                    						</div>
                    
                    				</div>
    					
    					
    					   </div>
                         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                         <!--edit questions -->
                    
                        <input name="group_question" id="group_question"  type="hidden">
                        
                        
                        
                       <div class="question_card">
                           
                           <?php if( count($faqs) == 0 ): ?>
                             <div class="card card-body mb-3">
                        
                                <div class="card-header d-flex align-items-center mb-3">
        							<h6 class="mb-0">Question #1 </h6>
        							
        						</div>
                            
                                <div class="accordion ">
                                    
                						<div class="accordion-item">
                							<div class="accordion-header">
                								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#question1" aria-expanded="false">
                									<i class="ph-question me-2"></i>
                							         Question in english
                								</button>
                							</div>
                
                							<div id="question1" class="accordion-collapse collapse" style="">
                								<div class="accordion-body">
                							          <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_title_en')); ?></label>
                                                            <textarea name="en_question_title_1" id="en_question_title_1" class="form-control"  rows="4" cols="4" >
                                              
                                                            </textarea>
                                                                            
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_answer_en')); ?></label>
                                                            <textarea name="en_question_answer_1" id="en_question_answer_1" class="form-control"  rows="4" cols="4" >
                                                            
                                                            </textarea>
                                                                            
                                                        </div>
                								</div>
                							</div>
                						</div>
                
                						<div class="accordion-item">
                							<div class="accordion-header">
                								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#question2">
                									<i class="ph-question me-2"></i>
                									Question in arabic
                								</button>
                							</div>
                
                							<div id="question2" class="accordion-collapse collapse">
                								<div class="accordion-body">
                								    <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_title_ar')); ?></label>
                                                            <textarea name="ar_question_title_1" id="ar_question_title_1" class="form-control"  rows="4" cols="4" >
                                              
                                                            </textarea>
                                                                            
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_answer_ar')); ?></label>
                                                            <textarea name="ar_question_answer_1" id="ar_question_answer_1" class="form-control"  rows="4" cols="4" >
                                                            
                                                            </textarea>
                                                                            
                                                        </div>
                								</div>
                							</div>
                						</div>
                
                				</div>
					
					
					   </div>
					       <?php endif; ?>
					       
					   </div>
						
                    <?php endif; ?>
                            

                       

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
 var base_url = '<?php echo url('/'); ?>';
        var all = document.querySelectorAll('.editor');
        var options = {
            filebrowserImageBrowseUrl: base_url+'/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: base_url+'/laravel-filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: base_url+'/laravel-filemanager?type=Files',
            filebrowserUploadUrl: base_url+'/laravel-filemanager/upload?type=Files&_token='
        };
        Array.from({length: all.length}, (v, k) => k).forEach((index) => {
            let element = all.item(index);
            CKEDITOR.replace( element,options);
        });
        </script>
        
        <script>
    var q = 1;
    var group_question = [q];
    $('#group_question').val(group_question);
    console.log( 'group_question : '+$('#group_question').val());
    var card = $('.question_card');
    
     $(document).ready(function(){
        $('#add_question').click(function () {
             q++;
             group_question.push(q);
             $('#group_question').val(group_question);
             console.log( 'group_question : '+$('#group_question').val());

            
            
             $('.question_card').append(
                `
                          <div class="question_content_`+q+` card card-body mb-3">
                        
                                <div class="card-header d-flex align-items-center mb-3">
        							<h6 class="mb-0">Question #`+q+` </h6>
        							<div class="ms-auto">
        		                		<a href="javascript:void(0);" name="remove_question" id="remove_question_`+q+`" class="remove_question text-body">
        		                			<i class="text-danger ph-trash"></i>
        		                		</a>
        		                	</div>
        						</div>
                            
                                <div class="accordion">
                                    
                						<div class="accordion-item">
                							<div class="accordion-header">
                								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#question1" aria-expanded="false">
                									<i class="ph-question me-2"></i>
                							         Question in english
                								</button>
                							</div>
                
                							<div id="question1" class="accordion-collapse collapse" style="">
                								<div class="accordion-body">
                							          <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_title_en')); ?></label>
                                                            <textarea name="en_question_title_`+q+`" id="en_question_title_`+q+`" class="form-control"  rows="4" cols="4" >
                                              
                                                            </textarea>
                                                                            
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_answer_en')); ?></label>
                                                            <textarea name="en_question_answer_`+q+`" id="en_question_answer_`+q+`" class="form-control"  rows="4" cols="4" >
                                                            
                                                            </textarea>
                                                                            
                                                        </div>
                								</div>
                							</div>
                						</div>
                
                						<div class="accordion-item">
                							<div class="accordion-header">
                								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#question2">
                									<i class="ph-question me-2"></i>
                									Question in arabic
                								</button>
                							</div>
                
                							<div id="question2" class="accordion-collapse collapse">
                								<div class="accordion-body">
                								    <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_title_ar')); ?></label>
                                                            <textarea name="ar_question_title_`+q+`" id="ar_question_title_`+q+`" class="form-control"  rows="4" cols="4" >
                                              
                                                            </textarea>
                                                                            
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                    
                                                        
                                                           <label><?php echo e(trans('dashboard.question_answer_ar')); ?></label>
                                                            <textarea name="ar_question_answer_`+q+`" id="ar_question_answer_`+q+`" class="form-control"  rows="4" cols="4" >
                                                            
                                                            </textarea>
                                                                            
                                                        </div>
                								</div>
                							</div>
                						</div>
                
                				</div>
					   </div>  `
            );
        });

        $(card).on('click', '.remove_question', function(e){
            e.preventDefault();
            var id= $(this).attr('id').split('_')[2];
            console.log('question : '+id);
            
            $('.question_content_'+id).remove();

            var filtered = group_question.filter(function(value, index, arr){
                    return value != id;
                });
                group_question = filtered;
                $('#group_question').val(group_question);

                console.log( 'group_question : '+$('#group_question').val());

                // $.ajax({
                //     url: '/delete/faqquestion/'+id,
                //     success: function(e)
                //     {
                //     console.log('choice deleted successfuly..');
                //     }
                // });    
        });

    });
</script>

<?php $__env->stopPush(); ?>


<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\app-pages\edit.blade.php ENDPATH**/ ?>
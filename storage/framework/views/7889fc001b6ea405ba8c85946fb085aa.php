

<?php $__env->startSection('content'); ?>

<!-- Page header -->
<div class="page-header page-header-light shadow">
    <div class="page-header-content d-lg-flex">
        <div class="d-flex">
            <h4 class="page-title mb-0">
                <?php echo e($page_name ." to : " . $user->name . " #". $user->id); ?> 
            </h4>
            
            <input type="hidden" name="user_id" id="user_id" value="<?php echo e($user->id); ?>">
            <input type="hidden" name="chat_id" id="chat_id" value="<?php echo e($chat_id); ?>">

            <a href="#page_header" class="btn btn-light align-self-center collapsed d-lg-none border-transparent rounded-pill p-0 ms-auto" data-bs-toggle="collapse">
                <i class="ph-caret-down collapsible-indicator ph-sm m-1"></i>
            </a>
        </div>

    </div>

   
</div>
<!-- /page header -->


<!-- Content area -->
<div class="content">

    <!-- Simple statistics -->
    
    <div class="card">
			<div class="card-header">
				<h5 class="mb-0">Chat Layout</h5>
			</div>

			<div class="card-body">
				<div class="media-chat-scrollable mb-3">
					<div class="media-chat vstack gap-2 chat-messages">
					
               
						
					</div>
				</div>

               
    				<input id="message" name="message" class="form-control form-control-content mb-3"  placeholder="Type message here and hit enter...">
                     <input type="hidden" id="token" name="token" value="<?php echo e(Session::get('token')); ?>">
    				<div class="d-flex align-items-center">
    
    					<button id="send-message" type="button" class="btn btn-primary ms-auto">
    						Send
    						<i class="ph-paper-plane-tilt ms-2"></i>
    					</button>
    				</div>
			
				
				
			</div>
		</div>

</div>
<!-- /content area -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
   <script src="https://js.pusher.com/8.0.1/pusher.min.js"></script>
   
   <script>
       
           //init pusher
           var base_url = '<?php echo url('/'); ?>';
           const endPoint  = "https://dreamwd.a2hosted.com/arab-liveapp/api/broadcasting/auth";
           var token = $('#token').val();
           
            const pusher = new Pusher("e940514bc5df15a423c0", {
              cluster: "ap1",
              authEndpoint: endPoint,
              auth: {
                  headers: {
                      "Authorization": `Bearer ${token}`,
                      "Access-Control-Allow-Origin": "*"
                  }
              },
              
            });
        
        
           //subscribe channel
           var channel = pusher.subscribe("private-system-channel");
       
         var base_url = '<?php echo url('/'); ?>';
         
        //recieve message
        channel.bind("sent.system.message", (data) => {
          // Method to be dispatched on trigger.
          console.log(data);
          $.post(base_url+"/recieve",{
              _token: '<?php echo e(csrf_token()); ?>',
              message: data.message,
              user_name: data.user_name,
              profile_img: data.profile_img
          }).
          done(function(res){
              $(".chat-messages").last().after(res);
          });
          
        });
        
        //broadcast message
      
        
        $("#send-message").on('click',function(event){
            event.preventDefault(); 
            console.log("hhhhh");
            $.ajax({
                url: base_url+"/admin/broadcast",
                type: "POST",
                headers: {
                    'X-Socket-id' : pusher.connection.socket_id
                },
                data:{
                    _token: '<?php echo e(csrf_token()); ?>',
                    message: $('#message').val(),
                    to_id: $('#user_id').val(),
                }
                
            }).done(function(res){
                $(".chat-messages").last().before(res);
                $('#message').val('');
            });
        });
        
        $(document).ready(function() {
            
                 $.ajax({
                    url: base_url+"/fetch-message/"+$("#chat_id").val(),
                    type: "POST",
                    data: {
                            "_token": "<?php echo e(csrf_token()); ?>",
                            to_id: $('#user_id').val(),
                    },
                    success: function (response) {
                        
                         $(".chat-messages").html(response);
                    },
                    
                 });
        });
        
   </script>
   
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\messages\view.blade.php ENDPATH**/ ?>
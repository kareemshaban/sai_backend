<div class="media-chat-item hstack align-items-start gap-3">
	<a href="#" class="d-block status-indicator-container">
		<img src="<?php echo e($user->profile_img); ?>" class="w-40px h-40px rounded-pill" alt="">
		<span class="status-indicator bg-success"></span>
	</a>

	<div>
		<div class="media-chat-message" style="padding: 10px!important; background-color: gainsboro!important;"><?php echo e($message); ?></div>
		<div class="fs-sm text-muted mt-2"><?php echo e(date('j M Y h:i a',strtotime(Carbon\Carbon::now()))); ?></div>
	</div>
</div><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\messages\broadcast.blade.php ENDPATH**/ ?>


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
                 <a href="<?php echo e(route('admin.rooms')); ?>" class="breadcrumb-item"><?php echo e(trans('dashboard.rooms')); ?></a>
                  <a href="<?php echo e(route('admin.room.details',['id'=>$room->id])); ?>" class="breadcrumb-item"><?php echo e($room->room_name); ?></a>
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


<!-- Content area -->
<div class="content">

    <!-- Simple statistics -->

                    
					
					
					<div class="d-flex align-items-stretch align-items-lg-start flex-column flex-lg-row">

						<!-- Left content -->
						<div class="flex-1 order-2 order-lg-1">
                             
                           <div class="row">
        
        						<div class="col-sm-6 col-xl-4">
        
        							<!-- Bar chart in colored card -->
        							<div class="card bg-indigo text-white">
        								<div class="card-body">
        									<div class="d-flex align-items-center">
        										<h4 class="mb-0"><?php echo e($room->chatroom_members_count == null ? 0: $room->chatroom_members_count); ?></h4>
        									
        				                	</div>
        				                	
        				                	<div>
        										<?php echo e(trans('dashboard.members_count')); ?>

        										
        									</div>
        								</div>
        
        								<div class="container-fluid">
        									<div id="chart_bar_color"><svg width="209.5" height="50"><g width="209.5"><rect class="d3-random-bars" width="6.034979423868312" x="2.5864197530864197" height="40" y="10" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="11.207818930041151" height="45" y="5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="19.829218106995885" height="37.5" y="12.5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="28.450617283950617" height="47.5" y="2.5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="37.072016460905346" height="40" y="10" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="45.69341563786008" height="30" y="20" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="54.31481481481481" height="40" y="10" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="62.93621399176954" height="45" y="5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="71.55761316872427" height="27.500000000000004" y="22.499999999999996" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="80.179012345679" height="50" y="0" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="88.80041152263374" height="25" y="25" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="97.42181069958848" height="30" y="20" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="106.0432098765432" height="47.5" y="2.5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="114.66460905349793" height="45" y="5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="123.28600823045267" height="40" y="10" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="131.90740740740742" height="40" y="10" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="140.52880658436214" height="30" y="20" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="149.15020576131687" height="27.500000000000004" y="22.499999999999996" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="157.7716049382716" height="50" y="0" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="166.39300411522635" height="42.5" y="7.5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="175.01440329218107" height="42.5" y="7.5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="183.6358024691358" height="45" y="5" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="192.25720164609055" height="40" y="10" style="fill: rgba(255, 255, 255, 0.75);"></rect><rect class="d3-random-bars" width="6.034979423868312" x="200.87860082304528" height="45" y="5" style="fill: rgba(255, 255, 255, 0.75);"></rect></g></svg></div>
        								</div>
        							</div>
        							<!-- /bar chart in colored card -->
        
       </div>
        
        						<div class="col-sm-6 col-xl-4">
        
        							<!-- Line chart in colored card -->
        							<div class="card bg-primary text-white">
        								<div class="card-body">
        									<div class="d-flex align-items-center">
        										<h4 class="mb-0"><?php echo e($room->maxusers); ?></h4>
        										
        				                	</div>
        				                	
        				                	<div>
        										<?php echo e(trans('dashboard.maxusers')); ?>

        									
        									</div>
        								</div>
        
        								<div id="line_chart_color"><svg width="229.5" height="50"><g transform="translate(0,0)" width="229.5"><defs><clipPath id="clip-line-small"><rect class="clip" width="229.5" height="50"></rect></clipPath></defs><path d="M20,8.46153846153846L51.58333333333333,25.76923076923077L83.16666666666666,5L114.75,15.384615384615383L146.33333333333331,5L177.91666666666669,36.15384615384615L209.5,8.46153846153846" clip-path="url(#clip-line-small)" class="d3-line d3-line-medium" style="stroke: rgb(255, 255, 255);"></path><g><line class="d3-line-guides" x1="20" y1="50" x2="20" y2="8.46153846153846" style="stroke: rgba(255, 255, 255, 0.5); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="51.58333333333333" y1="50" x2="51.58333333333333" y2="25.76923076923077" style="stroke: rgba(255, 255, 255, 0.5); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="83.16666666666666" y1="50" x2="83.16666666666666" y2="5" style="stroke: rgba(255, 255, 255, 0.5); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="114.75" y1="50" x2="114.75" y2="15.384615384615383" style="stroke: rgba(255, 255, 255, 0.5); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="146.33333333333331" y1="50" x2="146.33333333333331" y2="5" style="stroke: rgba(255, 255, 255, 0.5); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="177.91666666666669" y1="50" x2="177.91666666666669" y2="36.15384615384615" style="stroke: rgba(255, 255, 255, 0.5); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="209.5" y1="50" x2="209.5" y2="8.46153846153846" style="stroke: rgba(255, 255, 255, 0.5); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line></g><g><circle class="d3-line-circle d3-line-circle-medium" cx="20" cy="8.46153846153846" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="51.58333333333333" cy="25.76923076923077" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="83.16666666666666" cy="5" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="114.75" cy="15.384615384615383" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="146.33333333333331" cy="5" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="177.91666666666669" cy="36.15384615384615" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="209.5" cy="8.46153846153846" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle></g></g></svg></div>
        							</div>
        							<!-- /line chart in colored card -->
        
      </div>
        
        						<div class="col-sm-6 col-xl-4">
        
        							<!-- Sparklines in colored card -->
        							<div class="card bg-success text-white">
        								<div class="card-body">
        									<div class="d-flex align-items-center">
        										<h4 class="mb-0"><?php echo e($room->chatroom_admins_count == null ? 0 : $room->chatroom_admins_count); ?></h4>
        									
        				                	</div>
        				                	
        				                	<div>
        									    <?php echo e(trans('dashboard.admins_count')); ?>

        									
        									</div>
        									
        								</div>
        
        								<div class="rounded-bottom overflow-hidden" id="sparklines_color"><svg width="229.5" height="50"><g transform="translate(0,0)" width="229.5"><defs><clipPath id="load-clip-sparklines_color"><rect class="load-clip" width="229.5" height="50"></rect></clipPath></defs><g clip-path="url(#load-clip-sparklines_color)"><path d="M-8.826923076923077,2.333333333333334L-7.35576923076923,3.4444444444444446C-5.884615384615384,4.555555555555555,-2.942307692307692,6.777777777777778,0,10.777777777777779C2.942307692307692,14.777777777777777,5.884615384615384,20.555555555555554,8.826923076923077,24.111111111111107C11.769230769230768,27.666666666666664,14.71153846153846,29,17.653846153846153,25.444444444444443C20.596153846153847,21.88888888888889,23.538461538461537,13.444444444444443,26.48076923076923,14.11111111111111C29.42307692307692,14.777777777777779,32.36538461538461,24.555555555555557,35.30769230769231,30.11111111111111C38.25,35.66666666666667,41.19230769230769,37,44.13461538461539,36.333333333333336C47.07692307692308,35.66666666666667,50.01923076923077,33,52.96153846153846,27.22222222222222C55.903846153846146,21.444444444444443,58.84615384615384,12.555555555555552,61.788461538461526,8.555555555555552C64.73076923076923,4.555555555555552,67.67307692307692,5.444444444444442,70.61538461538461,5.444444444444443C73.5576923076923,5.444444444444442,76.5,4.555555555555552,79.4423076923077,5.222222222222219C82.38461538461539,5.888888888888886,85.32692307692308,8.111111111111109,88.26923076923077,11.444444444444443C91.21153846153845,14.777777777777777,94.15384615384615,19.22222222222222,97.09615384615384,19C100.03846153846153,18.77777777777778,102.98076923076923,13.88888888888889,105.92307692307692,15.666666666666668C108.86538461538461,17.444444444444443,111.8076923076923,25.88888888888889,114.75,26.77777777777778C117.69230769230768,27.666666666666664,120.63461538461537,21,123.57692307692307,18.999999999999996C126.51923076923075,16.999999999999996,129.46153846153842,19.666666666666664,132.40384615384613,18.777777777777775C135.3461538461538,17.888888888888886,138.28846153846152,13.444444444444443,141.23076923076923,9.666666666666666C144.1730769230769,5.888888888888889,147.1153846153846,2.7777777777777786,150.05769230769232,5C153,7.222222222222222,155.94230769230768,14.777777777777777,158.8846153846154,16.11111111111111C161.82692307692307,17.444444444444443,164.76923076923075,12.555555555555554,167.71153846153845,13.666666666666664C170.65384615384613,14.777777777777777,173.59615384615384,21.888888888888886,176.53846153846155,25.22222222222222C179.48076923076923,28.555555555555554,182.4230769230769,28.111111111111107,185.3653846153846,25.444444444444443C188.3076923076923,22.777777777777775,191.25,17.888888888888886,194.19230769230768,19.666666666666664C197.13461538461536,21.444444444444443,200.07692307692307,29.88888888888889,203.01923076923077,28.555555555555554C205.96153846153845,27.222222222222225,208.90384615384613,16.11111111111111,211.84615384615384,15C214.78846153846155,13.88888888888889,217.73076923076923,22.777777777777782,220.6730769230769,23.666666666666668C223.6153846153846,24.555555555555557,226.55769230769232,17.444444444444443,229.5,12.555555555555555C232.44230769230768,7.666666666666665,235.3846153846154,5,238.32692307692307,9.444444444444443C241.26923076923077,13.888888888888888,244.21153846153845,25.444444444444443,245.68269230769226,31.22222222222222L247.15384615384613,37L247.15384615384613,50L245.68269230769226,49.999999999999986C244.21153846153845,49.99999999999999,241.26923076923077,49.99999999999999,238.32692307692307,49.999999999999986C235.3846153846154,49.99999999999999,232.44230769230768,49.99999999999999,229.5,49.999999999999986C226.55769230769232,49.99999999999999,223.6153846153846,49.99999999999999,220.6730769230769,49.999999999999986C217.73076923076923,49.99999999999999,214.78846153846155,49.99999999999999,211.84615384615384,49.999999999999986C208.90384615384613,49.99999999999999,205.96153846153845,49.99999999999999,203.01923076923075,49.999999999999986C200.07692307692307,49.99999999999999,197.13461538461536,49.99999999999999,194.19230769230768,49.999999999999986C191.25,49.99999999999999,188.3076923076923,49.99999999999999,185.3653846153846,49.999999999999986C182.4230769230769,49.99999999999999,179.48076923076923,49.99999999999999,176.53846153846152,49.999999999999986C173.59615384615384,49.99999999999999,170.65384615384613,49.99999999999999,167.71153846153845,49.999999999999986C164.76923076923075,49.99999999999999,161.82692307692307,49.99999999999999,158.8846153846154,49.999999999999986C155.94230769230768,49.99999999999999,153,49.99999999999999,150.05769230769232,49.999999999999986C147.1153846153846,49.99999999999999,144.1730769230769,49.99999999999999,141.23076923076923,49.999999999999986C138.28846153846152,49.99999999999999,135.3461538461538,49.99999999999999,132.40384615384613,49.999999999999986C129.46153846153842,49.99999999999999,126.51923076923075,49.99999999999999,123.57692307692307,49.999999999999986C120.63461538461537,49.99999999999999,117.69230769230768,49.99999999999999,114.75,49.999999999999986C111.8076923076923,49.99999999999999,108.86538461538461,49.99999999999999,105.92307692307692,49.999999999999986C102.98076923076923,49.99999999999999,100.03846153846153,49.99999999999999,97.09615384615385,49.999999999999986C94.15384615384615,49.99999999999999,91.21153846153845,49.99999999999999,88.26923076923077,49.999999999999986C85.32692307692308,49.99999999999999,82.38461538461539,49.99999999999999,79.4423076923077,49.999999999999986C76.5,49.99999999999999,73.5576923076923,49.99999999999999,70.61538461538461,49.999999999999986C67.67307692307692,49.99999999999999,64.73076923076923,49.99999999999999,61.78846153846153,49.999999999999986C58.84615384615384,49.99999999999999,55.903846153846146,49.99999999999999,52.96153846153846,49.999999999999986C50.01923076923077,49.99999999999999,47.07692307692308,49.99999999999999,44.13461538461539,49.999999999999986C41.19230769230769,49.99999999999999,38.25,49.99999999999999,35.30769230769231,49.999999999999986C32.36538461538461,49.99999999999999,29.42307692307692,49.99999999999999,26.48076923076923,49.999999999999986C23.538461538461537,49.99999999999999,20.596153846153847,49.99999999999999,17.653846153846153,49.999999999999986C14.71153846153846,49.99999999999999,11.769230769230768,49.99999999999999,8.826923076923077,49.999999999999986C5.884615384615384,49.99999999999999,2.942307692307692,49.99999999999999,0,49.999999999999986C-2.942307692307692,49.99999999999999,-5.884615384615384,49.99999999999999,-7.35576923076923,49.999999999999986L-8.826923076923077,50Z" class="d3-area" style="fill: rgba(255, 255, 255, 0.75); opacity: 1;" transform="translate(-8.826923370361328,0)"></path></g></g></svg></div>
        							</div>
        							<!-- /sparklines in colored card -->
        
       </div>
        						
        					</div>
                            <!-- Customers -->
        					<div class="card">
        					    <div class="table-responsive">
        						<table id="members-table" class="table table-sm table-striped text-nowrap">
        						    <input type="hidden" name="room_id" id="room_id" value="<?php echo e($room->id); ?>">
        							<thead>
        								<tr>
        									<th>Refrence id</th>
        									<th>Details</th>
        									<th>Phone</th>
        									<th></th>
        								</tr>
        							</thead>
        							<tbody>
        							    
        							    
        							</tbody>
                                  </table>
                                  </div>
                                  
        					</div>
        					<!-- /customers -->
                             
                             
				

							<!-- About author -->
							<div class="card">
								<div class="card-header d-sm-flex border-bottom-0 pb-0">
									<h5 class="mb-0"><?php echo e(trans('dashboard.owner_details')); ?></h5>

									
								</div>

								<div class="card-body d-flex flex-column flex-lg-row">
									<div class="me-lg-3 mb-2 mb-lg-0">
										<a href="#">
											<img src="<?php echo e($room->owner->profile_img); ?>" class="rounded-circle" width="40" height="40" alt="">
										</a>
									</div>

									<div class="flex-fill">
										<h6 class="mb-1"><?php echo e($room->owner->name); ?></h6>
										<p><?php echo e($room->general_notification_content); ?></p>

									</div>
								</div>
							</div>
							<!-- /about author -->
						</div>
						<!-- /left content -->
						<!-- Right sidebar component -->
						<div class="sidebar sidebar-component sidebar-expand-lg bg-transparent shadow-none order-1 order-lg-2 ms-lg-3 mb-3">

							<!-- Sidebar content -->
							<div class="sidebar-content">


								<!-- Categories -->
								<div class="card">
									<div class="sidebar-section-header border-bottom">
										<span class="fw-semibold"><?php echo e(trans('dashboard.room_details')); ?></span>
									</div>

									<div class="nav nav-sidebar">
									    
										<li class="nav-item">
											<a  class="nav-link">
												<i class="ph ph-hash me-2"></i>
												<?php echo e(trans('dashboard.tag')); ?>

												<span class="text-muted fs-sm fw-normal ms-auto"><?php echo e($room->chat_tag != null ?  $room->chat_tag->name : "not selected"); ?></span>
											</a>
										</li>
										
										<li class="nav-item">
											<a  class="nav-link">
												<i class="ph ph-crown me-2"></i>
												<?php echo e(trans('dashboard.room_level')); ?>

												<span class="text-muted fs-sm fw-normal ms-auto"><?php echo e($room->roomLevel->name); ?></span>
											</a>
										</li>
										
										
										<li class="nav-item">
											<a  class="nav-link">
												<i class="ph ph-flag me-2"></i>
												<?php echo e(trans('dashboard.country')); ?>

												<span class="text-muted fs-sm fw-normal ms-auto"><?php echo e($room->owner->country != null ?  $room->owner->country->name : "not selected"); ?></span>
											</a>
										</li>
										<li class="nav-item">
											<a  class="nav-link">
												<i class="ph ph-chat-circle-dots me-2"></i>
												<?php echo e(trans('dashboard.created_at')); ?>

												<span class="text-muted fs-sm fw-normal ms-auto"><?php echo e($room->created_at->format('Y-m-d')); ?></span>
											</a>
										</li>
									
									</div>
								</div>
								<!-- /categories -->
								
								
    							<div class="card">
    								<div class="card-header">
    									<h5 class="mb-0"><?php echo e(trans('dashboard.room_admins')); ?></h5>
    								</div>
    
    								<div class="list-group list-group-borderless py-2">
    									<div class="list-group-item fw-semibold">admins list</div>
                                        
                                        <?php $__currentLoopData = $room->chatroom_admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div>
        										<a href="#user-<?php echo e($admin->id); ?>" class="list-group-item list-group-item-action hstack gap-3 collapsed" data-bs-toggle="collapse">
        											<div class="status-indicator-container">
        												<img src="<?php echo e($admin->user->profile_img); ?>" class="w-40px h-40px rounded-pill" alt="">
        												<span class="status-indicator bg-success"></span>
        											</div>
        
        											<div class="flex-fill">
        												<div class="fw-semibold"><?php echo e($admin->user->name); ?></div>
        												<span class="text-muted"><?php echo e($admin->user->created_at); ?></span>
        											</div>
        
        											<div class="align-self-center ms-3">
        												<i class="ph-caret-down collapsible-indicator"></i>
        											</div>
        										</a>
        
        										<div class="collapse" id="user-<?php echo e($admin->id); ?>">
        											<div class="p-3">
        												<ul class="list list-unstyled mb-0">
        													<li><i class="ph-map-pin me-2"></i> <?php echo e($admin->user->country != null ? $admin->user->country->name : '-'); ?></li>
        									
        													<li><i class="ph-phone me-2"></i> <?php echo e($admin->user->phone); ?></li>
        												
        												</ul>
        											</div>
        										</div>
        									</div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    								
    
    								</div>
    							</div>

							</div>
							<!-- /sidebar content -->

						</div>
						<!-- /right sidebar component -->

					</div>
  



</div>
<!-- /content area -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
       <script>
       var base_url = '<?php echo url('/'); ?>';
        $(function() {
            $('#members-table').DataTable({
                processing: true,
                serverSide: true,
                bDestroy: true,
                paging : true,
                pageLength : 25,
                orderable: false,
                dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
                language: {
                    search: '<span><?php echo e(trans('dashboard.filter')); ?>:</span> _INPUT_',
                    searchPlaceholder: '<?php echo e(trans('dashboard.type_search')); ?>',
                    lengthMenu: '<span><?php echo e(trans('dashboard.show')); ?>:</span> _MENU_',
                    paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
                },
                ajax: {
                    url: base_url+'/admin/room-details/'+$('#room_id').val(),
                    type: 'GET',
                },
                deferRender : true,
                columns: [
                    { data: 'reference_id' },
                    { data: 'details'},
                    { data: 'phone' },
                ]
            });
        });
    </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views/rooms/view.blade.php ENDPATH**/ ?>
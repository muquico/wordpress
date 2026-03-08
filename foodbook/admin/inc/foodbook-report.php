<div class="container-fluid foodbook-report-page">
    <div class="foodbook-wrapper">
        <div class="fb-tab-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <h2 class="foodbook-report-title">Report</h2>
                    </div> <!-- .col-12 -->
                </div> <!-- .row -->
				<div class="row" id="foodbook-report-controller">
                    <div class="col-3">
						<?php 
                        /*
							$pos_machine_drop_down =  foodbook_pos_get_pos_machines_dropdown();
							$pos_machine_drop_down = apply_filters("foodbook_pos_should_display_drop_down",$pos_machine_drop_down);
							echo $pos_machine_drop_down;
                            */
						?>
						<?php if( foodbook_is_multi_branch() ) { ?>
							<select class="fb_input_style get_product_by_branch" name="fb_pickup_branch" id = "fb_pickup_branch">
							<?php
									echo foodbook_branch_list_html( esc_html__( 'Select Branch', 'foodbook' ), '' );                           
							?>
							</select>
						<?php 
						}
						?>
                    </div> <!-- .col-3 -->
					<div class="col-6 foodbook-report-date-range-container ">
						<div type="text" id="foodbook-report-date-range" name="foodbook-report-date-range" placeholder="Select Date Range" class="fb_input_style">
							<i class="fa fa-calendar"></i>&nbsp;
							<span></span> <i class="fa fa-caret-down"></i>
						</div>
                    </div> <!-- .col-3 -->
					<div class="col-3 foodbook-report-filter-button-container " >                     
						<a href="#" class= "fb_btn_fill" id="filter_foodbook_report">Filter</a>
						<a href="#" class= "fb_btn_fill" id="download_foodbook_report" title="Download"><i class="fas fa-download"></i></a>
                    </div> <!-- .col-3 -->
                </div> <!-- .row -->
				<div class="row tbl_foodbook_report_container">
					<table class="widefat fixed striped" id="tbl_foodbook_report"> 
						    <thead>
								<tr>
									<th>Order ID</th>
									<th>Status</th>
									<th>Total</th>
									<th>Date</th>
									<th>Time</th>
									<th>Origin</th>
								</tr>
							  </thead> 
						 <tbody> 
						 </tbody> 
					 </table>
				</div>
            </div> <!-- .container-fluid -->
        </div> <!-- .fb-tab-content -->
    </div> <!-- .foodbook-wrapper -->
</div> <!-- .container-fluid -->
<?php
namespace FoodBook;

/**
 * FoodBook admin
 *
 * @package     FoodBook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */


class Welcome_Setup {
		
	function __construct() {}

	public function wcs_submit() {
		if( isset( $_POST['wcs_submit'] ) ) {
			self::saveWCSetupData();
		}
		if( isset( $_POST['wcs_skip_submit'] ) ) {
			self::skipSaveWCSetup();
		}
	}

	public static function setup_modal() {
		self::modalHtml();
	}

	protected static function modalHtml() {
		$opt = get_option( FOODBOOK_OPTION_NAME );
	?>
		<style>
			@import url('<?php echo trailingslashit(FOODBOOK_DIR_ADMIN_ASSETS_URL); ?>font-awesome.min.css');
			.rf-body-overflow {
				overflow: hidden;
			}
			.ws-modal-wrap {
			    position: fixed;
			    width: 100%;
			    top: 0;
			    background: #fff;
			    z-index: 99999;
			    right: 0;
			    left: 0;
			    overflow-y: scroll;
			    bottom: 0;
			    height: 100vh;
			}
			#heading {
			    text-transform: uppercase;
			    color: #673AB7;
			    font-weight: normal
			}
			#wcsform {
			    text-align: center;
			    position: relative;
			    margin-top: 20px
			}
			.ws-modal-wrap .modal-col-area {
				margin: 0 auto;
			}
			.ws-modal-wrap .ws-modal-logo {
				margin-top: 20px;			
				text-align: center;
			}
			.setup-modal-inner  p.subtitle-message{
				text-align: center;
			}
			
			#wcsform fieldset {
			    background: white;
			    border: 0 none;
			    border-radius: 0.5rem;
			    box-sizing: border-box;
			    width: 100%;
			    margin: 0;
			    padding-bottom: 20px;
			    position: relative
			}
			.form-card {
			    text-align: left
			}
			.field-flex-group {
			    display: flex;
			    justify-content: space-between;
			    gap: 15px;
			}
			.field-flex-group .field-group{
				width: 50%;
			}
			.rf-setup-form .field-group {
				margin-bottom: 20px;
			}
			.rf-setup-form .field-group label{
				margin-bottom: 7px;
			    display: block;
			    font-size: 14px;
			}
			#wcsform fieldset:not(:first-of-type) {
			    display: none
			}
			#wcsform input[type="text"],
			#wcsform input[type="number"],
			#wcsform textarea {
			    padding: 8px 15px 8px 15px;
			    border: 1px solid #ccc;
			    border-radius: 3px;
			    margin-top: 2px;
			    width: 100%;
			    box-sizing: border-box;
			    color: #2C3E50;
			    font-size: 16px;
			    letter-spacing: 1px
			}
			#wcsform input:focus,
			#wcsform textarea:focus {
			    -moz-box-shadow: none !important;
			    -webkit-box-shadow: none !important;
			    box-shadow: none !important;
			    border: 1px solid #fb9426;
			    outline-width: 0
			}
			.rf-setup-form .field-group select {
				width: 100%;
				max-width: 100%;
				display: block;
			}
			.rf-setup-form .checkbox-field {
				display: flex;
    			align-items: center;
			}
			.rf-setup-form .checkbox-field label{
				margin-right: 7px;
			}
			.rf-setup-form .field-group input[type=checkbox] {
				width: 20px;
				height: 20px;
			}
			#wcsform .action-button {
			    width: 120px;
			    background: #fb9426;
			    font-weight: bold;
			    color: white;
			    border: 0 none;
			    border-radius: 3px;
			    cursor: pointer;
			    padding: 10px 5px;
			    margin: 10px 0px 10px 5px;
			    float: right;
			    transition: 0.3s;
			}
			#wcsform .skip-submit-btn {
				background-color: #311B92;
				margin: 10px 5px 10px 0px;
			}
			#wcsform .action-button:hover,
			#wcsform .action-button:focus {
			    background-color: #311B92
			}
			#wcsform .action-button-previous {
			    width: 100px;
			    background: #616161;
			    font-weight: bold;
			    color: white;
			    border: 0 none;
			    border-radius: 0px;
			    cursor: pointer;
			    padding: 10px 5px;
			    margin: 10px 5px 10px 0px;
			    float: right
			}
			#wcsform .action-button-previous:hover,
			#wcsform .action-button-previous:focus {
			    background-color: #000000
			}
			.setup-modal-inner {
			    z-index: 0;
			    border: none;
			    position: relative;
			    padding: 0.7em 2em 1em;
			    min-width: 255px;
			    max-width: 667px;
			    box-shadow: 0 1px 1px rgba(0,0,0,.04);
			    background: #fff;
			    box-sizing: border-box;
			    margin: 0 auto;
			    margin-top: 20px;

			}
			.fs-title {
			    font-size: 25px;
			    color: #fb9426;
			    margin-bottom: 15px;
			    font-weight: normal;
			    text-align: left
			}
			.purple-text {
			    color: #673AB7;
			    font-weight: normal
			}
			.steps {
			    font-size: 25px;
			    color: gray;
			    margin-bottom: 10px;
			    font-weight: normal;
			    text-align: right
			}
			.fieldlabels {
			    color: gray;
			    text-align: left
			}
			#progressbar {
			    margin-bottom: 30px;
			    overflow: hidden;
			    color: lightgrey;
				justify-content: center!important;
				
			}
			#progressbar .active {
			    color: #fb9426;
			}
			#progressbar li {
			    list-style-type: none;
			    font-size: 15px;
			    width: 16.6%;
			   
			    position: relative;
			    font-weight: 400;
				margin-left:auto;
				margin-right:auto;
				
			}
			#progressbar li:before {
				font-family: "Font Awesome 5 Free";
			    width: 50px;
			    height: 50px;
			    line-height: 45px;
			    display: block;
			    font-size: 20px;
			    color: #ffffff;
			    background: lightgray;
			    border-radius: 50%;
			    margin: 0 auto 10px auto;
			    padding: 2px;
			    font-weight: 600;
			}
			#progressbar #install-foodbook-lite:before {			
			    content: "\f1e6";
			}
			#progressbar #rflicense:before {
			    content: "\f13e"
			}
			#progressbar #location:before {
			    content: "\f279"
			}
			#progressbar #av-checker:before {
			    content: "\f815"
			}
			#progressbar #delivery:before {
			    content: "\f0d1";
			}
			#progressbar #confirm:before {
			    content: "\f00c"
			}
			
			#progressbar li:after {
			    content: '';
			    width: 100%;
			    height: 2px;
			    background: lightgray;
			    position: absolute;
			    left: 0;
			    top: 25px;
			    z-index: -1;
				display:none;
			}
			#progressbar li.active:before,
			#progressbar li.active:after {
			    background: #fb9426
			}
			.progress {
			    height: 20px
			}
			.progress-bar {
			    background-color: #673AB7
			}
			.fit-image {
			    width: 100%;
			    object-fit: cover
			}
			.ws-help {
				background: #000;
			    color: #fff;
			    width: 18px;
			    height: 18px;
			    display: inline-block;
			    border-radius: 50%;
			    text-align: center;
			    padding: 0px;
			    font-weight: 600;
			    cursor: help;
			    position: relative;
			}
			.ws-help-tooltip {
				position: absolute;
			    top: 0;
			    background: #000;
			    max-width: 150px;
			    width: 150px;
			    z-index: 999;
			    left: 19px;
			    border-radius: 3px;
			    font-size: 12px;
			    padding: 4px;
			    display: none;
			}
			.ws-help:hover .ws-help-tooltip {
				display: block;
			}
			.save-google-api-key {
				background: #fb9426;
			    font-weight: bold;
			    color: white;
			    border: 0 none;
			    border-radius: 3px;
			    cursor: pointer;
			    padding: 10px 15px;
			    margin: 10px 0px 10px 5px;
			}
			.valid-activation:before {
			    content: "";
			    position: absolute;
			    background: #000;
			    opacity: .7;
			    left: 0;
			    right: 0;
			    top: 0;
			    bottom: 0;
			    z-index: 10000;
			}
			.valid-activation {
			    position: relative;
			    padding: 20px;
			}
			.overlay-content {
			    z-index: 999999;
			    position: absolute;
			    top: 34%;
			    left: 40%;
			}
			.valid-card {
			    background: #8fcc77;
			    color: #fff;
			    padding: 5px 22px;
			    font-weight: 700;
			    margin-bottom: 22px;
			}
			.valid-card p {
				margin: 0;
			}
		

	
		.install-dependency-button,
		.activate-dependency-button{
			background: #fb9426!important;
			font-weight: bold!important;
			color: white!important;
			border: 0 none!important;
			border-radius: 3px;
			cursor: pointer;
			position: relative;
			display: block; /* Makes it appear on the next line */
			margin-left: auto!important; /* Aligns it to the right */
			margin-right:auto!important;
			float:unset!important;
			min-width: 217px;
			padding:14px 28px;
		}
		
		.install-dependency-button:hover, .install-dependency-button:focus,
		.activate-dependency-button:hover, .activate-dependency-button:focus
		{
			background-color: #311B92!important;
		}
		
		.activate-dependency-next-button{
			position: relative;
			display: block; /* Makes it appear on the next line */
			margin-left: auto!important; /* Aligns it to the right */
			float:unset!important;
		
		}
					
		.dependency-fieldset .dependency_message {

			border: 1px solid #ddd;
			background-color: #fff;    
			padding-bottom:0px;
			border-radius: unset;
			display: block;
			align-items: center;
			margin-right:0px;
			margin-top:30px;
			margin-left: 2px ;
			margin-bottom: 5px ;
			position: relative; 
			box-shadow: 0 1px 4px rgba(0, 0, 0, 0.15);
			text-align: left!important;
			border-left:4px solid #fb9426 !important;
			
			
		}
		.dependency-fieldset .dependency_message .dependency_message_content{
			margin:0px;
			padding:20px;
			
		}
		.dependency-fieldset .dependency_message .dependency_message_content p.support-message,		
		.dependency-fieldset .dependency_message .dependency_message_content p.warning-message ,
		.dependency-fieldset .dependency_message .dependency_message_content p{
			font-family: Roboto, Arial, Helvetica, sans-serif;
			margin-top:0px;
			margin-bottom:0px;
			line-height:  1.2;
		}
		.dependency-fieldset .dependency_message .dependency_message_content p.support-message ,
		.dependency-fieldset .dependency_message .dependency_message_content p.warning-message {
		
			margin-top:14px;
		}
		.dependency-fieldset .dependency_message .dependency_message_content p.support-message{
			position:relative;
		}
		.warning-message::before {
			content: "\26A0"; /* Unicode for the warning sign */
			color: #FFA500; /* Orange color for the warning sign */
			margin-right: 8px; /* Space between the warning sign and the text */
			font-size: 13px; /* Adjust the size as needed */
			vertical-align: middle; /* Aligns the sign with the text */
			line-height:  1.2;
		}
		.support-content::before{
			content: "\2B50"; /* Unicode for the warning sign */
			color: #FFA500; /* Orange color for the warning sign */
			margin-right: 0px; /* Space between the warning sign and the text */
			font-size: 13px; /* Adjust the size as needed */
			vertical-align: middle; /* Aligns the sign with the text */
			line-height:  1.2;
		}


		</style>
		
		<div class="ws-modal-wrap">
			<div class="container-fluid">
		    	<div class="row justify-content-center">
			        <div class="modal-col-area col-11 col-sm-10 col-md-10 col-lg-6 col-xl-5 text-center p-0 mt-3 mb-2">
			            <div class="setup-modal-inner">
			            	<div class="ws-modal-logo">
			            		<img src="<?php echo FOODBOOK_DIR_URL.'admin/assets/logo.png'; ?>" />
			            	</div>
			                <p class="subtitle-message"><?php esc_html_e( 'Online Food Ordering System', 'foodbook' ); ?></p>
			                <form action="#" method="post" class="rf-setup-form" id="wcsform">
			                    <!-- progressbar -->
			                    <ul id="progressbar">
									<li id="install-foodbook-lite" class="active" ><strong><?php esc_html_e( 'FoodBook Lite', 'foodbook' ); ?></strong></li>
			                    	
			                    </ul>
			                    <div class="progress">
			                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
			                    </div> <br> <!-- fieldsets -->
			                    
								<fieldset class='dependency-fieldset' style="position: relative; ">
									
								
									<input type="button"  class="btn install-dependency-button" <?php echo foodbook_is_dependecy_installed() ? ' style = "display:none;" ' :'' ?> value="<?php esc_html_e( 'Install Foodbook Lite', 'foodbook' ); ?>" /> 
									<input type="button"  class="btn activate-dependency-button" <?php echo foodbook_is_dependecy_installed() && !foodbook_is_dependecy_active() ?''  : ' style = "display:none;" ' ?> value="<?php esc_html_e( 'Activate FoodBook Lite', 'foodbook' ); ?>" > 
									<!--
										<input type="button" name="next" class="next  activate-dependency-next-button  action-button" <?php echo foodbook_is_dependecy_installed() && foodbook_is_dependecy_active()? ''  :' style = "display:none;" ' ?> value="<?php esc_html_e( 'Next', 'foodbook' ); ?>" />
									-->
									
									<div class="dependency_message" <?php echo  !foodbook_is_dependecy_active() ?''  : ' style = "display:none;" ' ?> >	
										<div class="dependency_message_content">											
											<p><?php esc_html_e( 'FoodBook version 4.6.0 and later versions require the plugin FoodBook Lite - Online Food Ordering System to be installed and activated.', 'foodbook' ); ?></p>
											<?php
        									// Check if the dependency is not installed and the plugin directory is not writable
											if (!foodbook_is_dependecy_installed() && !is_writable(WP_PLUGIN_DIR)) {
												?>
													<p class="warning-message"><?php echo sprintf(esc_html__('The plugin directory (%s) is not writable. Please make the directory writable to continue.', 'foodbook'), esc_html(WP_PLUGIN_DIR)); ?></p>
												<?php
												}
											
											// Check if the dependency is not installed and the server is not connected to the internet
											if (!foodbook_is_dependecy_installed() && !foodbook_check_internet_connectivity() ) {
												$server_name = htmlspecialchars($_SERVER['SERVER_NAME'], ENT_QUOTES, 'UTF-8'); // Sanitize server name

												?>
													<p class="warning-message"><?php echo sprintf( esc_html__('Your server (%s) is not connected to the internet. Please check your internet connection.', 'foodbook'),  $server_name	); ?></p>
												<?php
												}
												?>

											<p class="support-message">
												<span class="support-content">
													<?php 
													// Using wp_kses_post to allow the hyperlink
														echo wp_kses_post(__('Please <a href="https://support.themelooks.com/">Contact us</a> for any support you may need.', 'foodbook')); 
													?>
												</span>
											</p>
										</div>
									</div>

								
									<div class="dependency_message" <?php echo  foodbook_is_dependecy_active() ?''  : ' style = "display:none;" ' ?> >	
										<div class="dependency_message_content"  >											
											<p><?php esc_html_e( 'FoodBook Lite Activated.', 'foodbook' ); ?></p>
										</div>
									</div>

								</fieldset>	
			                  
			                </form>
			            </div>
			        </div>
		    	</div>
			</div>
		</div>

		<script>

			(function($) {

				$('body').addClass('rf-body-overflow');

				$(document).ready(function(){
					//
					$(".pac-container.pac-logo").css("z-index","999999");

					//
					var current_fs, next_fs, previous_fs; //fieldsets
					var opacity;
					var current = 1;
					var steps = $("fieldset").length;

					setProgressBar(current);

					$(".next").on( 'click', function(){

					current_fs = $(this).parent();
					next_fs = $(this).parent().next();

					//Add Class Active
					$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

					//show the next fieldset
					next_fs.show();
					//hide the current fieldset with style
					current_fs.animate({opacity: 0}, {
					step: function(now) {
					// for making fielset appear animation
					opacity = 1 - now;

					current_fs.css({
					'display': 'none',
					'position': 'relative'
					});
					next_fs.css({'opacity': opacity});
					},
					duration: 500
					});
					setProgressBar(++current);

					});

					$(".previous").on( 'click', function() {

					current_fs = $(this).parent();
					previous_fs = $(this).parent().prev();

					//Remove class active
					$("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

					//show the previous fieldset
					previous_fs.show();

					//hide the current fieldset with style
					current_fs.animate({opacity: 0}, {
					step: function(now) {
					// for making fielset appear animation
					opacity = 1 - now;

					current_fs.css({
					'display': 'none',
					'position': 'relative'
					});
					previous_fs.css({'opacity': opacity});
					},
					duration: 500
					});
					setProgressBar(--current);
					});

					function setProgressBar(curStep){
					var percent = parseFloat(100 / steps) * curStep;
					percent = percent.toFixed();
					$(".progress-bar")
					.css("width",percent+"%")
					}

					$(".submit").click(function(){
					return false;
					})

				});

				// Conditional option location type
				let $s = $('[name="location_type"]'),
					$z = $('.type-zip'),
					$a = $('.type-address');

				//
				if( $s.val() == 'address' ) {
					$z.hide();
					$a.show();
				} else {
					$z.show();
					$a.hide();
				}

				$s.on( 'change', function() {

					let $t = $(this),
						$v = $t.val();

					if( $v == 'address' ) {
						$z.hide();
						$a.show();
					} else {
						$z.show();
						$a.hide();
					}
					
				} )
				

				// 
				let $ecdt = $('[name="checkout-delivery-option"]');
				$ecdt.on( 'click', function() {

					let $icdt = $('.ws-is-enable-checkot-delivery-types');
					if( $(this).is(':checked') ) {
						$icdt.fadeIn()
					} else {
						$icdt.fadeOut()
					}

				} )
				
				//
				let $eac = $('[name="availability-checker-active"]'),
					$icdt = $('.field-groups-wrap');

				$eac.on( 'click', function() {

					if( $(this).is(':checked') ) {
						$icdt.fadeIn()
					} else {
						$icdt.fadeOut()
					}

				} )
				// onload stuff
				if( $eac.is(':checked') ) {
					$icdt.fadeIn();
				}

				// Active modal condition
				let $am = $('[name="location-popup-active"]');

				$am.on( 'click', function() {

					let $eam = $('.ws-is-enable-active-modal');
					if( $(this).is(':checked') ) {
						$eam.fadeIn()
					} else {
						$eam.fadeOut()
					}

				} )



			})(jQuery)
		</script>
			
			<?php
		}


	protected static function saveWCSetupData() {

		$opt = get_option( FOODBOOK_OPTION_NAME );

		if( isset( $_POST ) && !empty( $_POST ) ) {
			foreach( $_POST as $key => $item ) {

				if( $key != 'wcs_submit' ) {

					if( $key != 'time-zone' ) {
						$opt[$key] = $item;
					} else {
						update_option( 'timezone_string', $item );
					}
				}
				
			}
		}

		$r = update_option( FOODBOOK_OPTION_NAME, $opt );

		if( !is_wp_error( $r ) ) {
			update_option( 'rf_wcs_status', 'yes' );
		}
	
	}

	protected static function skipSaveWCSetup() {
		update_option( 'rf_wcs_status', 'yes' );	
	}

} //

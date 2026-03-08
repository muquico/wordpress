<script type="text/html" id="tmpl-fb_modal_steps" >

<ul class="fb_steps_list">
    <li class="fb_steps_item fb_product_tab active">
      <img
        src="<?php echo FOODBOOK_DIR_URL.'assets/img/icon/checked.svg'; ?>"
        class="fb_svg"
        alt="" />
      <?php esc_html_e( 'Product', 'foodbook' ); ?>
    </li>
    <li class="fb_steps_item">
      <img
        src="<?php echo FOODBOOK_DIR_URL.'assets/img/icon/right.svg'; ?>"
        class="fb_svg"
        alt="" />
    </li>
    <li class="fb_steps_item fb_viewcart_tab">
      <img
        src="<?php echo FOODBOOK_DIR_URL.'assets/img/icon/checked.svg'; ?>"
        class="fb_svg"
        alt="" />
      <?php esc_html_e( 'View Cart', 'foodbook' ); ?>
    </li>
    <# if( !foodbookobj.is_login && foodbookobj.woo_guest_user_allow == 'no' ) { #>
    <li class="fb_steps_item">
      <img
        src="<?php echo FOODBOOK_DIR_URL.'assets/img/icon/right2.svg'; ?>"
        class="fb_svg"
        alt="" />
    </li>
    <li class="fb_steps_item fb_logreg_tab">
      <img
        src="<?php echo FOODBOOK_DIR_URL.'assets/img/icon/checked.svg'; ?>"
        class="fb_svg"
        alt="" />
      <?php esc_html_e( 'Login/Register', 'foodbook' ); ?>
    </li>
 <# } #>

  </ul>

</script>

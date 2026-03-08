<section class="pb-pb-80">
  <div class="fb_container">
    <div class="fb_row">
      <div class="fb_col_12">
        <!-- Search -->
        <div class="fb_search fb_top_50">
          <!-- Search Form -->
          <form action="#" class="fb_search_form">
            <div class="fb_search_input_group">
              <label for="fb_search">
                <img
                  src="<?php echo esc_url( FOODBOOK_DIR_URL.'assets/img/icon/search.svg' ); ?>"
                  class="fb_svg"
                  alt="<?php esc_attr_e( 'Search svg', 'foodbook' ); ?>"
                />
              </label>
              <input
                id="fb_search"
                class="fb_input_style"
                type="text"
                placeholder="<?php esc_html_e( 'Search your favorite food...', 'foodbook' ); ?>"
              />
            </div>
            <div class="fb-search-result" data-col="<?php echo esc_attr( $column ); ?>" data-layout="<?php echo esc_attr( $layout ); ?>"></div>
          </form>
          <!-- End Search Form -->
        </div>
        <!-- End Search -->
      </div>
    </div>
  </div>
</section>
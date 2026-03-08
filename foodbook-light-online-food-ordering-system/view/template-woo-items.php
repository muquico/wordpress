<?php
if ( ! wp_is_block_theme() ) {
    get_header();
} else {
  
    wp_head();
    echo do_blocks('<!-- wp:template-part {"slug":"header"} /-->');
}

include FOODBOOKLITE_DIR_PATH.'view/template-part-woo-items.php';

if ( ! wp_is_block_theme() ) {
    get_footer();
} else {
   echo do_blocks('<!-- wp:template-part {"slug":"footer"} /-->');
   wp_footer();
   
}
?>
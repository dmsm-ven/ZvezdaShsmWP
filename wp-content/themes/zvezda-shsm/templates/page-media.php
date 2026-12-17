<?php

/**
 * Template Name: Медиа
 * Template Post Type: page
 */

//require_once get_template_directory() . '/inc/vk-api.php';

get_header();
get_template_part('template-parts/sections/page-banner');
?>
<!-- <section class="section media-gallery-section">
  <div class="wrap reveal media-gallery-content">
    <?php /*zvezda_vk_render_wall_gallery(); */ ?>
  </div>
</section> -->

<?php
get_template_part('template-parts/sections/video');
get_template_part('template-parts/sections/signup');
get_footer();

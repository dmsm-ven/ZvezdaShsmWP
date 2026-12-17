<?php

/**
 * Template Name: О клубе
 * Template Post Type: page
 */
get_header();
get_template_part('template-parts/sections/page-banner');
?>

<section class="section about-section about-section-soft">
  <div class="wrap">
    <?php the_content(); ?>
  </div>
</section>

<?php
get_template_part('template-parts/sections/signup');
get_footer();

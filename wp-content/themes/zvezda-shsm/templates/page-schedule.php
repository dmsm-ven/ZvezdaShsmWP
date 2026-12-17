<?php
/**
 * Template Name: Расписание
 * Template Post Type: page
 */
get_header();
get_template_part('template-parts/sections/page-banner');
get_template_part('template-parts/sections/schedule');
?>
<section class="section schedule-content-section">
  <div class="wrap">
    <?php the_content(); ?>
  </div>
</section>
<?php
get_template_part('template-parts/sections/contacts');
get_template_part('template-parts/sections/signup');
get_footer();

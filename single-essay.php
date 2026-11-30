<?php

defined('ABSPATH') || exit;

get_header();

?>

  <main id="primary" class="humanities-essay-page">

    <?php echo do_shortcode('[humanities_entry]'); ?>

  </main>

<?php get_footer(); ?>
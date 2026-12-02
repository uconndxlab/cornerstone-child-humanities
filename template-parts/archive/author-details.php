<?php

defined('ABSPATH') || exit;

$author = $args['author'] ?? null;

if(!$author instanceof WP_User) {
  return;
}

$author_name = $author->display_name;

$author_description = $author->description;

$query = humanities_get_public_entries('',1,[],[], $author);

$page = isset($_GET['author_page'])
  ? max(1, absint($_GET['author_page']))
  : 1;


$page_url = get_permalink(get_queried_object_id());

?>



<section class="author-hero">
  <span class="author-title">AUTHOR</span>
  <h2><?= $author_name ?></h2>
  <p style="font-size: 16px"><?= $author_description ?></p>
</section>

<section class="author-details">

  <p>Contributed Essays</p>
  <div class="author-entries">
    <?php foreach($query->posts as $entry): ?>

      <?php get_template_part(
        'template-parts/archive/entry-card',
        null,
        ['entry' => $entry]
      ); ?>

    <?php endforeach; ?>
  </div>



</section>




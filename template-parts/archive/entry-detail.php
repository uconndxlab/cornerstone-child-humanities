<?php

defined('ABSPATH') || exit;

$entry = $args['entry'] ?? null;

if(!$entry instanceof WP_Post) {
  return;
}

$entry_id = $entry->ID;

$title = get_the_title($entry_id);

$keyword = get_field('keyword', $entry_id);

$subtitle = get_field('subtitle', $entry_id);
$author = get_field('author', $entry_id);
$date = get_field('entry_date', $entry_id);
$essay_content = get_field('essay_content', $entry_id);
$works_cited = get_field('works_cited', $entry_id);
$permalink = get_the_permalink($entry_id);

$tags = get_the_terms(
  $entry_id,
  'essay_tags'
);

$author_name = '';
$author_description = '';
$author_link = '';


if($author instanceof WP_User) {
  $author_name = $author->display_name;
  $author_description = $author->description;
  $author_link = get_author_posts_url($author->ID);
} elseif(is_array($author)) {
  $author_name = $author['display_name'] ?? '';
  $author_description = $author['user_description'] ?? '';
} elseif(is_numeric($author)) {
  $user = get_userdata((int) $author);

  if($user) {
    $author_name = $user->display_name;
    $author_description = $user->description;
  }
}


?>


<article class="essay">
  <header class="essay-header">
     <span class="essay-back-text"> <a
      class="archive-back-link"
      href="<?= esc_url(home_url('/browse-archive/')) ?>"
    > Essays </a> > <?= esc_html($title) ?>
  </span>

    <?php if($tags && !is_wp_error($tags)): ?>

      <div class="essay-tags">
        <?php foreach($tags as $tag): ?>
          <span class="<?php if(strtolower(esc_html($tag->name)) === strtolower(esc_html($keyword))): echo('highlight'); endif; ?>"
          ><?= esc_html($tag->name) ?></span>
        <?php endforeach; ?>
      </div>

    <?php endif; ?>

    <h2><?= esc_html($title) ?></h2>

    <?php if($subtitle): ?>
      <p class="essay-subtitle">
        <?= esc_html($subtitle) ?>
      </p>
    <?php endif; ?>

    <div class="essay-author-date">
      <?php if($author_name): ?>
          <p class="essay-author"
          >By <a class="essay-author-link" href="<?= esc_html($author_link); ?>" style="display:inline-block;height: 100%"><?= esc_html($author_name) ?></a></p>
      <?php endif; ?>
 <!--   <?php /*if($date): */?>
      <span class="essay-date"
      ><?php /*= esc_html($date) */?></span>
    --><?php /*endif; */?>

    </div>



  </header>

  <div class="essay-layout">

    <div class="essay-main">
      <?php if($essay_content): ?>
        <div class="essay-content">
          <?= wp_kses_post($essay_content) ?>
        </div>
      <?php endif; ?>

      <div class="essay-links">
        <?php if($works_cited): ?>
          <a class="essay-works-cited-link" tabindex="0">Works Cited</a>

        <?php endif; ?>
        <?php if($permalink): ?>
          <a class="essay-permalink" href="<?= esc_url($permalink) ?>">Permalink</a>
        <?php endif; ?>
      </div>

        <?php if($works_cited): ?>
        <div class="essay-works-cited-content">
            <?= wp_kses_post($works_cited) ?>
        </div>
        <?php endif; ?>

    </div>

    <div class="essay-footer">
      <?php if($author && $author_name && $author_description): ?>
        <h4>About the Author</h4>
        <a class="essay-author-link"><?= esc_html($author_name) ?></a>
        <p class="essay-author-description"><?= esc_html($author_description); ?></p>

      <?php endif; ?>
    </div>

  </div>

</article>

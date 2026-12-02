<?php

defined('ABSPATH') || exit;

/** @var array $args */
$args = $args ?? [];

$entry = $args['entry'] ?? null;

if (!$entry instanceof WP_Post) {
    return;
}

$entry_id = $entry->ID;

$title = get_the_title($entry_id);
$link = get_permalink($entry_id);
$subtitle = get_field('subtitle', $entry_id);

$keyword = get_field('keyword', $entry_id);
$tags = get_the_terms(
        $entry_id,
        'essay_tags'
);
$author = get_field('author', $entry_id);
$essay_content = get_field('essay_content', $entry_id);
$works_cited = get_field('works_cited', $entry_id);
$date = get_field('entry_date', $entry_id);
$essay_content = get_field('essay_content', $entry_id);

?>

<article class="entry-card">


    <div class="entry-card-content">

        <?php if($keyword): ?>
            <div class="entry-card-keyword">
                <span><?= esc_html($keyword) ?></span>

            </div>
        <?php endif; ?>

        <h2 class="entry-card-title">
            <?= esc_html($title); ?>
        </h2>

        <?php if($author && $date): ?>

            <div class="entry-card-author-date">
        <span class="entry-card-author">
          <?= $author->display_name ?>
        </span>

                <span class="entry-card-date">
          <?= esc_html($date) ?>
        </span>
            </div>

        <?php endif; ?>

        <div class="entry-card-subtitle">
            <?php
            if($subtitle) {
                echo(esc_html($subtitle));
            } else {
                $firstP = strpos($essay_content, '<p>');
                $firstPEnd = strpos($essay_content, '</p>');

                $start = $firstP + 3;
                $end = $firstPEnd;
                $truncate = false;

                $string = substr($essay_content, $start, $end - $start);

                $end = min($end, 150);

                $truncate_pos = strpos($string, ' ', $end - 15);

                $final = substr($string, 0, $truncate_pos);

                echo(esc_html($final . '...'));
            }



            ?>
        </div>

        <a
                class="entry-card-link"
                href="<?= esc_url($link); ?>"
                aria-label="<?= esc_attr('Read More: ' . $title); ?>"
        >
            Read More &gt;
        </a>

    </div>

</article>
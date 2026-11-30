<?php

defined('ABSPATH') || exit;

$search = isset($_GET['essay_search']) &&
is_string($_GET['essay_search'])
        ? sanitize_text_field(wp_unslash($_GET['essay_search']))
        : '';

$page = isset($_GET['essay_page'])
        ? max(1, absint($_GET['essay_page']))
        : 1;

$page_url = get_permalink(get_queried_object_id());

$query = humanities_get_public_entries($search, $page);

?>

<section class="archive-hero">
    <span class="archive-essays-indicator">ESSAYS</span>
    <h2>Glossary?</h2>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla sodales, lectus vitae varius tempor, turpis ipsum blandit lectus, a aliquet purus elit at orci. In gravida vehicula mauris quis ultricies. Ut ac diam id arcu aliquet commodo. Sed et scelerisque ante, sit amet pellentesque odio. Suspendisse tincidunt, dolor id egestas imperdiet, libero nibh condimentum nisi, vitae tincidunt nulla nibh vitae enim. In id lacus non lacus fringilla pulvinar at sed orci. In euismod elit vitae arcu suscipit, vitae pharetra urna pellentesque. Aenean volutpat mauris vel volutpat pretium. Vivamus feugiat eleifend felis ac sollicitudin. Etiam condimentum a lacus ac posuere. Duis justo justo, malesuada et ultrices ac, ultricies sit amet lorem. In lacinia neque ut dui varius varius. Fusce nunc odio, vehicula in nunc sit amet, porta placerat ante. Integer elementum auctor ligula vitae imperdiet.</p>
</section>

<section class="archive-list">

    <form
            class="archive-search"
            method="GET"
            action="<?= esc_url($page_url) ?>"
            role="search"
    >

        <label for="essay-search">
            Search Essays
        </label>

        <div class="archive-search-input-wrap">

            <input
                    type="search"
                    id="essay-search"
                    name="essay_search"
                    placeholder="Search by keyword, title, author..."
                    value="<?= esc_attr($search) ?>"
            >

            <button type="submit">
                Search
            </button>

        </div>

        <?php if($search !== ''): ?>

            <a
                    class="archive-search-clear"
                    href="<?= esc_url($page_url) ?>"
            >
                Clear search
            </a>

        <?php endif; ?>

    </form>

    <div id="archive-results" aria-live="polite">

        <p class="archive-result-count">

            <?php if($search !== ''): ?>

                <?= esc_html($query->found_posts) ?>
                results for "<?= esc_html($search) ?>"

            <?php else: ?>

                Showing <?= esc_html($query->post_count) ?>
                of <?= esc_html($query->found_posts) ?> essays

            <?php endif; ?>

        </p>

        <?php if(!$query->have_posts()): ?>

            <div class="archive-no-results">

                <h2>No essays found</h2>

                <p>
                    Try a different keyword, title, or author.
                </p>

                <a href="<?= esc_url($page_url) ?>">
                    Browse all essays &rsaquo;
                </a>

            </div>

        <?php else: ?>

            <div class="archive-grid">

                <?php foreach($query->posts as $entry): ?>

                    <?php get_template_part(
                            'template-parts/archive/entry-card',
                            null,
                            ['entry' => $entry]
                    ); ?>

                <?php endforeach; ?>

            </div>

            <?php if($query->max_num_pages > 1): ?>

                <nav
                        class="archive-pagination"
                        aria-label="Essay results pages"
                >

                    <?= wp_kses_post(paginate_links([
                            'base' => str_replace(
                                    '999999999',
                                    '%#%',
                                    add_query_arg(
                                            'essay_page',
                                            999999999,
                                            $page_url
                                    )
                            ),
                            'format'    => '',
                            'current'   => $page,
                            'total'     => $query->max_num_pages,
                            'prev_text' => '&lsaquo; Previous',
                            'next_text' => 'Next &rsaquo;',
                            'add_args'  => $search !== ''
                                    ? ['essay_search' => rawurlencode($search)]
                                    : [],
                    ])) ?>

                </nav>

            <?php endif; ?>

        <?php endif; ?>

    </div>

</section>
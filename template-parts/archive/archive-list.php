<?php

defined('ABSPATH') || exit;

$selected_keywords = [];

$raw_keywords = $_GET['essay_keyword'] ?? [];

if(is_array($raw_keywords)) {
    foreach($raw_keywords as $keyword) {
        if(!is_string($keyword)) continue;

        $keyword = sanitize_text_field(
            wp_unslash($keyword)
        );

        if($keyword !== '') {
            $selected_keywords[] = $keyword;
        }
    }

    $selected_keywords = array_values(
        array_unique($selected_keywords)
    );
}

$keywords = humanities_get_keywords();

$search = isset($_GET['essay_search']) &&
is_string($_GET['essay_search'])
        ? sanitize_text_field(wp_unslash($_GET['essay_search']))
        : '';

$page = isset($_GET['essay_page'])
        ? max(1, absint($_GET['essay_page']))
        : 1;


$tags = get_terms([
        'taxonomy'   => 'essay_tags',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
]);

$selected_tags = [];

$raw_tags = $_GET['essay_tag_filter'] ?? [];

if(is_array($raw_tags)) {
    foreach($raw_tags as $tag) {
        if(!is_string($tag)) continue;

        $tag = sanitize_text_field($tag);

        if($tag !== '') {
            $selected_tags[] = $tag;
        }
    }
    $selected_tags = array_values(array_unique($selected_tags));
}

$query = humanities_get_public_entries($search, $page, $selected_keywords, $selected_tags);

$page_url = get_permalink(get_queried_object_id());


?>

<section class="archive-hero">
    <span class="archive-essays-indicator">ESSAYS</span>
    <h2>Glossary?</h2>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla sodales, lectus vitae varius tempor, turpis ipsum blandit lectus, a aliquet purus elit at orci. In gravida vehicula mauris quis ultricies. Ut ac diam id arcu aliquet commodo. Sed et scelerisque ante, sit amet pellentesque odio. Suspendisse tincidunt, dolor id egestas imperdiet, libero nibh condimentum nisi, vitae tincidunt nulla nibh vitae enim. In id lacus non lacus fringilla pulvinar at sed orci. In euismod elit vitae arcu suscipit, vitae pharetra urna pellentesque. Aenean volutpat mauris vel volutpat pretium. Vivamus feugiat eleifend felis ac sollicitudin. Etiam condimentum a lacus ac posuere. Duis justo justo, malesuada et ultrices ac, ultricies sit amet lorem. In lacinia neque ut dui varius varius. Fusce nunc odio, vehicula in nunc sit amet, porta placerat ante. Integer elementum auctor ligula vitae imperdiet.</p>
</section>

<section class="archive-list">

    <div class="archive-search-filter">
        <form
                class="archive-search"
                method="GET"
                action="<?= esc_url($page_url) ?>"
                role="search"
        >

            <label for="essay-search">
                Search
            </label>

            <div class="archive-search-input-wrap">

                <input
                        type="search"
                        id="essay-search"
                        name="essay_search"
                        placeholder="Search..."
                        value="<?= esc_attr($search) ?>"
                >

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

        <div class="archive-filter-wrap keyword">
            <?php get_template_part(
                    'template-parts/archive/filter-keyword',
                    null,
                    [
                        'keywords' => $keywords,
                        'selected_keywords' => $selected_keywords
                    ]
            )
            ?>
        </div>

        <div class="archive-filter-wrap tags">
            <?php get_template_part(
                    'template-parts/archive/filter-tags',
                    null,
                    [
                            'tags' => $tags,
                            'selected_tags' => $selected_tags
                    ]
            )
            ?>
        </div>
    </div>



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
                                'add_args' => array_filter([
                                    'essay_search' => rawurlencode($search),
                                    'essay_keyword' => array_map(
                                            'rawurlencode',
                                            $selected_keywords
                                    ),
                                    'essay_tag_filter' => array_map(
                                            'rawurlencode',
                                            $selected_tags
                                    ),
                                ], static function($value) {
                                    return $value !== '' && $value !== [];
                                })
                            ]


                    )) ?>

                </nav>

            <?php endif; ?>

        <?php endif; ?>

    </div>

</section>
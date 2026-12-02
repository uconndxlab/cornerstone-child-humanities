<?php

defined('ABSPATH') || exit;

function humanities_get_public_entries(
  $search = '',
  $page = 1,
  $keywords = [],
  $tags = [],
  $author = null
) {

  $args = [
    'post_type'       => 'essay',
    'post_status'     => 'publish',
    'posts_per_page'  => 12,
    'paged'           => max(1, $page),
    'orderby'         => 'date',
    'order'           => 'DESC',
    'has_password'    => false,
    's'               => $search,
    'humanities_essay_search' => true,
  ];

  if (!empty($keywords)) {
    $args['meta_query'] = [
      [
        'key'     => 'keyword',
        'value'   => $keywords,
        'compare' => 'IN',
      ],
    ];
  }

  if(!empty($tags)) {
    $args['tax_query'] = [
      [
        'taxonomy'  => 'essay_tags',
        'field'     => 'name',
        'terms'   => $tags,
        'operator' => 'IN'
      ]

    ];

  }

  if($author instanceof WP_User) {
    $userID = $author->ID;
    if($userID) {
      $args['meta_query'] = [
        [
          'key'     => 'author',
          'value'   => $userID,
          'compare' => '='
        ],
      ];
    }
  }

  return new WP_Query($args);
}



function humanities_get_management_entries($page = 1) {
  $args = [
    'post_type'       => 'essay',
    'post_status'     => ['publish', 'draft'],
    'posts_per_page'  => 10,
    'paged'           => $page,
    'orderby'         => 'modified',
    'order'           => 'DESC'
  ];

  return new WP_Query($args);
}

function humanities_get_archive_counts() {
  $counts = wp_count_posts('essay');

  $published = (int) ($counts->publish ?? 0);
  $drafts = (int) ($counts->draft ?? 0);

  return [
    'total'     => $published + $drafts,
    'published' => $published,
    'drafts'    => $drafts,
  ];
}

function humanities_search_essays($search_sql, $query) {

  if (!$query->get('humanities_essay_search')) {
    return $search_sql;
  }

  $search = trim((string) $query->get('s'));

  if ($search === '') {
    return $search_sql;
  }

  global $wpdb;

  $words = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY);
  $conditions = [];

  foreach ($words as $word) {

    $like = '%' . $wpdb->esc_like($word) . '%';

    $conditions[] = $wpdb->prepare(
      "(
                {$wpdb->posts}.post_title LIKE %s

                OR EXISTS (
                    SELECT 1
                    FROM {$wpdb->postmeta} pm
                    WHERE pm.post_id = {$wpdb->posts}.ID
                    AND pm.meta_key IN (
                        'subtitle',
                        'keyword',
                        'essay_content'
                    )
                    AND pm.meta_value LIKE %s
                )

                OR EXISTS (
                    SELECT 1
                    FROM {$wpdb->term_relationships} tr
                    INNER JOIN {$wpdb->term_taxonomy} tt
                        ON tt.term_taxonomy_id = tr.term_taxonomy_id
                    INNER JOIN {$wpdb->terms} t
                        ON t.term_id = tt.term_id
                    WHERE tr.object_id = {$wpdb->posts}.ID
                    AND tt.taxonomy = 'essay_tags'
                    AND t.name LIKE %s
                )

                OR EXISTS (
                    SELECT 1
                    FROM {$wpdb->postmeta} am
                    INNER JOIN {$wpdb->users} u
                        ON u.ID = CAST(am.meta_value AS UNSIGNED)
                    WHERE am.post_id = {$wpdb->posts}.ID
                    AND am.meta_key = 'author'
                    AND u.display_name LIKE %s
                )
            )",
      $like,
      $like,
      $like,
      $like
    );
  }

  if (empty($conditions)) {
    return $search_sql;
  }

  return ' AND (' . implode(' AND ', $conditions) . ')';
}

add_filter(
  'posts_search',
  'humanities_search_essays',
  10,
  2
);

function humanities_get_keywords() {
  global $wpdb;

  return $wpdb->get_col(
    $wpdb->prepare(
      "SELECT DISTINCT pm.meta_value
            FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p
                ON p.ID = pm.post_id
            WHERE pm.meta_key = %s
                AND p.post_type = %s
                AND p.post_status = 'publish'
                AND p.post_password = ''
                AND TRIM(pm.meta_value) != ''
            ORDER BY pm.meta_value ASC",
      'keyword',
      'essay'
    )
  );
}


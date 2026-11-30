<?php

defined('ABSPATH') || exit;

/** @var array $args */
$args = $args ?? [];

$query = $args['query'] ?? null;
$page = $args['page'] ?? 1;

$management_url = $args['management_url'] ?? home_url('/manage-archive/');

if(!$query instanceof WP_Query) {
  return;
}

$entries = $query->posts;

?>

<div class="dashboard-table-wrapper">

  <?php if(empty($entries)): ?>

    <p>No archive entries found.</p>

  <?php else: ?>

    <table class="dashboard-table">

      <thead>
        <tr>
          <th scope="col">Title</th>
          <th scope="col">Creator</th>
          <th scope="col">Status</th>
          <th scope="col">Last Modified</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>

      <tbody>

        <?php foreach($entries as $entry): ?>

          <?php
            $entry_id = $entry->ID;

            $title = get_the_title($entry_id);
            $status = get_post_status($entry_id);

            $creator = get_field('creator', $entry_id);
            $creator_name = 'Unknown';

            if(is_array($creator)) {
              $creator_name = $creator['display_name'] ?? 'Unknown';

            } elseif($creator instanceof WP_User) {
              $creator_name = $creator->display_name;

            } elseif(is_numeric($creator)) {
              $user = get_userdata((int) $creator);

              if($user) {
                $creator_name = $user->display_name;
              }
            }

            $modified = get_post_modified_time(
              'M j, Y',
              false,
              $entry
            );

            $edit_url = add_query_arg([
              'action' => 'edit',
              'id' => $entry_id,
            ], $management_url);
          ?>

          <tr>

            <td>
              <?= esc_html($title) ?>
            </td>

            <td>
              <?= esc_html($creator_name) ?>
            </td>

            <td>
              <span class="entry-status <?= esc_attr($status); ?>">
                <?= esc_html($status === 'publish' ? 'Published' : ucfirst($status)); ?>
              </span>
            </td>

            <td>
              <?= esc_html($modified) ?>
            </td>

            <td>
              <div class="entry-actions">

                <?php if($status === 'publish'): ?>
                  <a
                    href="<?= esc_url(get_permalink($entry_id)); ?>"
                    aria-label="<?= esc_attr('View ' . $title) ?>"
                  >
                    View
                  </a>

                <?php endif; ?>

                <?php if(humanities_can_edit_entry($entry_id)): ?>

                  <a
                    href="<?= esc_url($edit_url); ?>"
                    aria-label="<?= esc_attr('Edit ' . $title); ?>"
                  >
                    Edit
                  </a>

                <?php endif; ?>

              </div>

            </td>

          </tr>

        <?php endforeach; ?>

      </tbody>

    </table>
  <?php endif; ?>
</div>

<?php

$total_pages = (int) $query->max_num_pages;
$total_entries = (int) $query->found_posts;

$per_page = (int) $query->get('posts_per_page');

$first_entry = $query->post_count > 0
  ? (($page - 1) * $per_page) + 1
  : 0;

$last_entry = $query->post_count > 0
  ? $first_entry + $query->post_count - 1
  : 0;

?>

<div class="dashboard-pagination">

  <p>
    Showing
    <?= esc_html($first_entry); ?>
    &ndash;
    <?= esc_html($last_entry); ?>
    of
    <?= esc_html($total_entries); ?>
    entries
  </p>

  <?php if($total_pages > 1 || $page > 1): ?>

    <nav
      class="pagination-links"
      aria-label="Archive pagination"
    >
      <?php if($page > 1): ?>
        <a href="<?=
          esc_url(add_query_arg(
            'archive_page',
            min($page - 1, max(1, $total_pages)),
            $management_url
          ));
        ?>">
          &larr; Preview
        </a>

      <?php endif; ?>

      <?php if($page <= $total_pages): ?>

        <span aria-current="page">
          Page <?= esc_html($page); ?>
          of <?= esc_html($total_pages); ?>
        </span>

      <?php endif; ?>

      <?php if($page < $total_pages): ?>

        <a href="<?=
          esc_url(add_query_arg(
            'archive_page',
            $page + 1,
            $management_url
          ));
        ?>">
          Next &rarr;
        </a>

      <?php endif; ?>

    </nav>

  <?php endif; ?>

</div>

<?php

defined('ABSPATH') || exit;

if(!current_user_can('manage_options')) {
  return;
}

$page = max(1, absint($_GET['archive_page'] ?? 1));

$query = humanities_get_management_entries($page);
$counts = humanities_get_archive_counts();

$management_url = home_url('/manage-archive/');

$create_url = add_query_arg(
  'action',
  'create',
  $management_url
);

?>

<div class="archive-dashboard">

  <header class="dashboard-header">

    <div>
      <p>View, create and manage archived essays.</p>
    </div>

    <a
      class="dashboard-button"
      href="<?= esc_url($create_url) ?>"
    >
      + Create Entry
    </a>

  </header>

  <?php
    get_template_part(
      'template-parts/management/dashboard-stats',
      null,
      ['counts' => $counts]
    );
  ?>

  <section class="dashboard-entries">
    <h3>Archive Entries</h3>

    <?php
    get_template_part(
      'template-parts/management/entries-table',
      null,
      [
        'query' => $query,
        'page' => $page,
        'management_url' => $management_url
      ]
    );
    ?>

  </section>



</div>

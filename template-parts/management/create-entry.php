<?php

defined('ABSPATH') || exit;

if(!current_user_can('manage_options')) {
  return;
}

?>

<section class="archive-create-entry">

  <a href="<?= esc_url(home_url('/manage-archive/')); ?>">
    &larr; Back to Management
  </a>

  <h2>Create Archive Entry</h2>

  <?php
    acf_form([
      'id' => 'humanities-create-entry',
      'post_id' => 'new_post',

      'new_post' => [
        'post_type' => 'archive_entry',
        'post_status' => 'draft',
      ],

      'field_groups' => [
        'group_6b08dfa737dcc'
      ],

      'post_title' => true,
      'post_content' => false,
      'submit_value' => 'Create Entry',
      'uploader' => 'wp',

      'form_attributes' => [
        'action' => home_url('/manage-archive?action=create'),
        'method' => 'post',
      ],

      'return' => home_url('/manage-archive/?created=true'),

    ]);
  ?>

</section>

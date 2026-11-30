<?php

defined('ABSPATH') || exit;

$entry_id = humanities_get_edit_entry_id();

if(!humanities_can_edit_entry($entry_id)) {
  return;
}

$entry = get_post($entry_id);

?>

<section class="archive-edit-entry">

  <a href="<?= esc_url(home_url('/manage-archive/')); ?>">
    &larr; Back to Management
  </a>

  <h2>Edit Archive Entry</h2>

  <p>
    Editing: <?= esc_html($entry->post_title); ?>
  </p>

  <?php
    acf_form([
      'id' => 'humanities-edit-entry',
      'post_id' => $entry_id,
      'post_title' => true,
      'post_content' => false,
      'submit_value' => 'Save Changes',
      'updated_message' => 'Entry successfully updated.',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'uploaded' => 'wp',
    ]);

  ?>


</section>

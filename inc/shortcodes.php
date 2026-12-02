<?php

defined('ABSPATH') || exit;

function humanities_archive_shortcode() {
  ob_start();

  get_template_part(
    'template-parts/archive/archive-list'
  );

  return ob_get_clean();
}

add_shortcode(
  'humanities_archive',
  'humanities_archive_shortcode'
);

function humanities_entry_shortcode() {
  if(!is_singular('essay')) {
    return '';
  }

  $entry_id = get_queried_object_id();
  $entry = get_post($entry_id);

  if(!$entry) {
    return '<p>Entry not found.</p>';
  }

  if(
    $entry->post_status !== 'publish' &&
    !current_user_can('read_post',$entry_id)
  ) {
    return '';
  }

  if(post_password_required($entry)) {
    return get_the_password_form($entry);
  }
  ob_start();

  get_template_part(
    'template-parts/archive/entry-detail',
    null,
    ['entry' => $entry]
  );

  return ob_get_clean();
}

add_shortcode(
  'humanities_entry',
  'humanities_entry_shortcode'
);


function humanities_manage_archive_shortcode() {
  if(!current_user_can('manage_options')) {
    return '';
  }

  $action = $_GET['action'] ?? '';

  ob_start();

  switch($action) {
    case 'edit':
      get_template_part(
        'template-parts/management/edit-entry'
      );
      break;

    case 'create':
      get_template_part(
        'template-parts/management/create-entry'
      );
      break;

    default:

      get_template_part(
        'template-parts/management/dashboard'
      );
      break;

  }

  return ob_get_clean();
}

add_shortcode(
  'manage_archive',
  'humanities_manage_archive_shortcode'
);

function humanities_author_content_shortcode() {

  $author_id = get_queried_object_id();
  $author = get_user_by('ID', $author_id);

  ob_start();

  get_template_part('template-parts/archive/author-details',
    null,
    ['author' => $author]
  );



  return ob_get_clean();
}

add_shortcode(
  'humanities_author_content',
  'humanities_author_content_shortcode'
);
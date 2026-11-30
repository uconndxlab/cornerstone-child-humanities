<?php

defined('ABSPATH') || exit;

function humanities_get_edit_entry_id() {
  $id = $_GET['id'] ?? '';

  return is_string($id) && ctype_digit($id)
    ? (int) $id
    : 0;
}

function humanities_can_edit_entry($entry_id) {
  if(!$entry_id) {
    return false;
  }

  $entry = get_post($entry_id);

  if(!$entry) {
    return false;
  }

  if($entry->post_type !== 'archive_entry') {
    return false;
  }

  if($entry->post_status === 'trash') {
    return false;
  }

  return current_user_can('manage_options')
    && current_user_can('edit_post', $entry_id);
}

function humanities_prepare_archive_forms() {

  error_log('1. Function reached');

  if(!is_page('manage-archive')) {
    return;
  }
  
  nocache_headers();

  if(!is_user_logged_in()) {
    auth_redirect();
  }

  if(!current_user_can('manage_options')) {
    wp_die('You do not have permission.');
  }

  $action = $_GET['action'] ?? '';
  
  if($action === 'create') {
    if(!function_exists('acf_form_head')) {
      wp_die('ACF is not available.');
    }

    add_filter('acf/pre_submit_form', function($form) {

      if(
        !current_user_can('manage_options')
        || ($form['id'] ?? '') !== 'humanities-create-entry'
        || ($form['post_id'] ?? '') !== 'new_post'
      ) {
        wp_die('Invalid form submission.', '', [ 'response' => 403 ]);
      }

      $form['new_post'] = [
        'post_type' => 'archive_entry',
        'post_status' => 'draft',
        'post_author' => get_current_user_id(),
      ];

      return $form;

    }, 1);

    acf_form_head();

    return;

  }
  
  if($action !== 'edit') {
    return;
  }

  $entry_id = humanities_get_edit_entry_id();


  if(!humanities_can_edit_entry($entry_id)) {
    wp_die('You cannot edit this entry.');
  }

  if(!function_exists('acf_form_head')) {
    wp_die('ACF is not available.');
  }

  add_filter('acf/pre_submit_form', function ($form) use ($entry_id) {
    
    if(
      ($form['id'] ?? '') !== 'humanities-edit-entry'
      || (string) ($form['post_id'] ?? '') !== (string) $entry_id
      || !humanities_can_edit_entry($entry_id)
    ) {
      wp_die('Invalid form submission.', '', [
        'response' => 403
      ]);
    }

    return $form;

  }, 1);
  
  acf_form_head();
}
add_action(
  'template_redirect',
  'humanities_prepare_archive_forms'
);
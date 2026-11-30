<?php
defined('ABSPATH') || exit;

function humanities_register_roles() {
    add_role(
        'archive_manager',
        'Archive Manager',
        [
            'read' => true,
            'upload_files' => true,
        ]
    );
}

add_action('init', 'humanities_register_roles');
<?php

if (!defined('ABSPATH')) exit;

require_once get_template_directory() . '/includes/register/register-post-types.php';
require_once get_template_directory() . '/includes/register/register-taxonomies.php';
require_once get_template_directory() . '/includes/register/register-options-pages.php';

$fields_dir = __DIR__ . '/fields';

foreach (glob($fields_dir . '/*.php') as $field_file) {
    require_once $field_file;
}

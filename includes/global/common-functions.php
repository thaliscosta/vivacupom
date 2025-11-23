<?php

if (!defined('ABSPATH')) exit;

/**
 * Retrieves the full URL of an image in the theme's assets directory.
 * 
 * @param string $image The filename of the image.
 * @return string The URL of the image.
 */
function path_image($image)
{
    return get_template_directory_uri() . '/assets/images/' . $image;
}

/**
 * Retrieves the URL of a placeholder image, logs error if not found.
 * 
 * @return string|void URL of the placeholder image
 */
function get_placeholder_image()
{
    $image = get_template_directory_uri() . '/assets/images/placeholder.jpg';
    return $image;
}

/**
 * Includes an SVG file from the theme's assets directory, logs error if not found.
 * 
 * @param string $svg The base filename of the SVG.
 */
function get_svg($svg)
{
    $file_path = get_template_directory() . '/assets/images/' . $svg . '.svg';

    if (file_exists($file_path)) {
        include($file_path);
    } else {
        error_log("Arquivo SVG não encontrado: $file_path");
    }
}

/**
 * Includes a PHP file from the theme's components directory, logs error if not found.
 * 
 * @param string $component The filename of the component.
 */
function get_component($component, $args = [])
{
    $component_path = get_template_directory() . '/components/' . $component . '.php';

    if (file_exists($component_path)) {
        include $component_path;
    } else {
        error_log("Tentativa de carregar um componente inexistente: {$component_path}");
    }
}

/**
 * Formats a numeric value as a price in Brazilian Real format.
 * 
 * @param float $value The numeric value to format.
 * @return string The formatted price string.
 */
function format_real($value)
{
    if ($value < 1000) {
        return number_format($value, 2, ',', '.');
    } else {
        return preg_replace('/(\d)(?=(\d{3})+(?!\d))/', '$1.', number_format($value, 2, ',', ''));
    }
}

/**
 * Cleans and returns a string in lowercase without spaces and periods.
 * 
 * @param string $string The string to clean.
 * @return string The cleaned string.
 */
function clean_return($string)
{
    $string = strtolower(str_replace(" ", "", $string));
    $string = str_replace(".", "", $string);
    return $string;
}

/**
 * Retrieves and filters subcategories that are not top-level categories.
 * 
 * @return array The filtered array of subcategories.
 */
function get_sub_categories()
{
    $cats = get_categories(['hide_empty' => false]);
    return array_filter($cats, function ($cat) {
        return $cat->parent != '0';
    });
}

/**
 * Limits a string to a specified length, appending ellipsis or padding if necessary.
 * 
 * @param string $string The string to limit.
 * @param int $length The maximum length of the string.
 * @return string The processed string.
 */
function limit_string($string, $length)
{
    $stringLength = strlen($string);

    if ($stringLength > $length) {
        $string = substr($string, 0, $length) . '...';
    } else if ($stringLength < $length) {
        $string = str_pad($string, $length);
    }

    return $string;
}

/**
 * Calculates the approximate reading time for a post based on its content length.
 * 
 * @param int $postId The ID of the post.
 * @return int The estimated number of minutes required to read the post.
 */
function get_reading_minutes($postId)
{
    $content = get_post_field('post_content', $postId);
    $char_count = mb_strlen(strip_tags($content), "UTF-8");
    $min = ceil($char_count / 1200);
    return $min;
}

function get_most_read_posts($post_type, $numberposts)
{
    $arguments = [
        'post_type' => $post_type,
        'numberposts' => $numberposts,
        'meta_key' => 'readings',
        'orderby' => 'meta_value_num',
        'fields' => 'ids',
        'date_query' => [
            [
                'column' => 'post_date',
            ],
        ],
    ];

    $most_read_posts = get_posts($arguments);
    return $most_read_posts;
}

function is_desktop()
{
    return !preg_match('/(android|iphone|ipad|mobile)/i', $_SERVER['HTTP_USER_AGENT']);
}

function str_int($value)
{
    return preg_replace('/[^0-9]/', '', $value);
}

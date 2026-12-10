<?php

use MOJ\Intranet;

defined('ABSPATH') || exit;

require_once ABSPATH . 'wp-admin/includes/screen.php';

/**
 * Pick up ACF fields from parent theme
 */
add_filter('acf/settings/load_json', 'my_acf_json_load_point');

function my_acf_json_load_point($paths)
{
    // append path
    $paths[] = get_template_directory() . '/acf-json';

    // return
    return $paths;
}

/***
 *
 * Create homepage section in lefthand menu - ACF options
 * https://www.advancedcustomfields.com/resources/acf_add_options_page/
 */
add_action('init', 'homesettings_option_pages');

function homesettings_option_pages()
{
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(
            array(
                'page_title' => 'Homepage',
                'capability' => 'homepage_all_access',
                'icon_url' => 'dashicons-admin-home',
                'menu_title' => 'Homepage',
                'menu_slug' => 'homepage-settings',
                'position' => '2',
                'redirect' => false,
            )
        );
    }
}

add_filter('acf/load_field', 'home_option_fields');

function home_option_fields($field)
{
    $screen = get_current_screen();

    $agency_wide_fields = ['enable_agency_wide_banner', 'agency_wide_banner_title', 'agency_wide_banner_message', 'agency_wide_banner_type', 'agency_wide_banner_link'];

    if (isset($screen) && ($screen->id == 'toplevel_page_homepage-settings')) {
        $context = Agency_Context::get_agency_context();

        if (!in_array($field['name'], $agency_wide_fields)) {
            $field['name'] = $context . '_' . $field['name'];
        }
    }
    return $field;
}


/***
 *
 * Create header section in lefthand menu - ACF options
 * https://www.advancedcustomfields.com/resources/acf_add_options_page/
 */
add_action('init', 'headersettings_option_pages');

function headersettings_option_pages()
{
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(
            array(
                'page_title' => 'Header settings',
                'capability' => 'homepage_all_access',
                'icon_url' => 'dashicons-editor-table',
                'menu_title' => 'Header',
                'menu_slug' => 'header-settings',
                'position' => '1',
                'redirect' => false,
            )
        );
    }
}

add_filter('acf/load_field', 'header_option_fields');

function header_option_fields($field)
{
    $screen = get_current_screen();

    if (isset($screen) && ($screen->id == 'toplevel_page_header-settings')) {
        $context = Agency_Context::get_agency_context();
        $field['name'] = $context . '_' . $field['name'];
    }
    return $field;
}

// ‘Admin Only’ - ‘Yes/No’ setting to all fields allowing them to be hidden from non admin users - https://www.advancedcustomfields.com/resources/adding-custom-settings-fields/
function my_admin_only_render_field_settings($field)
{
    acf_render_field_setting(
        $field,
        array(
            'label' => __('Admin Only?'),
            'instructions' => '',
            'name' => 'admin_only',
            'type' => 'true_false',
            'ui' => 1,
        ),
        true
    );
}

add_action('acf/render_field_settings', 'my_admin_only_render_field_settings');

// This will allow us to check if the current user is an administrator, and if not, prevent the field from being displayed.
function my_admin_only_prepare_field($field)
{

    // bail early if no 'admin_only' setting
    if (empty($field['admin_only'])) {
        return $field;
    }
    // return false if is not admin (removes field)
    if (!current_user_can('administrator')) {
        return false;
    }

    return $field;
}

add_filter('acf/prepare_field', 'my_admin_only_prepare_field');

/**
 * Show the profile Avatar field only to users who can edit posts.
 *
 * This filter turns off the Avatar upload field for users with the
 * subscriber role. This is fine, because a subscriber's avatar is
 * never shown on the frontend of the site.
 *
 * This is important, otherwise subscriber's profile edit screen is
 * a multipart POST request, and any update is blocked by modsec rules.
 *
 * @param array $field The ACF field.
 * @return array|false The field, or false to hide it.
 */
function dw_acf_avatar_editors_only($field)
{
    return current_user_can('edit_posts') ? $field : false;
}

add_filter('acf/prepare_field/key=field_583c0c51ccd38', 'dw_acf_avatar_editors_only');


// hide drafts
add_filter('acf/fields/post_object/query', 'relationship_options_filter', 10, 3);
function relationship_options_filter($args, $field, $the_post)
{
    $args['post_status'] = ['publish'];
    $args['orderby'] = [
        'date' => 'DESC',
        'title' => 'ASC'
    ];

    return $args;
}

add_filter('acf/fields/post_object/result', 'my_acf_fields_post_object_result', 10, 4);
function my_acf_fields_post_object_result($text, $post, $field, $post_id)
{
    // always break
    $text .= '<br>';

    if ($post->post_type === 'page' && str_starts_with($text, '- ')) {
        $text = preg_replace('|- .*?(\w.*)|', '$1', $text);

        if ($parent_title = get_post_parent($post->post_parent)->post_title) {
            $text .= '<small>' . $parent_title . ' </small> &nbsp;&nbsp; |  &nbsp;&nbsp;';
        }
    }

    $text .= '<small>' . date('D d M Y H:i', strtotime($post->post_date)) . ' </small>';

    return $text;
}

add_filter('acf/location/rule_types', 'dw_acf_rule_type_agency_context');
function dw_acf_rule_type_agency_context($choices)
{
    $choices['User']['agency_context'] = 'Current Agency Context';
    return $choices;
}

function dw_acf_rule_values_agency_context($choices)
{

    $agencies = get_terms('agency', array(
        'hide_empty' => false,
    ));

    foreach ($agencies as $agency) {
        $choices[$agency->slug] = $agency->name;
    }

    return $choices;
}

add_filter('acf/location/rule_values/agency_context', 'dw_acf_rule_values_agency_context');

function dw_acf_rule_match_agency_context($match, $rule, $options)
{

    $context = Agency_Context::get_agency_context();
    $match = false;

    if ('==' == $rule['operator']) {
        if ($context == $rule['value']) {
            $match = true;
        }
    } elseif ('!=' == $rule['operator']) {
        if ($context != $rule['value']) {
            $match = true;
        }
    }

    return $match;
}

add_filter('acf/location/rule_match/agency_context', 'dw_acf_rule_match_agency_context', 10, 3);

/**
 * This function hides the 'Escaped HTML notice' for non-admins.
 * 
 * @see https://www.advancedcustomfields.com/blog/acf-6-2-5-security-release/#detection-and-notice-information
 */

function acf_hide_notice_for_non_admins() 
{
    // If we're on the frontend, return false to keep logging enabled.
    if(!is_admin()) {
        return false;
    }

    // We're on an admin screen.

    // Set the value false if user is admin. Set it to true for non-admins.
    return !current_user_can('administrator');
}

add_filter('acf/admin/prevent_escaped_html_notice', 'acf_hide_notice_for_non_admins');

/**
 * Allow iframe tags to be returned by ACF the_field & the_sub_field.
 * 
 * @param array $tags the allowed html tags.
 * @param string  $context the wp_kses context.
 * 
 * @return array $tags the filtered allowed html tags.
 */

function acf_add_allowed_iframe_tag( $tags, $context ) {
    if ( $context === 'acf' ) {
        $tags['iframe'] = array(
            'src'             => true,
            'height'          => true,
            'width'           => true,
            'frameborder'     => true,
            'allowfullscreen' => true,
        );
    }
    
    return $tags;
}

add_filter( 'wp_kses_allowed_html', 'acf_add_allowed_iframe_tag', 10, 2 );

/**
 * Exclude large taxonomies from ACF's taxonomy list on the field group editor.
 *
 * Post object, relationship and page link field settings render a "Filter by Taxonomy" select
 * of every term in every taxonomy. Co-Authors Plus `author` (a `cap-` term per author, thousands)
 * and `post_tag` (hundreds) make field groups with many of these fields render tens or hundreds of
 * thousands of <option>s, which makes the browser hang. No field group filters by these taxonomies.
 *
 * @param string[] $taxonomies Taxonomy names.
 * @return string[]
 */
function dw_acf_exclude_large_taxonomies($taxonomies)
{
    return array_values(array_diff($taxonomies, ['author', 'post_tag']));
}

function dw_acf_field_group_editor_exclude_large_taxonomies()
{
    add_filter('acf/get_taxonomies', 'dw_acf_exclude_large_taxonomies');
}

// Field group edit screen (fires before the metaboxes render).
add_action('acf/field_group/admin_head', 'dw_acf_field_group_editor_exclude_large_taxonomies');
// AJAX re-renders on the field group edit screen: field type change, location rule change.
add_action('wp_ajax_acf/field_group/render_field_settings', 'dw_acf_field_group_editor_exclude_large_taxonomies', 1);
add_action('wp_ajax_acf/field_group/render_location_rule', 'dw_acf_field_group_editor_exclude_large_taxonomies', 1);

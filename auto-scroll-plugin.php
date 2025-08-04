<?php
/**
 * Plugin Name:       Auto Scroll
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       A plugin that automatically scrolls the page.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Jules
 * Author URI:        https://author.example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       auto-scroll
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

function auto_scroll_enqueue_scripts() {
    $options = get_option( 'auto_scroll_options' );
    $load_script = false;

    // Check for homepage
    if ( isset( $options['enable_homepage'] ) && is_front_page() ) {
        $load_script = true;
    }

    // Check for categories
    if ( isset( $options['enabled_categories'] ) && is_category( $options['enabled_categories'] ) ) {
        $load_script = true;
    }

    if ( $load_script ) {
        wp_enqueue_style( 'auto-scroll-style', plugins_url( 'css/style.css', __FILE__ ) );
        wp_enqueue_script( 'auto-scroll-script', plugins_url( 'js/auto-scroll.js', __FILE__ ), array(), '1.0.0', true );
    }
}
add_action( 'wp_enqueue_scripts', 'auto_scroll_enqueue_scripts' );

function auto_scroll_add_admin_menu() {
    add_options_page(
        'Auto Scroll Settings',
        'Auto Scroll',
        'manage_options',
        'auto_scroll',
        'auto_scroll_settings_page'
    );
}
add_action( 'admin_menu', 'auto_scroll_add_admin_menu' );

function auto_scroll_settings_page() {
    ?>
    <div class="wrap">
        <h1>Auto Scroll Settings</h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'auto_scroll_options' );
            do_settings_sections( 'auto_scroll' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function auto_scroll_settings_init() {
    register_setting( 'auto_scroll_options', 'auto_scroll_options' );

    add_settings_section(
        'auto_scroll_section_general',
        'General Settings',
        'auto_scroll_section_general_callback',
        'auto_scroll'
    );

    add_settings_field(
        'auto_scroll_field_enable_homepage',
        'Enable on Homepage',
        'auto_scroll_field_enable_homepage_callback',
        'auto_scroll',
        'auto_scroll_section_general'
    );

    add_settings_field(
        'auto_scroll_field_enable_categories',
        'Enable on Specific Categories',
        'auto_scroll_field_enable_categories_callback',
        'auto_scroll',
        'auto_scroll_section_general'
    );
}
add_action( 'admin_init', 'auto_scroll_settings_init' );

function auto_scroll_section_general_callback() {
    echo '<p>Configure the auto-scroll settings below.</p>';
}

function auto_scroll_field_enable_homepage_callback() {
    $options = get_option( 'auto_scroll_options' );
    $checked = isset( $options['enable_homepage'] ) ? checked( $options['enable_homepage'], 1, false ) : '';
    echo '<input type="checkbox" name="auto_scroll_options[enable_homepage]" value="1" ' . $checked . ' />';
    echo '<label for="auto_scroll_options[enable_homepage]">Enable on Homepage</label>';
}

function auto_scroll_field_enable_categories_callback() {
    $options = get_option( 'auto_scroll_options' );
    $categories = get_categories( array( 'hide_empty' => 0 ) );

    foreach ( $categories as $category ) {
        $checked = '';
        if ( isset( $options['enabled_categories'] ) && in_array( $category->term_id, $options['enabled_categories'] ) ) {
            $checked = 'checked="checked"';
        }
        echo '<input type="checkbox" name="auto_scroll_options[enabled_categories][]" value="' . $category->term_id . '" ' . $checked . ' />';
        echo '<label for="auto_scroll_options[enabled_categories][]">' . $category->name . '</label><br />';
    }
}

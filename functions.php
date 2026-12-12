<?php
// Define constants for theme directories and paths
define('ANARGISWEB_WP_THEME_DIR', trailingslashit(get_template_directory()));
define('ANARGISWEB_WP_THEME_URI', trailingslashit(get_template_directory_uri()));
define('ANARGISWEB_WP_PLUGIN_DIR', trailingslashit(plugin_dir_path(__FILE__)));

// Enqueue theme stylesheets
function anargisweb_wp_enqueue_css() { 
    // Enqueue the main stylesheet with versioning based on the theme version
    wp_enqueue_style('anargisweb_wp-main-style', ANARGISWEB_WP_THEME_URI . 'style.css', [], wp_get_theme()->get('Version'));  
}
add_action('wp_enqueue_scripts', 'anargisweb_wp_enqueue_css');

// ANARGISWEB_WP DEFAULT THEME SETTINGS

// Setup theme defaults and register support for various WordPress features
function anargisweb_wp_setup() {
    // Add support for post thumbnails (featured images)
    add_theme_support('post-thumbnails');
    
    // Add support for the document title tag
    add_theme_support('title-tag');    
    
    // Add support for various post formats
    add_theme_support('post-formats', ['aside', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio', 'chat']);  
    
    // Add support for automatic feed links
    add_theme_support('automatic-feed-links');
        
    // Add support for navigation menus
    add_theme_support('menus');

    // Add support for custom logos with flexible dimensions
    add_theme_support('custom-logo', [
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // Remove the WordPress version number from the head for security
    add_filter('the_generator', '__return_empty_string');

    // Hide login errors for security
    add_filter('login_errors', '__return_null');

    // Register navigation menus
    register_nav_menus([
        'anargisweb_wp-header-menu' => esc_html__('Header Menu', 'anargisweb_wp'),
        'anargisweb_wp-footer-menu' => esc_html__('Footer Menu', 'anargisweb_wp'),
    ]);
}
add_action('after_setup_theme', 'anargisweb_wp_setup');

// CUSTOM FUNCTIONS

// Custom search form
function anargisweb_wp_search_form() { 
    ?>
    <form role="search" method="get" class="anargisweb_wp-search-form" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="search" class="anargisweb_wp-search-field" placeholder="<?php esc_attr_e('Search …', 'anargisweb_wp'); ?>" value="<?php echo get_search_query(); ?>" name="s" title="<?php esc_attr_e('Search for:', 'anargisweb_wp'); ?>" />
        <input type="submit" class="anargisweb_wp-search-submit" value="<?php esc_attr_e('Search', 'anargisweb_wp'); ?>" />
    </form>
    <?php 
}
add_action('wp_head', 'anargisweb_wp_search_form');

// Display the header menu
function anargisweb_wp_header_menu() {
    if (has_nav_menu('anargisweb_wp-header-menu')) {
        wp_nav_menu([
            'theme_location' => 'anargisweb_wp-header-menu',
            'menu_class'     => 'anargisweb_wp-header-menu',
            'container'      => false,
        ]);
    }
}
add_action('wp_head', 'anargisweb_wp_header_menu');

// Display the footer menu
function anargisweb_wp_footer_menu() {
    if (has_nav_menu('anargisweb_wp-footer-menu')) {
        wp_nav_menu([
            'theme_location' => 'anargisweb_wp-footer-menu',
            'menu_class'     => 'anargisweb_wp-footer-menu',
            'container'      => false,
        ]);
    }
}
add_action('wp_footer', 'anargisweb_wp_footer_menu');

// Display the custom logo
function anargisweb_wp_logo() {
    if (has_custom_logo()) {
        $custom_logo_id = get_theme_mod('custom_logo');
        $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
        $logo_alt = get_post_meta($custom_logo_id, '_wp_attachment_image_alt', true);
        echo '<a href="' . esc_url(home_url('/')) . '"><img src="' . esc_url($logo[0]) . '" alt="' . esc_attr($logo_alt) . '"></a>';
    }
}
add_action('wp_head', 'anargisweb_wp_logo');
?>

<?php

/**
 * headless functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package headless
 */

if ( !defined( '_S_VERSION' ) ) {
    // Replace the version number of the theme on each release.
    define( '_S_VERSION', '1.0.0' );
}

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Compatibility fallback for WordPress versions prior to 6.7.0.
 */
if ( ! function_exists( 'wp_get_wp_version' ) ) {
	function wp_get_wp_version() {
		static $wp_version;

		if ( ! isset( $wp_version ) ) {
			global $wp_version;
			if ( ! isset( $wp_version ) ) {
				$base_path = defined( 'ABSPATH' ) ? ABSPATH : __DIR__ . '/';
				$version_file = $base_path . 'wp-includes/version.php';
				if ( file_exists( $version_file ) ) {
					require $version_file;
				}
			}
		}

		return $wp_version ?? '0.0.0';
	}
}

define( 'THEMEROOT', get_stylesheet_directory_uri() );
define( 'IMG', THEMEROOT . '/dist/img' );

add_action( 'after_setup_theme', 'theme_load' );
function theme_load() {
    require_once 'vendor/autoload.php';
    \Carbon_Fields\Carbon_Fields::boot();
}

/**
 * Setup
 *
 * @return void
 */

add_theme_support( 'post-thumbnails' );

// create register primary menu
function register_primary_menu() {
    register_nav_menu( 'primary', __( 'Primary Menu', 'headless' ) );
    register_nav_menu( 'footer', __( 'Footer — Products', 'headless' ) );
    register_nav_menu( 'footer_1', __( 'Footer — Quick Links', 'headless' ) );
    register_nav_menu( 'footer_2', __( 'Footer — License', 'headless' ) );
}

add_action( 'after_setup_theme', 'register_primary_menu' );

/**
 * Enqueue scripts and styles for admin
 */

function headless_admin_scripts() {
    $theme_dir     = get_template_directory();
    $theme_dir_uri = get_template_directory_uri();
    $admin_css_ver = file_exists( $theme_dir . '/admin.css' ) ? filemtime( $theme_dir . '/admin.css' ) : _S_VERSION;
    $admin_js_ver  = file_exists( $theme_dir . '/admin.js' ) ? filemtime( $theme_dir . '/admin.js' ) : _S_VERSION;

    wp_enqueue_style( 'headless-admin-style', $theme_dir_uri . '/admin.css', array(), $admin_css_ver, 'all' );
    wp_enqueue_script(
        'headless-admin-script',
        $theme_dir_uri . '/admin.js',
        array(),
        $admin_js_ver,
        true
    );
}

add_action( 'admin_enqueue_scripts', 'headless_admin_scripts' );
add_action( 'enqueue_block_editor_assets', 'headless_admin_scripts' );

// add global inc files
require_once get_template_directory() . '/inc/global.php';

/**
 * Block default content (used by Carbon blocks)
 */
require get_template_directory() . '/inc/block-defaults.php';

/**
 * Blocks
 */
require get_template_directory() . '/inc/blocks.php';

/**
 * Custom Post Types
 */

require get_template_directory() . '/inc/cpt.php';

/**
 * Theme Options (Carbon)
 */
require get_template_directory() . '/inc/theme-options.php';

/**
 * Post Meta
 */

require get_template_directory() . '/inc/post-meta.php';

/**
 * Rest API Routes
 */
require get_template_directory() . '/webhook/next.php';
require get_template_directory() . '/inc/rest-api/contact_endpoint.php';

/**
 * GraphQL — footer theme options
 */
require get_template_directory() . '/inc/graphql/footer-settings.php';




function add_noindex() {
    if ( is_front_page() || is_home() || is_category() || is_tag() || is_search() || is_archive() || is_single() ) {
        echo '<meta name="robots" content="noindex, follow">';
    }
}
add_action( 'wp_head', 'add_noindex' );

add_filter( 'xmlrpc_enabled', '__return_false' );



// Allow SVG upload (mime + filetype check + thumbnail fix)
function mytheme_allow_svg_uploads( $mimes ) {
    $mimes['svg']  = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'mytheme_allow_svg_uploads' );

/**
 * Allow SVG through WordPress filetype check
 */
function mytheme_fix_svg_filetype_and_ext( $data, $file, $filename, $mimes, $real_mime = '' ) {
    $ext = pathinfo( $filename, PATHINFO_EXTENSION );

    if ( ! $data['type'] ) {
        if ( strtolower( $ext ) === 'svg' || strtolower( $ext ) === 'svgz' ) {
            $data['ext']  = 'svg';
            $data['type'] = 'image/svg+xml';
        }
    }

    return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'mytheme_fix_svg_filetype_and_ext', 10, 5 );

// Note: No extra image editor filters needed for SVG.
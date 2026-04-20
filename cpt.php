<?php
/**
 * Admin Menu, CPTs, and Support Integration
 *
 * @package Header_Footer_Builder_For_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. REGISTRATION: PARENT MENU & CPTs
 * Consolidated into a single flow for performance.
 */
add_action( 'init', function () {
    
    // Register the Main Admin Parent Menu
    add_action( 'admin_menu', function () {
        add_menu_page(
            esc_html__( 'Turbo H&F Builder', 'header-footer-builder-for-elementor' ),
            esc_html__( 'Turbo H&F Builder', 'header-footer-builder-for-elementor' ),
            'manage_options',
            'tahefobu_templates',
            'tahefobu_render_admin_menu_page',
            TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/images/turboFile.svg',
            21
        );
    } );

    // Register Header and Footer Post Types
    $types = [
        'tahefobu_header' => __( 'Header Templates', 'header-footer-builder-for-elementor' ),
        'tahefobu_footer' => __( 'Footer Templates', 'header-footer-builder-for-elementor' ),
    ];

    foreach ( $types as $post_type => $label ) {
        register_post_type( $post_type, [
            'labels' => [
                'name'          => $label,
                'singular_name' => str_replace( ' Templates', ' Template', $label ),
                'add_new'       => __( 'Add New', 'header-footer-builder-for-elementor' ),
            ],
            'public'              => true,
            'show_ui'             => true,
            'show_in_menu'        => 'tahefobu_templates', // Nesting under Turbo menu
            'supports'            => [ 'title', 'editor', 'elementor', 'revisions' ],
            'show_in_rest'        => true,
            'exclude_from_search' => true,
            'rewrite'             => false,
            'capability_type'     => 'post',
        ] );
    }
} );

/**
 * 2. ADMIN CALLBACK
 * Simple dashboard for the main menu page.
 */
function tahefobu_render_admin_menu_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Turbo H&F Builder', 'header-footer-builder-for-elementor' ); ?></h1>
        <p><?php esc_html_e( 'Welcome! Use the sub-menus to manage your headers and footers.', 'header-footer-builder-for-elementor' ); ?></p>
    </div>
    <?php
}

/**
 * 3. ELEMENTOR & WOOCOMMERCE COMPATIBILITY
 */
add_action( 'elementor/init', function () {
    add_post_type_support( 'tahefobu_header', 'elementor' );
    add_post_type_support( 'tahefobu_footer', 'elementor' );
} );

// WooCommerce: Force load Elementor assets on product pages if needed
if ( class_exists( 'WooCommerce' ) ) {
    add_action( 'wp_enqueue_scripts', function () {
        if ( is_product() && class_exists( '\Elementor\Plugin' ) ) {
            $frontend = \Elementor\Plugin::instance()->frontend;
            $frontend->enqueue_styles();
            $frontend->enqueue_scripts();
        }
    } );
}

/**
 * 4. PERFORMANCE & RENDER FILTERS
 */

// Always allow Elementor to print inline CSS to avoid broken layouts on the frontend.
add_filter( 'elementor/frontend/print_css', '__return_true' );

// Clean up: Avoid showing these templates in the standard post-type selection in some themes
add_filter( 'elementor/utils/get_public_post_types', function( $post_types ) {
    unset( $post_types['tahefobu_header'], $post_types['tahefobu_footer'] );
    return $post_types;
} );
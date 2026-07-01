<?php
/**
 * Admin Menu, Custom Post Types, and System Compatibility Layer
 *
 * Handles backend navigation items, performance-optimized template registration,
 * custom post type hooks, and runtime dependency resolution setups.
 *
 * @package Header_Footer_Builder_For_Elementor
 * @version 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Prevent direct file access execution pipelines
}

/**
 * -----------------------------------------------------------------------------
 * [1] NAVIGATION & CONTROL MENU ENTRIES
 * -----------------------------------------------------------------------------
 */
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

/**
 * -----------------------------------------------------------------------------
 * [2] CUSTOM POST TYPE ARCHITECTURAL MODULES
 * -----------------------------------------------------------------------------
 */
add_action( 'init', function () {
    $types = [
        'tahefobu_header' => [
            'plural'   => __( 'Header Templates', 'header-footer-builder-for-elementor' ),
            'singular' => __( 'Header Template', 'header-footer-builder-for-elementor' ),
        ],
        'tahefobu_footer' => [
            'plural'   => __( 'Footer Templates', 'header-footer-builder-for-elementor' ),
            'singular' => __( 'Footer Template', 'header-footer-builder-for-elementor' ),
        ],
    ];

    foreach ( $types as $post_type => $labels ) {
        register_post_type( $post_type, [
            'labels' => [
                'name'               => $labels['plural'],
                'singular_name'      => $labels['singular'],
                'add_new'            => esc_html__( 'Add New', 'header-footer-builder-for-elementor' ),
                'add_new_item'       => sprintf( esc_html__( 'Add New %s', 'header-footer-builder-for-elementor' ), $labels['singular'] ),
                'edit_item'          => sprintf( esc_html__( 'Edit %s', 'header-footer-builder-for-elementor' ), $labels['singular'] ),
                'new_item'           => sprintf( esc_html__( 'New %s', 'header-footer-builder-for-elementor' ), $labels['singular'] ),
                'view_item'          => sprintf( esc_html__( 'View %s', 'header-footer-builder-for-elementor' ), $labels['singular'] ),
                'search_items'       => sprintf( esc_html__( 'Search %s', 'header-footer-builder-for-elementor' ), $labels['plural'] ),
                'not_found'          => sprintf( esc_html__( 'No %s found', 'header-footer-builder-for-elementor' ), $labels['plural'] ),
                'not_found_in_trash' => sprintf( esc_html__( 'No %s found in Trash', 'header-footer-builder-for-elementor' ), $labels['plural'] ),
            ],
            'public'              => true,
            'show_ui'             => true,
            'show_in_menu'        => 'tahefobu_templates', 
            'supports'            => [ 'title', 'editor', 'elementor', 'revisions' ],
            'show_in_rest'        => true,
            'exclude_from_search' => true,
            'publicly_queryable'  => true,
            'rewrite'             => false,
            'query_var'           => true,
            'capability_type'     => 'post',
        ] );
    }
} );

/**
 * -----------------------------------------------------------------------------
 * [3] ADMIN CALLBACK PANEL
 * -----------------------------------------------------------------------------
 */
function tahefobu_render_admin_menu_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Turbo H&F Builder', 'header-footer-builder-for-elementor' ); ?></h1>
        <div class="notice notice-info inline">
            <p><?php esc_html_e( 'Welcome! Use the navigation links sub-menus in your sidebar to build, manage, and assign custom headers and footers.', 'header-footer-builder-for-elementor' ); ?></p>
        </div>
    </div>
    <?php
}

/**
 * -----------------------------------------------------------------------------
 * [4] THIRD-PARTY SYSTEM DEPENDENCY INTEGRATION
 * -----------------------------------------------------------------------------
 */
add_action( 'elementor/init', function () {
    add_post_type_support( 'tahefobu_header', 'elementor' );
    add_post_type_support( 'tahefobu_footer', 'elementor' );
} );

// WooCommerce: Force initialization parameters on single views to bypass empty styling headers
add_action( 'wp_enqueue_scripts', function () {
    if ( ! class_exists( 'WooCommerce' ) || ! is_product() ) {
        return;
    }

    if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
        $frontend = \Elementor\Plugin::instance()->frontend;
        if ( is_object( $frontend ) && method_exists( $frontend, 'enqueue_styles' ) ) {
            $frontend->enqueue_styles();
            $frontend->enqueue_scripts();
        }
    }
}, 25 );

/**
 * -----------------------------------------------------------------------------
 * [5] PLATFORM OPTIMIZATION & INTERCEPT FILTERS
 * -----------------------------------------------------------------------------
 */

// Always allow Elementor to print inline CSS configurations directly to target frames
add_filter( 'elementor/frontend/print_css', '__return_true' );

// Filter post loops out of standard elementor selection pools inside dynamic layout nodes
add_filter( 'elementor/utils/get_public_post_types', function ( $post_types ) {
    if ( isset( $post_types['tahefobu_header'] ) ) {
        unset( $post_types['tahefobu_header'] );
    }
    if ( isset( $post_types['tahefobu_footer'] ) ) {
        unset( $post_types['tahefobu_footer'] );
    }
    return $post_types;
} );
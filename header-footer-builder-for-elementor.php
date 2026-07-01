<?php
/**
 * Plugin Name: Header Footer Builder for Elementor
 * Plugin URI: https://wp-turbo.com/header-footer-builder-for-elementor/
 * Description: Header Footer Builder for Elementor & WooCommerce. Easy, customizable plugin for headers/footers with display rules, sticky header & include/exclude.
 * Version: 1.1.4
 * Requires Plugins: elementor
 * Author: turbo addons 
 * Author URI: https://wp-turbo.com/
 * License: GPLv3
 * License URI: https://opensource.org/licenses/GPL-3.0
 * Text Domain: header-footer-builder-for-elementor
 * Elementor tested up to: 4.0.0
 * Elementor Pro tested up to: 3.35.1 
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main Plugin Class
 * @since 1.0.0
 */
final class TAHEFOBU_Header_Footer_Builder_For_Elementor {

    const TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_MIN_ELEMENTOR_VERSION = '3.0.0';
    const TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_MIN_PHP_VERSION = '7.4';
    
    private static $_instance = null;

    /**
     * Singleton Instance Method
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        include_once plugin_dir_path( __FILE__ ) . 'helper/helper.php';
        
        $this->define_constants();
        
        // Hooks
        add_action( 'init', [ $this, 'tahefobu_header_footer_builder_for_elementor_load_textdomain' ] );
        add_action( 'plugins_loaded', [ $this, 'init' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'tahefobu_header_footer_builder_for_elementor_enqueue_scripts_styles' ] );
        add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'tahefobu_header_footer_builder_for_elementor_editor_icon_enqueue_scripts' ] );
    }
    
    /**
     * Define Plugin Constants
     */
    private function define_constants() {
        define( 'TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL', trailingslashit( plugins_url( '/', __FILE__ ) ) );
        define( 'TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_PATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
        define( 'TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION', '1.1.4' );
    }

    /**
     * Enqueue Scripts & Styles for Frontend
     */
    public function tahefobu_header_footer_builder_for_elementor_enqueue_scripts_styles() {   
        wp_enqueue_style( 
            'tahefobu-header-style', 
            TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/css/turbo-header-style.css', 
            [], 
            filemtime( TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_PATH . 'assets/css/turbo-header-style.css' ), 
            'all' 
        );
        
        wp_enqueue_script( 
            'tahefobu-header-behavior', 
            TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/js/turbo-header-behavior.js', 
            ['jquery'], 
            filemtime( TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_PATH . 'assets/js/turbo-header-behavior.js' ), 
            true 
        );
    }

    /**
     * Enqueue Styles For Elementor Editor Icon
    */
    public function tahefobu_header_footer_builder_for_elementor_editor_icon_enqueue_scripts() {
        wp_enqueue_style(
            'tahefobu-editor-icon',
            TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/css/editor-warning.css',
            [],
            filemtime( TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_PATH . 'assets/css/editor-warning.css' ),
            'all'
        );
    }

    /**
     * Load Text Domain
     */
    public function tahefobu_header_footer_builder_for_elementor_load_textdomain() {
        load_plugin_textdomain( 'header-footer-builder-for-elementor', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }

    /**
     * Initialize the plugin logic
     */
    public function init() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'tahefobu_header_footer_builder_for_elementor_admin_notice_missing_main_plugin' ] );
            return;
        }

        if ( ! version_compare( ELEMENTOR_VERSION, self::TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_MIN_ELEMENTOR_VERSION, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'tahefobu_header_footer_builder_for_elementor_admin_notice_minimum_elementor_version' ] );
            return;
        }

        if ( ! version_compare( PHP_VERSION, self::TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_MIN_PHP_VERSION, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'tahefobu_header_footer_builder_for_elementor_admin_notice_minimum_php_version' ] );
            return;
        }

        // Auto-append the preview nonce for Custom Post Types
        add_filter( 'elementor/document/urls/preview', function( $url, $document ) {
            $post_id = 0;
            if ( method_exists( $document, 'get_main_id' ) ) {
                $post_id = (int) $document->get_main_id();
            }
            if ( ! $post_id && method_exists( $document, 'get_id' ) ) {
                $post_id = (int) $document->get_id();
            }
            if ( ! $post_id ) {
                return $url;
            }

            $pt = get_post_type( $post_id );
            if ( in_array( $pt, [ 'tahefobu_header', 'tahefobu_footer' ], true ) ) {
                $url = add_query_arg(
                    'tahefobu_nonce',
                    wp_create_nonce( 'tahefobu_preview_' . $post_id ),
                    $url
                );
            }
            return $url;
        }, 10, 2 );

        $this->load_header_footer_templates();
    }

    /**
     * Load Template Files and Rendering Logic
     */
    private function load_header_footer_templates() {
        require_once TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_PATH . 'cpt.php';
        require_once TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_PATH . 'templates/template-header.php';
        require_once TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_PATH . 'templates/template-footer.php';

        // Enqueue Header CSS to prevent FOUC (Flash of Unstyled Content)
        add_action( 'wp_enqueue_scripts', function () {
            wp_register_style( 'tahefobu-frontend', false, [], TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION );
            wp_enqueue_style( 'tahefobu-frontend' );

            $dynamic_css = '#tahefobu-header { opacity: 0; pointer-events: none; } #tahefobu-header.tahefobu-ready { opacity: 1; pointer-events: auto; transition: opacity .25s linear; }';
            wp_add_inline_style( 'tahefobu-frontend', $dynamic_css );
        }, 1 );
    }

    /**
     * Admin Notices for Dependencies
     */
    public function tahefobu_header_footer_builder_for_elementor_admin_notice_minimum_elementor_version() {
        if ( ! current_user_can( 'activate_plugins' ) ) return;
        printf( 
            '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', 
            wp_kses_post( sprintf( esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'header-footer-builder-for-elementor' ), '<strong>Turbo Header Footer Builder</strong>', '<strong>Elementor</strong>', self::TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_MIN_ELEMENTOR_VERSION ) ) 
        );
    }

    public function tahefobu_header_footer_builder_for_elementor_admin_notice_minimum_php_version() {
        if ( ! current_user_can( 'activate_plugins' ) ) return;
        printf( 
            '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', 
            wp_kses_post( sprintf( esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'header-footer-builder-for-elementor' ), '<strong>Turbo Header Footer Builder</strong>', '<strong>PHP</strong>', self::TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_MIN_PHP_VERSION ) ) 
        );
    }
}

/**
 * Initialize Plugin Instance
 */
function tahefobu_header_footer_builder_for_elementor() {
    return TAHEFOBU_Header_Footer_Builder_For_Elementor::instance();
}

tahefobu_header_footer_builder_for_elementor();

add_action('admin_enqueue_scripts', function ($hook) {
    if ( ! function_exists('get_current_screen') ) return;
    $screen = get_current_screen();
    if ( ! $screen ) return;

    if ( $screen->base !== 'edit' || $screen->post_type !== 'tahefobu_header' ) return;

    wp_enqueue_style(
        'select2',
        TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.css',
        [],
        '4.1.0'
    );
    wp_enqueue_script(
        'select2',
        TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.js',
        ['jquery'],
        '4.1.0',
        true
    );

    wp_enqueue_style(
        'tahefobu-popup-css',
        TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/css/style.css',
        [],
        TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION
    );
    wp_enqueue_script(
        'tahefobu-popup',
        TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/js/script.js',
        ['jquery', 'select2'],
        TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION,
        true
    );
    wp_localize_script(
        'tahefobu-popup',
        'tahefobu_header_condition_nonce',
        [ 'nonce' => wp_create_nonce( 'tahefobu_save_conditions_nonce' ) ]
    );
});

/**
 * 5. Hidden Admin Page (Optional)
 */
add_action('admin_menu', function () {
    add_submenu_page(null, __('Create Header Template', 'header-footer-builder-for-elementor'), '', 'edit_posts', 'tahefobu_header_template_popup', 'tahefobu_render_header_popup');
});
function tahefobu_render_header_popup() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Create Header Template', 'header-footer-builder-for-elementor'); ?></h1>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="tahefobu_create_header_template">
            <?php wp_nonce_field('tahefobu_create_header_template_nonce'); ?>
            <input type="text" name="tahefobu_header_template_title" placeholder="Enter header name" required>
            <input type="submit" value="<?php esc_attr_e('Create & Edit with Elementor','header-footer-builder-for-elementor'); ?>" class="button button-primary">
        </form>
    </div>
    <?php
}

/**
 * 6. Manual Redirect on POST Create (via form)
 */
add_action('admin_post_tahefobu_create_header_template', function () {
    if (!current_user_can('edit_posts') || !check_admin_referer('tahefobu_create_header_template_nonce')) {
        wp_die( esc_html__( 'Permission denied', 'header-footer-builder-for-elementor' ) );
    }

    $title = isset( $_POST['tahefobu_header_template_title'] ) ? sanitize_text_field( wp_unslash( $_POST['tahefobu_header_template_title'] ) ) : '';
    $post_id = wp_insert_post([
        'post_type' => 'tahefobu_header',
        'post_title' => $title,
        'post_status' => 'publish',
    ]);
    update_post_meta( $post_id, '_tahefobu_is_enabled', '1' );

        if ( $post_id && ! is_wp_error( $post_id ) ) {

        $redirect_url = admin_url(
            'post.php?post=' . intval( $post_id ) . '&action=elementor'
        );

        wp_safe_redirect( $redirect_url );
        exit;

    } else {

        wp_die(
            esc_html__( 'Error creating template', 'header-footer-builder-for-elementor' )
        );
    }
});
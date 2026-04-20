<?php
/**
 * Footer Template Builder - Full Merged Logic
 * * Handles CPT registration, AJAX actions, Display Conditions, 
 * and Frontend Rendering/Theme Footer removal.
 *
 * @package Header_Footer_Builder_For_Elementor
 * @version 1.1.4
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * -----------------------------------------------------------------------------
 * [2] ADMIN POPUP MODALS (CREATE & EDIT)
 * -----------------------------------------------------------------------------
 */
add_action( 'admin_footer-edit.php', function() {
    $screen = get_current_screen();
    if ( $screen->post_type !== 'tahefobu_footer' ) return;
    ?>
    <div id="tahefobu-footer-template-popup" class="tahefobu-header-popup-overlay" style="display:none;">
        <div class="tahefobu-header-popup-modal">
            <div class="modal-header-style">
                <h2 class="tahefobu-create-header-popup-headline"><?php esc_html_e('Create New Footer', 'header-footer-builder-for-elementor'); ?></h2>
            </div>
            <p class="header-title-modal"><?php esc_html_e( 'Footer Name', 'header-footer-builder-for-elementor' ); ?></p>
            <input type="text" id="tahefobu-footer-template-title" placeholder="<?php esc_attr_e( 'Type footer name', 'header-footer-builder-for-elementor' ); ?>" />
            
            <div class="modal-include-exclude-style">
                <label><?php esc_html_e('Set Display Condition:', 'header-footer-builder-for-elementor'); ?></label>
            </div>
            <select id="tahefobu_footer_display_targets" multiple style="width:100%;">
                <option value="entire_site"><?php esc_html_e('Entire Site', 'header-footer-builder-for-elementor'); ?></option>
                <option value="all_posts"><?php esc_html_e('All Blog Posts', 'header-footer-builder-for-elementor'); ?></option>
                <option value="all_archives"><?php esc_html_e('All Archive Pages', 'header-footer-builder-for-elementor'); ?></option>
                <?php if (class_exists('WooCommerce')) : ?>
                    <option value="all_products"><?php esc_html_e('All WooCommerce Products', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_woo"><?php esc_html_e('All WooCommerce Pages', 'header-footer-builder-for-elementor'); ?></option>
                <?php endif; ?>
            </select>

            <div class="tahefobu-header-popup-actions" style="margin-top: 15px;">
                <button class="button tahefobu-header-creat-edit-button" id="tahefobu-create-footer-template"><?php esc_html_e('Create', 'header-footer-builder-for-elementor'); ?></button>
                <button class="button tahefobu-header-cancel-button" id="tahefobu-cancel-footer-template"><?php esc_html_e('Cancel', 'header-footer-builder-for-elementor'); ?></button>
            </div>
        </div>
    </div>

    <div id="tahefobu-footer-conditions-modal" class="tahefobu-header-popup-overlay" style="display:none;">
        <div class="tahefobu-header-popup-modal">
            <div class="modal-header-style">
                <h2 class="tahefobu-create-header-popup-headline"><?php esc_html_e('Edit Footer Conditions', 'header-footer-builder-for-elementor'); ?></h2>
            </div>
            <div class="modal-display-conditions-field-style">
                <input type="hidden" id="tahefobu_footer_conditions_post_id" value="">
                <div class="modal-include-exclude-style">
                    <label><?php esc_html_e('Set Display Condition:', 'header-footer-builder-for-elementor'); ?></label>
                </div>
                <select id="tahefobu_footer_edit_display_targets" multiple style="width:100%;">
                    <option value="entire_site"><?php esc_html_e('Entire Site', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_posts"><?php esc_html_e('All Blog Posts', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_archives"><?php esc_html_e('All Archive Pages', 'header-footer-builder-for-elementor'); ?></option>
                    <?php if (class_exists('WooCommerce')) : ?>
                        <option value="all_products"><?php esc_html_e('All WooCommerce Products', 'header-footer-builder-for-elementor'); ?></option>
                        <option value="all_woo"><?php esc_html_e('All WooCommerce Pages', 'header-footer-builder-for-elementor'); ?></option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="tahefobu-header-popup-actions">
                <button class="button tahefobu-header-creat-edit-button" id="tahefobu-save-footer-condition-edit"><?php esc_html_e('Update', 'header-footer-builder-for-elementor'); ?></button>
                <button class="button tahefobu-header-cancel-button" id="tahefobu-cancel-footer-condition-edit"><?php esc_html_e('Cancel', 'header-footer-builder-for-elementor'); ?></button>
            </div>
        </div>
    </div>
    <?php
});

/**
 * -----------------------------------------------------------------------------
 * [3] AJAX HANDLERS & TABLE COLUMNS
 * -----------------------------------------------------------------------------
 */

// AJAX: Create Template
add_action( 'wp_ajax_tahefobu_create_footer_template', function () {
    check_ajax_referer( 'tahefobu_save_conditions_nonce', '_ajax_nonce' );
    if ( ! current_user_can( 'edit_posts' ) ) wp_send_json_error();

    $title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
    $post_id = wp_insert_post( ['post_type' => 'tahefobu_footer', 'post_title' => $title, 'post_status' => 'publish'] );

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        $targets = isset( $_POST['display_targets'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['display_targets'] ) ) : [];
        update_post_meta( $post_id, '_tahefobu_display_targets', $targets );
        update_post_meta( $post_id, '_tahefobu_is_enabled', '1' );
        wp_send_json_success( ['edit_url' => admin_url( "post.php?post={$post_id}&action=elementor" )] );
    }
    wp_send_json_error();
} );

// AJAX: Save Conditions
add_action( 'wp_ajax_tahefobu_save_footer_conditions', function () {
    check_ajax_referer( 'tahefobu_save_conditions_nonce' );
    $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
    $targets = isset( $_POST['display_targets'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['display_targets'] ) ) : [];
    update_post_meta( $post_id, '_tahefobu_display_targets', $targets );
    wp_send_json_success();
} );

// AJAX: Get Conditions
add_action( 'wp_ajax_tahefobu_get_footer_conditions_popup', function () {
    check_ajax_referer( 'tahefobu_save_conditions_nonce' );
    $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
    $targets = get_post_meta( $post_id, '_tahefobu_display_targets', true ) ?: [];
    wp_send_json_success( ['targets' => array_map( 'strval', $targets )] );
} );

// Admin Table Columns
add_filter('manage_tahefobu_footer_posts_columns', function ($columns) {
    $columns['tahefobu_footer_display_conditions'] = __('Display Conditions', 'header-footer-builder-for-elementor');
    return $columns;
});

add_action('manage_tahefobu_footer_posts_custom_column', function ($column, $post_id) {
    if ($column === 'tahefobu_footer_display_conditions') {
        echo '<button type="button" class="button tahefobu-footer-edit-conditions-button" data-post-id="' . esc_attr($post_id) . '">Edit Conditions</button>';
    }
}, 10, 2);

/**
 * -----------------------------------------------------------------------------
 * [4] FRONTEND DETECTION & THEME FOOTER REMOVAL
 * -----------------------------------------------------------------------------
 */
add_action( 'template_redirect', function () {
    if ( is_admin() || wp_doing_ajax() ) return;

    // Handle Elementor Previews
    if ( defined( 'ELEMENTOR_VERSION' ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
        $pid = get_the_ID();
        if ( $pid && in_array( get_post_type( $pid ), [ 'tahefobu_header', 'tahefobu_footer' ], true ) ) {
            return; // Skip matching if we are editing the template itself
        }
    }

    $current_page_id = get_queried_object_id();
    
    // Skip for Canvas Template
    if ( $current_page_id ) {
        $page_settings = get_post_meta( $current_page_id, '_elementor_page_settings', true );
        if ( is_array( $page_settings ) && isset( $page_settings['page_layout'] ) && 'elementor_canvas' === $page_settings['page_layout'] ) return;
    }

    $footers = get_posts( [ 'post_type' => 'tahefobu_footer', 'post_status' => 'publish', 'numberposts' => -1 ] );
    $matched_footer = null;

    foreach ( $footers as $footer ) {
        $include = get_post_meta( $footer->ID, '_tahefobu_include_pages', true ) ?: [];
        $exclude = get_post_meta( $footer->ID, '_tahefobu_exclude_pages', true ) ?: [];
        $targets = get_post_meta( $footer->ID, '_tahefobu_display_targets', true ) ?: [];

        if ( in_array( $current_page_id, (array)$exclude ) ) continue;

        if ( in_array( 'entire_site', (array)$targets ) ) { $matched_footer = $footer->ID; break; }
        if ( in_array( 'all_posts', (array)$targets ) && is_singular( 'post' ) ) { $matched_footer = $footer->ID; break; }
        if ( in_array( 'all_pages', (array)$targets ) && is_page() ) { $matched_footer = $footer->ID; break; }
        if ( in_array( $current_page_id, (array)$include ) ) { $matched_footer = $footer->ID; break; }
        
        // WooCommerce Logic
        if ( in_array( 'all_woo', (array)$targets ) && function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout()) ) {
            $matched_footer = $footer->ID; break;
        }
    }

    if ( $matched_footer ) {
        $GLOBALS['tahefobu_footer_template_id'] = $matched_footer;
        $GLOBALS['tahefobu_footer_rendered']    = true;

        // Cleanup Theme Actions
        remove_all_actions( 'astra_footer' );
        remove_action( 'generate_footer', 'generate_construct_footer' );
        remove_action( 'storefront_footer', 'storefront_credit', 20 );
        remove_all_actions( 'ocean_footer' );
        remove_all_actions( 'hello_elementor_footer' );
        remove_all_actions( 'neve_footer' );
    }
} );

/**
 * -----------------------------------------------------------------------------
 * [5] RENDERING & CSS HIDING
 * -----------------------------------------------------------------------------
 */

// Output Footer Content
add_action('wp_footer', function () {
    if ( ! empty( $GLOBALS['tahefobu_footer_template_id'] ) ) {
        $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $GLOBALS['tahefobu_footer_template_id'] );
        if ( ! empty( $content ) ) {
            echo '<div class="turbo-footer-template">' . $content . '</div>';
        }
    }
});

// CSS Fallback to hide theme elements
add_action( 'wp_enqueue_scripts', function () {
    if ( empty( $GLOBALS['tahefobu_footer_rendered'] ) ) return;
    
    $handle = 'tahefobu-footer-style';
    if ( ! wp_style_is( $handle, 'registered' ) ) {
        wp_register_style( $handle, false, [], TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION );
        wp_enqueue_style( $handle );
    }

    $css = 'body.tahefobu-hide-theme-footer footer, body.tahefobu-hide-theme-footer .site-footer, body.tahefobu-hide-theme-footer #colophon, body.tahefobu-hide-theme-footer .footer, body.tahefobu-hide-theme-footer .theme-footer { display: none !important; }';
    wp_add_inline_style( $handle, $css );
}, 20 );

// Add Body Class
add_filter( 'body_class', function ( $classes ) {
    if ( ! empty( $GLOBALS['tahefobu_footer_rendered'] ) ) {
        $classes[] = 'tahefobu-hide-theme-footer';
        $classes[] = 'ta-custom-footer-enabled';
    }
    return $classes;
} );

// Admin Assets
add_action('admin_enqueue_scripts', function () {
    $screen = get_current_screen();
    if ( $screen->base === 'edit' && $screen->post_type === 'tahefobu_footer' ) {
        wp_enqueue_style( 'select2', TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.css' );
        wp_enqueue_script( 'select2', TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.js', ['jquery'] );
        wp_enqueue_style( 'tahefobu-popup-css', TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/css/turbo-header-template-popup.css' );
        wp_enqueue_script( 'tahefobu-footer-popup', TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/js/turbo-footer-template-popup.js', ['jquery', 'select2'], null, true );
        wp_localize_script( 'tahefobu-footer-popup', 'tahefobu_footer_condition_nonce', [ 'nonce' => wp_create_nonce( 'tahefobu_save_conditions_nonce' ) ] );
    }
});
<?php
/**
 * Header & Footer Template Builder - Integrated Logic
 *
 * Handles CPT integration, administrative popup modals, synchronized AJAX actions, 
 * frontend asset targeting, layout condition detection, and advanced theme style bypassing.
 *
 * @package Header_Footer_Builder_For_Elementor
 * @version 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * -----------------------------------------------------------------------------
 * [1] INITIALIZATION & CPT SUPPORT
 * -----------------------------------------------------------------------------
 */
add_action( 'elementor/init', function () {
    add_post_type_support( 'tahefobu_header', 'elementor' );
    add_post_type_support( 'tahefobu_footer', 'elementor' );
} );

/**
 * -----------------------------------------------------------------------------
 * [2] ADMIN POPUP MODALS (CREATE & EDIT FOR HEADERS AND FOOTERS)
 * -----------------------------------------------------------------------------
 */
add_action( 'admin_footer-edit.php', function() {
    $screen = get_current_screen();
    if ( ! $screen || ! in_array( $screen->post_type, [ 'tahefobu_header', 'tahefobu_footer' ], true ) ) {
        return;
    }

    $is_header = ( $screen->post_type === 'tahefobu_header' );
    $prefix    = $is_header ? 'header' : 'footer';
    
    // Translatable Strings based on Context
    $modal_headline = $is_header ? __('Create New Header', 'header-footer-builder-for-elementor') : __('Create New Footer', 'header-footer-builder-for-elementor');
    $title_label    = $is_header ? __('Header Name', 'header-footer-builder-for-elementor') : __('Footer Name', 'header-footer-builder-for-elementor');
    $placeholder    = $is_header ? __('Type header name', 'header-footer-builder-for-elementor') : __('Type footer name', 'header-footer-builder-for-elementor');
    $edit_headline  = $is_header ? __('Edit Header Conditions', 'header-footer-builder-for-elementor') : __('Edit Footer Conditions', 'header-footer-builder-for-elementor');
    ?>

    <div id="tahefobu-<?php echo $prefix; ?>-template-popup" class="tahefobu-header-popup-overlay" style="display:none;">
        <div class="tahefobu-header-popup-modal">
            <div class="modal-header-style">
                <h2 class="tahefobu-create-header-popup-headline"><?php echo esc_html( $modal_headline ); ?></h2>
            </div>
            <p class="header-title-modal"><?php echo esc_html( $title_label ); ?></p>
            <input type="text" id="tahefobu-<?php echo $prefix; ?>-template-title" placeholder="<?php echo esc_attr( $placeholder ); ?>" />
            
            <div class="modal-include-exclude-style">
                <label><?php esc_html_e('Set Display Condition:', 'header-footer-builder-for-elementor'); ?></label>
            </div>
            <select id="tahefobu_<?php echo $prefix; ?>_display_targets" multiple style="width:100%;">
                <option value="entire_site"><?php esc_html_e('Entire Site', 'header-footer-builder-for-elementor'); ?></option>
                <option value="all_pages"><?php esc_html_e('All Pages', 'header-footer-builder-for-elementor'); ?></option>
                <option value="all_posts"><?php esc_html_e('All Blog Posts', 'header-footer-builder-for-elementor'); ?></option>
                <option value="all_archives"><?php esc_html_e('All Archive Pages', 'header-footer-builder-for-elementor'); ?></option>
                <?php if ( class_exists('WooCommerce') ) : ?>
                    <option value="all_products"><?php esc_html_e('All WooCommerce Products', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_woo"><?php esc_html_e('All WooCommerce Pages', 'header-footer-builder-for-elementor'); ?></option>
                <?php endif; ?>
            </select>

            <div class="tahefobu-header-popup-header-style">
                <div class="tahefobu-header-popup-actions" style="margin-top: 15px;">
                    <button class="button tahefobu-header-creat-edit-button" id="tahefobu-create-<?php echo $prefix; ?>-template"><?php esc_html_e('Create', 'header-footer-builder-for-elementor'); ?></button>
                    <button class="button tahefobu-header-cancel-button" id="tahefobu-cancel-<?php echo $prefix; ?>-template" data-fallback="tahefobu-cancel-template"><?php esc_html_e('Cancel', 'header-footer-builder-for-elementor'); ?></button>
                </div>
            </div>
        </div>
    </div>

    <div id="tahefobu-<?php echo $prefix; ?>-conditions-modal" class="tahefobu-header-popup-overlay" style="display:none;">
        <div class="tahefobu-header-popup-modal">
            <div class="modal-header-style">
                <h2 class="tahefobu-create-header-popup-headline"><?php echo esc_html( $edit_headline ); ?></h2>
            </div>
            <div class="modal-display-conditions-field-style">
                <input type="hidden" id="tahefobu_<?php echo $prefix; ?>_conditions_post_id" value="">
                <div class="modal-include-exclude-style">
                    <label><?php esc_html_e('Set Display Condition:', 'header-footer-builder-for-elementor'); ?></label>
                </div>
                <select id="tahefobu_<?php echo $prefix; ?>_edit_display_targets" multiple style="width:100%;">
                    <option value="entire_site"><?php esc_html_e('Entire Site', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_pages"><?php esc_html_e('All Pages', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_posts"><?php esc_html_e('All Blog Posts', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_archives"><?php esc_html_e('All Archive Pages', 'header-footer-builder-for-elementor'); ?></option>
                    <?php if ( class_exists('WooCommerce') ) : ?>
                        <option value="all_products"><?php esc_html_e('All WooCommerce Products', 'header-footer-builder-for-elementor'); ?></option>
                        <option value="all_woo"><?php esc_html_e('All WooCommerce Pages', 'header-footer-builder-for-elementor'); ?></option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="tahefobu-header-popup-actions">
                <div>
                    <button class="button tahefobu-header-creat-edit-button" id="tahefobu-save-<?php echo $prefix; ?>-condition-edit"><?php esc_html_e('Update', 'header-footer-builder-for-elementor'); ?></button>
                </div>
                <button class="button tahefobu-header-cancel-button" id="tahefobu-cancel-<?php echo $prefix; ?>-condition-edit"><?php esc_html_e('Cancel', 'header-footer-builder-for-elementor'); ?></button>
            </div>
        </div>
    </div>
    <?php
});

/**
 * -----------------------------------------------------------------------------
 * [3] UNIFIED AJAX HANDLERS
 * -----------------------------------------------------------------------------
 */

// Core function to abstract creation tasks securely
function tahefobu_ajax_create_template_handler( $post_type ) {
    check_ajax_referer( 'tahefobu_save_conditions_nonce', '_ajax_nonce' );
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
    }

    $title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
    if ( empty( $title ) ) {
        wp_send_json_error( [ 'message' => 'Template name is required' ] );
    }

    $post_id = wp_insert_post( [
        'post_title'  => $title,
        'post_type'   => $post_type,
        'post_status' => 'publish',
    ] );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( [ 'message' => 'Could not create template' ] );
    }

    update_post_meta( $post_id, '_tahefobu_is_enabled', '1' );

    $targets = [];
    if ( isset( $_POST['display_targets'] ) && is_array( $_POST['display_targets'] ) ) {
        $targets = array_map( 'sanitize_text_field', wp_unslash( $_POST['display_targets'] ) );
    }
    update_post_meta( $post_id, '_tahefobu_display_targets', $targets );

    $edit_link = admin_url( "post.php?post={$post_id}&action=elementor" );
    wp_send_json_success( [ 'edit_link' => $edit_link, 'edit_url' => $edit_link ] );
}

// Core function to abstract update tasks securely
function tahefobu_ajax_save_conditions_handler() {
    check_ajax_referer( 'tahefobu_save_conditions_nonce', '_ajax_nonce' );
    
    $post_id = isset( $_POST['post_id'] ) ? intval( wp_unslash( $_POST['post_id'] ) ) : 0;
    if ( ! $post_id || ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
    }

    $targets = [];
    if ( isset( $_POST['display_targets'] ) && is_array( $_POST['display_targets'] ) ) {
        $targets = array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['display_targets'] ) );
    }

    update_post_meta( $post_id, '_tahefobu_display_targets', $targets );
    wp_send_json_success();
}

// Core function to abstract fetching tasks securely
function tahefobu_ajax_get_conditions_handler() {
    check_ajax_referer( 'tahefobu_save_conditions_nonce', '_ajax_nonce' );
    
    $post_id = isset( $_POST['post_id'] ) ? intval( wp_unslash( $_POST['post_id'] ) ) : 0;
    if ( ! $post_id || ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
    }

    $targets = get_post_meta( $post_id, '_tahefobu_display_targets', true ) ?: [];
    wp_send_json_success( [
        'display_targets' => $targets,
        'targets'         => array_map( 'strval', $targets )
    ] );
}

// Header AJAX Hooks
add_action( 'wp_ajax_tahefobu_create_header_template', function() { tahefobu_ajax_create_template_handler('tahefobu_header'); } );
add_action( 'wp_ajax_tahefobu_save_header_conditions', 'tahefobu_ajax_save_conditions_handler' );
add_action( 'wp_ajax_tahefobu_get_header_conditions', 'tahefobu_ajax_get_conditions_handler' );

// Footer AJAX Hooks
add_action( 'wp_ajax_tahefobu_create_footer_template', function() { tahefobu_ajax_create_template_handler('tahefobu_footer'); } );
add_action( 'wp_ajax_tahefobu_save_footer_conditions', 'tahefobu_ajax_save_conditions_handler' );
add_action( 'wp_ajax_tahefobu_get_footer_conditions_popup', 'tahefobu_ajax_get_conditions_handler' );


/**
 * -----------------------------------------------------------------------------
 * [4] ADMIN WP_LIST_TABLE CUSTOM COLUMNS
 * -----------------------------------------------------------------------------
 */
add_filter( 'manage_tahefobu_header_posts_columns', 'tahefobu_register_custom_columns' );
add_filter( 'manage_tahefobu_footer_posts_columns', 'tahefobu_register_custom_columns' );

function tahefobu_register_custom_columns( $columns ) {
    $columns['tahefobu_display_conditions'] = __( 'Display Conditions', 'header-footer-builder-for-elementor' );
    return $columns;
}

add_action( 'manage_tahefobu_header_posts_custom_column', 'tahefobu_render_custom_columns', 10, 2 );
add_action( 'manage_tahefobu_footer_posts_custom_column', 'tahefobu_render_custom_columns', 10, 2 );

function tahefobu_render_custom_columns( $column, $post_id ) {
    if ( $column === 'tahefobu_display_conditions' ) {
        $display_targets = get_post_meta( $post_id, '_tahefobu_display_targets', true ) ?: [];
        $data = [ 'display_targets' => $display_targets ];
        $btn_class = ( get_post_type( $post_id ) === 'tahefobu_header' ) ? 'tahefobu-edit-conditions-button' : 'tahefobu-footer-edit-conditions-button';

        echo '<button type="button" class="button ' . esc_attr( $btn_class ) . '" 
            data-post-id="' . esc_attr( $post_id ) . '" 
            data-conditions="' . esc_attr( wp_json_encode( $data ) ) . '">' . esc_html__( 'Edit Conditions', 'header-footer-builder-for-elementor' ) . '</button>';
    }
}


/**
 * -----------------------------------------------------------------------------
 * [5] FRONTEND ROUTING & DETECTION LOGIC
 * -----------------------------------------------------------------------------
 */
add_action( 'template_redirect', function () {
    if ( is_admin() || wp_doing_ajax() ) return;
    if ( is_singular( [ 'tahefobu_header', 'tahefobu_footer' ] ) ) return;

    $current_page_id = get_queried_object_id();

    // Elementor Preview / Active Gating Logic
    if ( isset( $_GET['elementor-preview'] ) ) {
        $raw_id = filter_input( INPUT_GET, 'elementor-preview', FILTER_SANITIZE_NUMBER_INT );
        if ( ! $raw_id ) return;
        $pid   = absint( $raw_id );
        $nonce = filter_input( INPUT_GET, 'tahefobu_nonce', FILTER_SANITIZE_FULL_SPECIAL_CHARS );

        if ( $pid && in_array( get_post_type( $pid ), [ 'tahefobu_header', 'tahefobu_footer' ], true ) ) {
            if ( ! $nonce || ! wp_verify_nonce( $nonce, 'tahefobu_preview_' . $pid ) ) return;
            if ( ! is_user_logged_in() || ! current_user_can( 'edit_post', $pid ) ) return;
            return; // Exit out of routine matching if viewing template asset directly
        }
    }

    // Secondary Check: Skip layout replacement on pure Canvas Page Layout models
    if ( $current_page_id ) {
        $page_settings = get_post_meta( $current_page_id, '_elementor_page_settings', true );
        if ( is_array( $page_settings ) && isset( $page_settings['page_layout'] ) && 'elementor_canvas' === $page_settings['page_layout'] ) return;
    }

    // 1. Process Header Gating Evaluation
    if ( function_exists( 'tahefobu_get_matching_header_template_id' ) ) {
        $header_id = tahefobu_get_matching_header_template_id();
        if ( $header_id && get_post_type( $header_id ) === 'tahefobu_header' ) {
            $GLOBALS['tahefobu_header_will_render'] = true;
            $GLOBALS['tahefobu_header_template_id'] = $header_id;
        }
    }

    // 2. Process Footer Routing Mechanics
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
        if ( in_array( 'all_archives', (array)$targets ) && is_archive() ) { $matched_footer = $footer->ID; break; }
        if ( in_array( $current_page_id, (array)$include ) ) { $matched_footer = $footer->ID; break; }
        
        if ( class_exists( 'WooCommerce' ) ) {
            if ( in_array( 'all_products', (array)$targets ) && is_product() ) {
                $matched_footer = $footer->ID; break;
            }
            if ( in_array( 'all_woo', (array)$targets ) && ( is_woocommerce() || is_cart() || is_checkout() ) ) {
                $matched_footer = $footer->ID; break;
            }
        }
    }

    if ( $matched_footer ) {
        $GLOBALS['tahefobu_footer_template_id'] = $matched_footer;
        $GLOBALS['tahefobu_footer_rendered']    = true;

        // Disconnect Theme Hooks Contextually
        remove_all_actions( 'astra_footer' );
        remove_action( 'generate_footer', 'generate_construct_footer' );
        remove_action( 'storefront_footer', 'storefront_credit', 20 );
        remove_all_actions( 'ocean_footer' );
        remove_all_actions( 'hello_elementor_footer' );
        remove_all_actions( 'neve_footer' );
    }
}, 9 );


/**
 * -----------------------------------------------------------------------------
 * [6] FRONTEND VISIBILITY CONTEXTS & RESET CSS (ANTI-FOUC)
 * -----------------------------------------------------------------------------
 */

// Inject Core Classes to Body Node Wrapper
add_filter( 'body_class', function ( $classes ) {
    if ( ! empty( $GLOBALS['tahefobu_header_will_render'] ) ) {
        $classes[] = 'turbo-hide-theme-header';
    }
    if ( ! empty( $GLOBALS['tahefobu_footer_rendered'] ) ) {
        $classes[] = 'tahefobu-hide-theme-footer';
        $classes[] = 'ta-custom-footer-enabled';
    }
    return $classes;
} );

// Early Pre-Render Style Gating Execution Block inside <head>
add_action( 'wp_head', function () {
    if ( empty( $GLOBALS['tahefobu_header_will_render'] ) && empty( $GLOBALS['tahefobu_footer_rendered'] ) ) {
        return;
    }

    echo "<style>\n";
    if ( ! empty( $GLOBALS['tahefobu_header_will_render'] ) ) {
        echo "body.turbo-hide-theme-header .elementor-location-header{display:block!important;}\n" .
             "body.turbo-hide-theme-header header,\n" .
             "body.turbo-hide-theme-header .site-header,\n" .
             "body.turbo-hide-theme-header .main-header,\n" .
             "body.turbo-hide-theme-header #masthead,\n" .
             "body.turbo-hide-theme-header .ast-site-header,\n" .
             "body.turbo-hide-theme-header .storefront-header,\n" .
             "body.turbo-hide-theme-header .generatepress-header,\n" .
             "body.turbo-hide-theme-header .neve-header,\n" .
             "body.turbo-hide-theme-header .hello-elementor-header{display:none!important;}\n";
    }
    if ( ! empty( $GLOBALS['tahefobu_footer_rendered'] ) ) {
        echo "body.tahefobu-hide-theme-footer footer,\n" .
             "body.tahefobu-hide-theme-footer .site-footer,\n" .
             "body.tahefobu-hide-theme-footer #colophon,\n" .
             "body.tahefobu-hide-theme-footer .footer,\n" .
             "body.tahefobu-hide-theme-footer .theme-footer{display:none!important;}\n";
    }
    echo "</style>\n";
}, 1 );

// Main Enqueue Pipeline Configuration Step
add_action( 'wp_enqueue_scripts', function () {
    $header_render = ! empty( $GLOBALS['tahefobu_header_will_render'] );
    $footer_render = ! empty( $GLOBALS['tahefobu_footer_rendered'] );

    if ( ! $header_render && ! $footer_render ) return;

    $handle = 'tahefobu-integrated-style';
    if ( ! wp_style_is( $handle, 'registered' ) ) {
        wp_register_style( $handle, false, [], TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION );
        wp_enqueue_style( $handle );
    }

    $css = '';
    if ( $header_render ) {
        $css .= '
        body.turbo-hide-theme-header header, body.turbo-hide-theme-header .site-header,
        body.turbo-hide-theme-header .main-header, body.turbo-hide-theme-header #masthead,
        body.turbo-hide-theme-header .ast-site-header, body.turbo-hide-theme-header .storefront-header,
        body.turbo-hide-theme-header .generatepress-header, body.turbo-hide-theme-header .neve-header,
        body.turbo-hide-theme-header .hello-elementor-header, body.turbo-hide-theme-header .elementor-location-header {
            display: none !important;
        }';
    }
    if ( $footer_render ) {
        $css .= '
        body.tahefobu-hide-theme-footer footer, body.tahefobu-hide-theme-footer .site-footer,
        body.tahefobu-hide-theme-footer #colophon, body.tahefobu-hide-theme-footer .footer,
        body.tahefobu-hide-theme-footer .theme-footer { 
            display: none !important; 
        }';
    }
    
    wp_add_inline_style( $handle, $css );

    // Enqueue Elementor core frontend stylesheets early to prevent shifting layouts
    if ( class_exists( '\Elementor\Plugin' ) && did_action( 'elementor/loaded' ) ) {
        $elementor = \Elementor\Plugin::instance();
        if ( isset( $elementor->frontend ) ) {
            $elementor->frontend->enqueue_styles();
            $elementor->frontend->enqueue_scripts();
        }
    }
}, 20 );


/**
 * -----------------------------------------------------------------------------
 * [7] RENDER ENGINES (MARKUP HANDLING)
 * -----------------------------------------------------------------------------
 */

// Helper to compile Elementor Layout Data safely without generating premature output
function tahefobu_get_header_markup( $fallback = false ) {
    if ( is_admin() || wp_doing_ajax() ) return '';
    if ( ! function_exists( 'tahefobu_get_matching_header_template_id' ) ) return '';

    $header_template_id = tahefobu_get_matching_header_template_id();
    if ( ! $header_template_id || ! class_exists( '\Elementor\Plugin' ) || get_post_type( $header_template_id ) !== 'tahefobu_header' ) {
        return '';
    }

    $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $header_template_id );
    if ( empty( $content ) ) return '';

    $classes       = [ 'turbo-header-template' ];
    $is_sticky     = get_post_meta( $header_template_id, '_tahefobu_is_sticky', true );
    $has_animation = get_post_meta( $header_template_id, '_tahefobu_has_animation', true );
    
    if ( ! empty( $is_sticky ) )     $classes[] = 'ta-sticky-header';
    if ( ! empty( $has_animation ) ) $classes[] = 'ta-header-scroll-animation';

    if ( $fallback ) {
        $classes[] = 'tahefobu-fallback';
        $classes[] = 'tahefobu-ready';
    }

    $sticky_attr = ! empty( $is_sticky ) ? '1' : '0';
    $anim_attr   = ! empty( $has_animation ) ? '1' : '0';

    $html  = '<div id="tahefobu-header" class="' . esc_attr( implode( ' ', $classes ) ) . '" data-sticky="' . esc_attr( $sticky_attr ) . '" data-animation="' . esc_attr( $anim_attr ) . '">';
    $html .= $content;
    $html .= '</div>';

    return $html;
}

// Early Execution Node Dynamic Inserter (Resolves standard Theme Engine loading constraints)
add_action( 'wp_head', function () {
    if ( empty( $GLOBALS['tahefobu_header_will_render'] ) ) return;

    $html = tahefobu_get_header_markup( true );
    if ( empty( $html ) ) return;

    $inline = '(function(){var headerHTML=' . wp_json_encode( $html ) . ';function insert(){var b=document.body;if(!b){setTimeout(insert,10);return;}var wrapper=document.createElement("div");wrapper.innerHTML=headerHTML;var node=wrapper.firstElementChild;if(node){b.insertBefore(node,b.firstChild);} }insert();})();';

    if ( ! wp_script_is( 'tahefobu-inline-fallback', 'registered' ) ) {
        wp_register_script( 'tahefobu-inline-fallback', false, [], TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION, false );
    }
    if ( ! wp_script_is( 'tahefobu-inline-fallback', 'enqueued' ) ) {
        wp_enqueue_script( 'tahefobu-inline-fallback' );
    }
    wp_add_inline_script( 'tahefobu-inline-fallback', $inline );
}, 2 );

// Execution Method: Direct Inline Content Injector Engine for Header Layout Modules
if ( ! function_exists( 'tahefobu_render_header' ) ) {
    function tahefobu_render_header() {
        static $rendered = false;
        if ( $rendered || is_admin() || wp_doing_ajax() ) return;
        if ( is_singular( [ 'tahefobu_header', 'tahefobu_footer' ] ) ) return;

        $header_id = isset($GLOBALS['tahefobu_header_template_id']) ? $GLOBALS['tahefobu_header_template_id'] : false;
        if ( ! $header_id ) {
            if ( function_exists('tahefobu_get_matching_header_template_id') ) {
                $header_id = tahefobu_get_matching_header_template_id();
            }
        }

        if ( $header_id && class_exists( '\Elementor\Plugin' ) ) {
            $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $header_id );
            if ( ! empty( $content ) ) {
                $classes       = [ 'turbo-header-template' ];
                $is_sticky     = get_post_meta( $header_id, '_tahefobu_is_sticky', true );
                $has_animation = get_post_meta( $header_id, '_tahefobu_has_animation', true );

                if ( ! empty( $is_sticky ) )     $classes[] = 'ta-sticky-header';
                if ( ! empty( $has_animation ) ) $classes[] = 'ta-header-scroll-animation';

                $sticky_attr = ! empty( $is_sticky ) ? '1' : '0';
                $anim_attr   = ! empty( $has_animation ) ? '1' : '0';

                echo "\n\n" . '<div id="tahefobu-header" class="' . esc_attr( implode( ' ', $classes ) ) . '" data-sticky="' . esc_attr( $sticky_attr ) . '" data-animation="' . esc_attr( $anim_attr ) . '">';
                echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                echo '</div>' . "\n\n";

                if ( ! wp_style_is( 'tahefobu-header-render-style', 'registered' ) ) {
                    wp_register_style( 'tahefobu-header-render-style', false, [], '1.0.0' );
                }
                wp_enqueue_style( 'tahefobu-header-render-style' );
                wp_add_inline_style( 'tahefobu-header-render-style', '#tahefobu-header { display: block !important; } body.turbo-hide-theme-header .elementor-location-header { display: block !important; }' );

                $rendered = true;
            }
        }
    }
}

// Global Core Structural Layout Fallbacks Hooks
add_action( 'wp_body_open', 'tahefobu_render_header', 5 );
add_action( 'astra_masthead', 'tahefobu_render_header' );
add_action( 'elementskit/header', 'tahefobu_render_header' );
add_action( 'ocean_header', 'tahefobu_render_header' );
add_action( 'generate_header', 'tahefobu_render_header' );

// Execution Method: Direct Content Injector Engine for Footer Layout Modules
add_action( 'wp_footer', function () {
    if ( ! empty( $GLOBALS['tahefobu_footer_template_id'] ) && class_exists( '\Elementor\Plugin' ) ) {
        $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $GLOBALS['tahefobu_footer_template_id'] );
        if ( ! empty( $content ) ) {
            echo '<div class="turbo-footer-template">' . $content . '</div>';
        }
    }
} );


/**
 * -----------------------------------------------------------------------------
 * [8] ADMINISTRATIVE ASSETS CONFIGURATION
 * -----------------------------------------------------------------------------
 */
add_action( 'admin_enqueue_scripts', function () {
    $screen = get_current_screen();
    if ( $screen && $screen->base === 'edit' && in_array( $screen->post_type, [ 'tahefobu_header', 'tahefobu_footer' ], true ) ) {
        wp_enqueue_style( 'select2', TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.css' );
        wp_enqueue_script( 'select2', TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.js', [ 'jquery' ] );
        wp_enqueue_style( 'tahefobu-popup-css', TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/css/style.css' );
        
        $script_handle = ( $screen->post_type === 'tahefobu_header' ) ? 'tahefobu-header-popup' : 'tahefobu-footer-popup';
        $script_path   = ( $screen->post_type === 'tahefobu_header' ) ? 'assets/js/script.js' : 'assets/js/script.js'; // Fallback matching original config
        
        wp_enqueue_script( $script_handle, TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . $script_path, [ 'jquery', 'select2' ], null, true );
        wp_localize_script( $script_handle, 'tahefobu_footer_condition_nonce', [ 'nonce' => wp_create_nonce( 'tahefobu_save_conditions_nonce' ) ] );
    }
} );
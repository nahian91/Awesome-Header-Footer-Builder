<?php
/**
 * Helper functions for Header Footer Builder for Elementor
 *
 * This file contains security filters for HTML output and 
 * asset registration for individual Elementor widgets.
 * * @package HeaderFooterBuilder
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

if ( ! function_exists( 'tahefobu_hf_allowed_html' ) ) {
    /**
     * Allowed HTML for rendering Elementor template output safely.
     * Essential for preventing WP_KSES from stripping SVG icons and dynamic attributes.
     * * @return array $allowed The modified list of allowed HTML tags.
     */
    function tahefobu_hf_allowed_html() {
        $allowed = wp_kses_allowed_html( 'post' );

        // Allow Elementor/FontAwesome <i> tags
        $allowed['i'] = [
            'class'       => true,
            'aria-hidden' => true,
            'data-*'      => true, // Catch-all for Elementor dynamic data attributes
        ];

        // Allow Elementor <span> wrappers
        $allowed['span'] = [
            'class'       => true,
            'aria-hidden' => true,
            'data-*'      => true,
        ];

        // Allow SVG (used in Elementor icons)
        $allowed['svg'] = [
            'class'       => true,
            'xmlns'       => true,
            'xmlns:xlink' => true,
            'xlink'       => true,
            'viewBox'     => true,
            'width'       => true,
            'height'      => true,
            'fill'        => true,
            'stroke'      => true,
            'aria-hidden' => true,
            'role'        => true,
            'focusable'   => true,
            'data-*'      => true,
        ];

        // Allow <path> inside SVG
        $allowed['path'] = [
            'd'               => true,
            'fill'            => true,
            'fill-rule'       => true,
            'stroke'          => true,
            'stroke-width'    => true,
            'stroke-linecap'  => true,
            'stroke-linejoin' => true,
        ];

        // Allow <use> inside SVG for FA/Elementor icons
        $allowed['use'] = [
            'xlink:href' => true,
            'href'       => true,
        ];

        // Elementor lightbox attributes on <a> tags
        if ( isset( $allowed['a'] ) ) {
            $allowed['a']['data-elementor-open-lightbox']      = true;
            $allowed['a']['data-elementor-lightbox-slideshow'] = true;
            $allowed['a']['data-elementor-lightbox-title']     = true;
            $allowed['a']['data-*']                            = true;
        }

        // Extended <img> attributes for lazy loading and retina support
        $allowed['img'] = array_merge(
            $allowed['img'] ?? [],
            [
                'src'      => true,
                'alt'      => true,
                'srcset'   => true,
                'sizes'    => true,
                'loading'  => true,
                'decoding' => true,
                'data-*'   => true,
            ]
        );

        /**
         * Filter the allowed HTML tags for Header Footer Builder.
         */
        return apply_filters( 'tahefobu_hf_allowed_html', $allowed );
    }
}
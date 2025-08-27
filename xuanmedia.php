<?php
/*
Plugin Name: Xuân Media Button Contact
Plugin URI: https://xuan.media
Description: Plugin hiển thị các nút liên hệ (Hotline, Zalo, Messenger) một cách chuyên nghiệp. Phát triển bởi Xuân Media.
Version: 1.1.0
Author: Xuân Media
Author URI: https://xuan.media
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: xuanmedia-button-contact
*/

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Invalid request.' );
}

// Plugin constants
define( 'XUANMEDIA_BTNC_PLUGIN_FILE', __FILE__ );
define( 'XUANMEDIA_BTNC_PLUGIN_BASENAME', plugin_basename( XUANMEDIA_BTNC_PLUGIN_FILE ) );
define( 'XUANMEDIA_BTNC_PLUGIN_DIR', untrailingslashit( dirname( XUANMEDIA_BTNC_PLUGIN_FILE ) ) );
define( 'XUANMEDIA_BTNC_PLUGIN_URL', untrailingslashit( plugins_url( '', XUANMEDIA_BTNC_PLUGIN_FILE ) ) );

// WordPress hooks
add_action( 'wp_enqueue_scripts', 'xuanmedia_btnc_enqueue_styles' );
add_action( 'wp_footer', 'xuanmedia_btnc_render_html' );

/**
 * Render contact buttons HTML in footer
 * 
 * @since 1.0.0
 * @version 1.1.0 - Restructured with wp_parse_args and loop optimization
 */
function xuanmedia_btnc_render_html() {
    $options_from_db = (array) get_option( 'xuanmedia_btnc_options' );

    // Default values to prevent undefined array key errors
    $defaults = [
        'xuanmedia_btnc_telephone'          => '',
        'xuanmedia_btnc_telephone_mobile'   => '',
        'xuanmedia_btnc_telephone_desktop'  => '',
        'xuanmedia_btnc_zalo'               => '',
        'xuanmedia_btnc_zalo_mobile'        => '',
        'xuanmedia_btnc_zalo_desktop'       => '',
        'xuanmedia_btnc_messenger'          => '',
        'xuanmedia_btnc_messenger_mobile'   => '',
        'xuanmedia_btnc_messenger_desktop'  => '',
        'xuanmedia_btnc_position_right'     => '',
    ];

    $opts = wp_parse_args( $options_from_db, $defaults );

    // Contact data structure to avoid code repetition
    $contacts = [
        'telephone' => [
            'value'    => $opts['xuanmedia_btnc_telephone'],
            'href'     => 'tel:' . preg_replace( '/\D/', '', $opts['xuanmedia_btnc_telephone'] ),
            'title'    => __( 'Hotline', 'xuanmedia-button-contact' ),
            'rel'      => '',
            'target'   => '',
            'classes'  => $opts['xuanmedia_btnc_telephone_mobile'] . ' ' . $opts['xuanmedia_btnc_telephone_desktop'],
            'icon'     => 'assets/images/telephone.svg',
        ],
        'zalo' => [
            'value'    => $opts['xuanmedia_btnc_zalo'],
            'href'     => $opts['xuanmedia_btnc_zalo'],
            'title'    => __( 'Chat Zalo', 'xuanmedia-button-contact' ),
            'rel'      => 'nofollow noopener',
            'target'   => '_blank',
            'classes'  => $opts['xuanmedia_btnc_zalo_mobile'] . ' ' . $opts['xuanmedia_btnc_zalo_desktop'],
            'icon'     => 'assets/images/zalo.svg',
        ],
        'messenger' => [
            'value'    => $opts['xuanmedia_btnc_messenger'],
            'href'     => $opts['xuanmedia_btnc_messenger'],
            'title'    => __( 'Chat Messenger', 'xuanmedia-button-contact' ),
            'rel'      => 'nofollow noopener',
            'target'   => '_blank',
            'classes'  => $opts['xuanmedia_btnc_messenger_mobile'] . ' ' . $opts['xuanmedia_btnc_messenger_desktop'],
            'icon'     => 'assets/images/messenger.svg',
        ],
    ];

    // Determine position class
    $position_class = ! empty( $opts['xuanmedia_btnc_position_right'] ) ? 'position-right' : '';

    echo '<div class="xuanmedia_btnc_contact-btn ' . esc_attr( $position_class ) . '">';

    foreach ( $contacts as $data ) {
        // Only display if value exists
        if ( ! empty( $data['value'] ) ) {
            printf(
                '<div class="xuanmedia_btnc_item-contact %1$s">
                    <a href="%2$s" title="%3$s" %4$s %5$s>
                        <img src="%6$s" alt="%3$s" class="xuanmedia_btnc_wave"/>
                    </a>
                </div>',
                esc_attr( trim( $data['classes'] ) ),
                esc_url( $data['href'] ),
                esc_attr( $data['title'] ),
                $data['rel'] ? 'rel="' . esc_attr( $data['rel'] ) . '"' : '',
                $data['target'] ? 'target="' . esc_attr( $data['target'] ) . '"' : '',
                esc_url( XUANMEDIA_BTNC_PLUGIN_URL . '/' . $data['icon'] )
            );
        }
    }

    echo '</div>';
}

/**
 * Enqueue styles and add inline CSS
 * 
 * @since 1.0.0
 * @version 1.1.0 - Using external CSS file for better maintainability
 */
function xuanmedia_btnc_enqueue_styles() {
    // Enqueue external CSS file
    wp_enqueue_style(
        'xuanmedia-btnc-style',
        XUANMEDIA_BTNC_PLUGIN_URL . '/assets/css/style.css',
        array(),
        '1.1.0'
    );
}

// Load admin files only when needed
if ( is_admin() ) {
	require_once( XUANMEDIA_BTNC_PLUGIN_DIR . '/admin/admin.php' );
}
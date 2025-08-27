<?php 
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Invalid request.' );
}

require_once(XUANMEDIA_BTNC_PLUGIN_DIR.'/includes/regex.php');
require_once(XUANMEDIA_BTNC_PLUGIN_DIR.'/admin/view.php');

add_action( 'admin_init', 'xuanmedia_btnc_settings_init' );
add_action( 'admin_menu', 'xuanmedia_btnc_options_page' );

/**
 * Initialize plugin settings
 */
function xuanmedia_btnc_settings_init() {
    register_setting( 'xuanmedia-btnc', 'xuanmedia_btnc_options', [
        'sanitize_callback' => 'xuanmedia_btnc_sanitize_options', 
    ] );
    
    add_settings_section(
        'xuanmedia_btnc_setting_section',
        __( 'Xuân Media Plugin Settings', 'xuanmedia-btnc' ), 
        null,
        'xuanmedia-btnc'
    );
    
    // Zalo link field
    add_settings_field(
        'xuanmedia_btnc_zalo_field_id', 
        'Zalo Link', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_zalo',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Messenger link field
    add_settings_field(
        'xuanmedia_btnc_messenger_field_id', 
        'Messenger Link', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_messenger',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Phone number field
    add_settings_field(
        'xuanmedia_btnc_telephone_field_id', 
        'Phone Number', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_telephone',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Right position field
    add_settings_field(
        'xuanmedia_btnc_position_field_id', 
        'Position Right', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_position_right',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Zalo mobile display
    add_settings_field(
        'xuanmedia_btnc_zalo_mobile_field_id', 
        'Zalo Mobile', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_zalo_mobile',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Zalo desktop display
    add_settings_field(
        'xuanmedia_btnc_zalo_desktop_field_id', 
        'Zalo Desktop', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_zalo_desktop',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Messenger mobile display
    add_settings_field(
        'xuanmedia_btnc_messenger_mobile_field_id', 
        'Messenger Mobile', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_messenger_mobile',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Messenger desktop display
    add_settings_field(
        'xuanmedia_btnc_messenger_desktop_field_id', 
        'Messenger Desktop', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_messenger_desktop',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Phone mobile display
    add_settings_field(
        'xuanmedia_btnc_telephone_mobile_field_id', 
        'Phone Mobile', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_telephone_mobile',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
    
    // Phone desktop display
    add_settings_field(
        'xuanmedia_btnc_telephone_desktop_field_id', 
        'Phone Desktop', 
        null, 
        'xuanmedia-btnc', 
        'xuanmedia_btnc_setting_section', 
        [
            'label_for' => 'xuanmedia_btnc_telephone_desktop',
            'class' => 'xuanmedia_btnc_row',
            'xuanmedia_btnc_custom_data' => 'custom',
        ]
    );
}

/**
 * Add admin menu page
 */
function xuanmedia_btnc_options_page() {
    add_menu_page(
        'Xuân Media Button Contact',
        'Xuân Media',
        'manage_options',
        'xuanmedia-btnc',
        'xuanmedia_btnc_options_page_html', 
        plugin_dir_url(XUANMEDIA_BTNC_PLUGIN_BASENAME) . 'assets/images/logo.png', 
        99
    );
}
   
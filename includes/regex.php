<?php 

/**
 * Sanitize and validate plugin options
 * 
 * @param array $input Raw input data
 * @return array Sanitized and validated data
 */
function xuanmedia_btnc_sanitize_options($input) {
    $output = [];

    // Validate phone number (Vietnamese format)
    if (isset($input['xuanmedia_btnc_telephone'])) {
        $telephone = $input['xuanmedia_btnc_telephone'];
        $regex = '/^(0|\+84)((3|5|7|8|9)\d{8}|2\d{9})$/';

        if (preg_match($regex, $telephone)) {
            $output['xuanmedia_btnc_telephone'] = sanitize_text_field($telephone);
        } else {
            add_settings_error(
                'xuanmedia_btnc_messages',
                'invalid_telephone',
                __('Invalid phone number. Please enter a valid Vietnamese phone number format.', 'xuanmedia-btnc'),
                'error'
            );
        }
    }

    // Validate Zalo link
    if (isset($input['xuanmedia_btnc_zalo'])) {
        $zalo = $input['xuanmedia_btnc_zalo'];
        if (!empty($zalo)) {
            // Check if it's a valid Zalo link
            if (filter_var($zalo, FILTER_VALIDATE_URL) && 
                (strpos($zalo, 'zalo.me') !== false || strpos($zalo, 'zalo.vn') !== false)) {
                $output['xuanmedia_btnc_zalo'] = esc_url_raw($zalo);
            } else {
                add_settings_error(
                    'xuanmedia_btnc_messages',
                    'invalid_zalo',
                    __('Invalid Zalo link. Please enter a valid Zalo URL (e.g., https://zalo.me/username).', 'xuanmedia-btnc'),
                    'error'
                );
            }
        } else {
            $output['xuanmedia_btnc_zalo'] = '';
        }
    }

    // Validate Messenger link
    if (isset($input['xuanmedia_btnc_messenger'])) {
        $messenger = $input['xuanmedia_btnc_messenger'];
        if (!empty($messenger)) {
            // Check if it's a valid Messenger link
            if (filter_var($messenger, FILTER_VALIDATE_URL) && 
                (strpos($messenger, 'm.me') !== false || strpos($messenger, 'facebook.com') !== false)) {
                $output['xuanmedia_btnc_messenger'] = esc_url_raw($messenger);
            } else {
                add_settings_error(
                    'xuanmedia_btnc_messages',
                    'invalid_messenger',
                    __('Invalid Messenger link. Please enter a valid Messenger URL (e.g., https://m.me/username).', 'xuanmedia-btnc'),
                    'error'
                );
            }
        } else {
            $output['xuanmedia_btnc_messenger'] = '';
        }
    }

    // Position setting
    if (isset($input['xuanmedia_btnc_position_right'])) {
        $output['xuanmedia_btnc_position_right'] = sanitize_text_field($input['xuanmedia_btnc_position_right']);
    }

    // Device display settings
    $device_fields = [
        'xuanmedia_btnc_zalo_mobile',
        'xuanmedia_btnc_zalo_desktop',
        'xuanmedia_btnc_messenger_mobile',
        'xuanmedia_btnc_messenger_desktop',
        'xuanmedia_btnc_telephone_mobile',
        'xuanmedia_btnc_telephone_desktop'
    ];

    foreach ($device_fields as $field) {
        if (isset($input[$field])) {
            $output[$field] = sanitize_text_field($input[$field]);
        }
    }

    return $output;
}

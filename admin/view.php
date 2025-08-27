<?php 
    
function xuanmedia_btnc_options_page_html() {
    $options = get_option( 'xuanmedia_btnc_options' );

    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    
    if ( isset( $_GET['settings-updated'] ) ) {
        add_settings_error( 'xuanmedia_btnc_messages', 'xuanmedia_btnc_message', __( 'Settings Saved', 'xuanmedia-btnc' ), 'updated' );
    }
    
    settings_errors( 'xuanmedia_btnc_messages' );
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        
        <div class="xuanmedia-info-box" style="background: #f9f9f9; border-left: 4px solid #0073aa; padding: 20px; margin: 20px 0; border-radius: 4px;">
            <h3 style="margin-top: 0; color: #0073aa;">About Xuân Media</h3>
            <p style="margin-bottom: 15px; line-height: 1.6;">
                <strong>Xuân Media</strong> is your trusted partner in digital marketing, specializing in comprehensive SEO solutions, outsourced marketing services, and social media channel development (Fanpage, TikTok).
            </p>
            <p style="margin-bottom: 15px; line-height: 1.6;">
                Our mission is to maximize revenue and build sustainable brands for our clients, delivering exceptional results through our experienced team, systematic processes, and transparent approach.
            </p>
            <p style="margin-bottom: 0; line-height: 1.6;">
                Xuân Media's success is proven through 50+ SEO projects helping clients achieve 30%-50% revenue growth in just 6 months, building TikTok channels with thousands of followers, and managing Fanpages with millions of monthly interactions.
            </p>
        </div>
        
        <div class="xuanmedia-website-info" style="background: #e7f7ff; border: 1px solid #b3d9ff; padding: 15px; margin: 20px 0; border-radius: 4px;">
            <strong style="font-size: 16px; color: #0066cc;">
                Website: <a href="https://xuan.media" target="_blank" style="color: #0066cc;">Xuân Media</a>
            </strong>
        </div>
        
        <form action="options.php" method="post" class="xuanmedia-settings-form">
            <table class="form-table" style="width: 100%; border-collapse: collapse;">
                <tbody>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 20px 0; width: 200px; vertical-align: top;">
                            <strong style="font-size: 14px; color: #333;">Zalo Link</strong>
                        </td>
                        <td style="padding: 20px 0;">
                            <input type="url" 
                                   name="xuanmedia_btnc_options[xuanmedia_btnc_zalo]" 
                                   value="<?php echo esc_attr( $options['xuanmedia_btnc_zalo'] ?? '' ); ?>" 
                                   style="width: 450px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" 
                                   placeholder="https://zalo.me/...">
                            <div style="margin-top: 10px;">
                                <label style="margin-right: 20px; font-weight: normal;">
                                    <input type="checkbox" 
                                           name="xuanmedia_btnc_options[xuanmedia_btnc_zalo_mobile]" 
                                           value="mobile" 
                                           <?php checked( 'mobile', $options['xuanmedia_btnc_zalo_mobile'] ?? '' ); ?>>
                                    Mobile
                                </label>
                                <label style="font-weight: normal;">
                                    <input type="checkbox" 
                                           name="xuanmedia_btnc_options[xuanmedia_btnc_zalo_desktop]" 
                                           value="desktop" 
                                           <?php checked( 'desktop', $options['xuanmedia_btnc_zalo_desktop'] ?? '' ); ?>>
                                    Desktop
                                </label>
                            </div>
                        </td>
                    </tr>
                    
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 20px 0; width: 200px; vertical-align: top;">
                            <strong style="font-size: 14px; color: #333;">Messenger Link</strong>
                        </td>
                        <td style="padding: 20px 0;">
                            <input type="url" 
                                   name="xuanmedia_btnc_options[xuanmedia_btnc_messenger]" 
                                   value="<?php echo esc_attr( $options['xuanmedia_btnc_messenger'] ?? '' ); ?>" 
                                   style="width: 450px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" 
                                   placeholder="https://m.me/...">
                            <div style="margin-top: 10px;">
                                <label style="margin-right: 20px; font-weight: normal;">
                                    <input type="checkbox" 
                                           name="xuanmedia_btnc_options[xuanmedia_btnc_messenger_mobile]" 
                                           value="mobile" 
                                           <?php checked( 'mobile', $options['xuanmedia_btnc_messenger_mobile'] ?? '' ); ?>>
                                    Mobile
                                </label>
                                <label style="font-weight: normal;">
                                    <input type="checkbox" 
                                           name="xuanmedia_btnc_options[xuanmedia_btnc_messenger_desktop]" 
                                           value="desktop" 
                                           <?php checked( 'desktop', $options['xuanmedia_btnc_messenger_desktop'] ?? '' ); ?>>
                                    Desktop
                                </label>
                            </div>
                        </td>
                    </tr>
                    
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 20px 0; width: 200px; vertical-align: top;">
                            <strong style="font-size: 14px; color: #333;">Phone Number</strong>
                        </td>
                        <td style="padding: 20px 0;">
                            <input type="tel" 
                                   name="xuanmedia_btnc_options[xuanmedia_btnc_telephone]" 
                                   value="<?php echo esc_attr( $options['xuanmedia_btnc_telephone'] ?? '' ); ?>" 
                                   style="width: 450px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" 
                                   placeholder="0999999999">
                            <div style="margin-top: 10px;">
                                <label style="margin-right: 20px; font-weight: normal;">
                                    <input type="checkbox" 
                                           name="xuanmedia_btnc_options[xuanmedia_btnc_telephone_mobile]" 
                                           value="mobile" 
                                           <?php checked( 'mobile', $options['xuanmedia_btnc_telephone_mobile'] ?? '' ); ?>>
                                    Mobile
                                </label>
                                <label style="font-weight: normal;">
                                    <input type="checkbox" 
                                           name="xuanmedia_btnc_options[xuanmedia_btnc_telephone_desktop]" 
                                           value="desktop" 
                                           <?php checked( 'desktop', $options['xuanmedia_btnc_telephone_desktop'] ?? '' ); ?>>
                                    Desktop
                                </label>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td style="padding: 20px 0; width: 200px; vertical-align: top;">
                            <strong style="font-size: 14px; color: #333;">Position Right</strong>
                        </td>
                        <td style="padding: 20px 0;">
                            <label style="font-weight: normal;">
                                <input type="checkbox" 
                                       name="xuanmedia_btnc_options[xuanmedia_btnc_position_right]" 
                                       value="1" 
                                       <?php checked( 1, $options['xuanmedia_btnc_position_right'] ?? 0 ); ?>>
                                Place buttons on the right side of the screen
                            </label>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <?php
                settings_fields( 'xuanmedia-btnc' );
                submit_button( __( 'Save Settings', 'xuanmedia-btnc' ) );
            ?>
        </form>
        
        <div class="xuanmedia-logo" style="text-align: center; margin-top: 30px;">
            <img src="<?php echo esc_url( plugin_dir_url(XUANMEDIA_BTNC_PLUGIN_BASENAME) . 'assets/images/xuanmedia.webp' ); ?>" 
                 alt="Xuân Media Logo" 
                 style="max-width: 300px; height: auto;">
        </div>
    </div>
    <?php
}
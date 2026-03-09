<?php
/**
 * Plugin Name: Smart Slider Pro
 * Plugin URI:  https://example.com/smart-slider
 * Description: Потужний плагін для створення красивих слайдерів з повним керуванням контентом, кольорами та анімацією.
 * Version:     1.1.0
 * Author:      VC
 * Text Domain: smart-slider
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'SSP_VERSION', '1.1.0' );
define( 'SSP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SSP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SSP_PLUGIN_DIR . 'includes/class-ssp-metaboxes.php';
require_once SSP_PLUGIN_DIR . 'includes/class-ssp-post-type.php';
require_once SSP_PLUGIN_DIR . 'includes/class-ssp-shortcode.php';
require_once SSP_PLUGIN_DIR . 'includes/class-ssp-assets.php';

function ssp_init() {
    SSP_Post_Type::init();
    SSP_Shortcode::init();
    SSP_Assets::init();
}
add_action( 'init', 'ssp_init' );

register_activation_hook( __FILE__, function() {
    ssp_create_tables();
    flush_rewrite_rules();
});

// Also run upgrade on every admin load (safe — only adds missing column)
add_action( 'admin_init', function() {
    global $wpdb;
    $table = $wpdb->prefix . 'ssp_slides';
    $col = $wpdb->get_results("SHOW COLUMNS FROM `$table` LIKE 'text_align'");
    if ( empty($col) ) {
        $wpdb->query("ALTER TABLE `$table` ADD COLUMN `text_align` varchar(20) NOT NULL DEFAULT 'center' AFTER `btn_target`");
    }
});

register_deactivation_hook( __FILE__, function() {
    flush_rewrite_rules();
});

function ssp_create_tables() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    $table = $wpdb->prefix . 'ssp_slides';
    $sql = "CREATE TABLE $table (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        slider_id mediumint(9) NOT NULL,
        slide_order int(11) DEFAULT 0,
        title varchar(255) DEFAULT '',
        title_tag varchar(10) DEFAULT 'h2',
        description text DEFAULT '',
        btn_text varchar(255) DEFAULT '',
        btn_url varchar(500) DEFAULT '',
        btn_target varchar(10) DEFAULT '_self',
        text_align varchar(20) DEFAULT 'center',
        bg_image varchar(500) DEFAULT '',
        bg_color varchar(20) DEFAULT '#1a1a2e',
        text_color varchar(20) DEFAULT '#ffffff',
        btn_bg_color varchar(20) DEFAULT '#e94560',
        btn_text_color varchar(20) DEFAULT '#ffffff',
        overlay_color varchar(20) DEFAULT '#000000',
        overlay_opacity float DEFAULT 0.4,
        animation varchar(50) DEFAULT 'fadeInUp',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY slider_id (slider_id)
    ) $charset_collate;";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}

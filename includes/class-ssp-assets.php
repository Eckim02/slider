<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SSP_Assets {

    public static function init() {
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_frontend' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_admin' ] );
    }

    public static function enqueue_frontend() {
        wp_enqueue_style( 'ssp-frontend', SSP_PLUGIN_URL . 'public/css/slider.css', [], SSP_VERSION );
        wp_enqueue_script( 'ssp-frontend', SSP_PLUGIN_URL . 'public/js/slider.js', [], SSP_VERSION, true );
    }

    public static function enqueue_admin( $hook ) {
        // Only on our plugin pages
        $page = $_GET['page'] ?? '';
        if ( ! in_array( $page, [ 'ssp-sliders', 'ssp-add-slider', 'ssp-edit-slider' ] ) ) return;

        wp_enqueue_media();
        wp_enqueue_script( 'jquery-ui-sortable' );

        wp_enqueue_style( 'ssp-admin', SSP_PLUGIN_URL . 'public/css/admin.css', [], SSP_VERSION );
        wp_enqueue_script( 'ssp-admin', SSP_PLUGIN_URL . 'public/js/admin.js', ['jquery','jquery-ui-sortable'], SSP_VERSION, true );
    }
}

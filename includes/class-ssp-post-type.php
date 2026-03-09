<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SSP_Post_Type {

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register_post_type' ] );
        add_action( 'admin_menu', [ __CLASS__, 'add_admin_menu' ] );
        add_action( 'admin_init', [ __CLASS__, 'handle_forms' ] );
        add_action( 'admin_post_ssp_delete_slider', [ __CLASS__, 'handle_delete' ] );
    }

    public static function register_post_type() {
        register_post_type( 'ssp_slider', [
            'labels'             => [ 'name' => 'Слайдери', 'singular_name' => 'Слайдер' ],
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => false,
            'show_in_menu'       => false,
            'show_in_admin_bar'  => false,
            'capability_type'    => 'post',
            'map_meta_cap'       => true,
            'supports'           => [ 'title' ],
            'rewrite'            => false,
            'query_var'          => false,
        ] );
    }

    public static function add_admin_menu() {
        add_menu_page( 'Smart Slider Pro', 'Smart Slider', 'manage_options', 'ssp-sliders',
            [ __CLASS__, 'render_list_page' ], 'dashicons-images-alt2', 30 );

        add_submenu_page( 'ssp-sliders', 'Всі слайдери', 'Всі слайдери',
            'manage_options', 'ssp-sliders', [ __CLASS__, 'render_list_page' ] );

        add_submenu_page( 'ssp-sliders', 'Додати слайдер', '+ Додати слайдер',
            'manage_options', 'ssp-add-slider', [ __CLASS__, 'render_add_page' ] );

        add_submenu_page( null, 'Редагувати слайдер', 'Редагувати слайдер',
            'manage_options', 'ssp-edit-slider', [ __CLASS__, 'render_edit_page' ] );
    }

    public static function handle_forms() {
        if ( ! current_user_can( 'manage_options' ) ) return;

        // Create
        if ( isset( $_POST['ssp_action'] ) && $_POST['ssp_action'] === 'create' ) {
            check_admin_referer( 'ssp_create_slider', 'ssp_nonce' );
            $title   = sanitize_text_field( $_POST['slider_title'] ?? '' );
            if ( empty( $title ) ) $title = 'Новий слайдер';
            $post_id = wp_insert_post( [ 'post_title' => $title, 'post_type' => 'ssp_slider', 'post_status' => 'publish' ] );
            if ( $post_id && ! is_wp_error( $post_id ) ) {
                wp_safe_redirect( admin_url( 'admin.php?page=ssp-edit-slider&id=' . $post_id . '&created=1' ) );
                exit;
            }
        }

        // Duplicate
        if ( isset( $_POST['ssp_action'] ) && $_POST['ssp_action'] === 'duplicate' ) {
            check_admin_referer( 'ssp_duplicate_slider', 'ssp_nonce' );
            $new_id = self::duplicate_slider( intval( $_POST['slider_id'] ?? 0 ) );
            if ( $new_id ) {
                wp_safe_redirect( admin_url( 'admin.php?page=ssp-edit-slider&id=' . $new_id . '&created=1' ) );
                exit;
            }
        }

        // Save
        if ( isset( $_POST['ssp_action'] ) && $_POST['ssp_action'] === 'save' ) {
            check_admin_referer( 'ssp_save_slider', 'ssp_nonce' );
            $post_id = intval( $_POST['slider_id'] ?? 0 );
            if ( ! $post_id ) return;

            $title = sanitize_text_field( $_POST['slider_title'] ?? '' );
            if ( $title ) wp_update_post( [ 'ID' => $post_id, 'post_title' => $title ] );

            $meta_map = [
                'ssp_autoplay_speed'   => [ '_ssp_autoplay_speed',   'absint' ],
                'ssp_transition_speed' => [ '_ssp_transition_speed', 'absint' ],
                'ssp_show_arrows'      => [ '_ssp_show_arrows',      'absint' ],
                'ssp_show_dots'        => [ '_ssp_show_dots',        'absint' ],
                'ssp_autoplay'         => [ '_ssp_autoplay',         'absint' ],
                'ssp_transition_type'  => [ '_ssp_transition_type',  'sanitize_text_field' ],
                'ssp_height'           => [ '_ssp_height',           'sanitize_text_field' ],
                'ssp_height_custom'    => [ '_ssp_height_custom',    'sanitize_text_field' ],
                'ssp_pause_on_hover'   => [ '_ssp_pause_on_hover',   'absint' ],
                'ssp_random_order'     => [ '_ssp_random_order',     'absint' ],
            ];
            foreach ( $meta_map as $field => [ $meta_key, $fn ] ) {
                update_post_meta( $post_id, $meta_key, isset( $_POST[$field] ) ? $fn( $_POST[$field] ) : 0 );
            }

            self::save_slides( $post_id, $_POST['slides'] ?? [] );
            wp_safe_redirect( admin_url( 'admin.php?page=ssp-edit-slider&id=' . $post_id . '&saved=1' ) );
            exit;
        }
    }

    public static function handle_delete() {
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Access denied' );
        $post_id = intval( $_GET['id'] ?? 0 );
        check_admin_referer( 'ssp_delete_' . $post_id );
        if ( $post_id ) {
            global $wpdb;
            $wpdb->delete( $wpdb->prefix . 'ssp_slides', [ 'slider_id' => $post_id ] );
            wp_delete_post( $post_id, true );
        }
        wp_safe_redirect( admin_url( 'admin.php?page=ssp-sliders&deleted=1' ) );
        exit;
    }

    private static function save_slides( $post_id, $slides_data ) {
        global $wpdb;
        $table         = $wpdb->prefix . 'ssp_slides';
        $submitted_ids = [];

        foreach ( (array) $slides_data as $order => $slide ) {
            $data = [
                'slider_id'       => $post_id,
                'slide_order'     => intval( $order ),
                'title'           => sanitize_text_field( $slide['title'] ?? '' ),
                'title_tag'       => in_array( $slide['title_tag'] ?? 'h2', ['h1','h2','none'] ) ? $slide['title_tag'] : 'h2',
                'description'     => sanitize_textarea_field( $slide['description'] ?? '' ),
                'btn_text'        => sanitize_text_field( $slide['btn_text'] ?? '' ),
                'btn_url'         => esc_url_raw( $slide['btn_url'] ?? '' ),
                'btn_target'      => in_array( $slide['btn_target'] ?? '_self', ['_self','_blank'] ) ? $slide['btn_target'] : '_self',
                'text_align'      => in_array( $slide['text_align'] ?? 'center', ['center','left','right','top-left','top-center','bottom-left','bottom-center','bottom-right'] ) ? $slide['text_align'] : 'center',
                'bg_image'        => esc_url_raw( $slide['bg_image'] ?? '' ),
                'bg_color'        => sanitize_hex_color( $slide['bg_color'] ?? '#1a1a2e' ) ?: '#1a1a2e',
                'text_color'      => sanitize_hex_color( $slide['text_color'] ?? '#ffffff' ) ?: '#ffffff',
                'btn_bg_color'    => sanitize_hex_color( $slide['btn_bg_color'] ?? '#e94560' ) ?: '#e94560',
                'btn_text_color'  => sanitize_hex_color( $slide['btn_text_color'] ?? '#ffffff' ) ?: '#ffffff',
                'overlay_color'   => sanitize_hex_color( $slide['overlay_color'] ?? '#000000' ) ?: '#000000',
                'overlay_opacity' => max( 0, min( 1, floatval( $slide['overlay_opacity'] ?? 0.4 ) ) ),
                'animation'       => sanitize_text_field( $slide['animation'] ?? 'fadeInUp' ),
            ];

            $slide_id = intval( $slide['id'] ?? 0 );
            if ( $slide_id > 0 ) {
                $wpdb->update( $table, $data, [ 'id' => $slide_id ] );
                $submitted_ids[] = $slide_id;
            } else {
                $wpdb->insert( $table, $data );
                $submitted_ids[] = $wpdb->insert_id;
            }
        }

        if ( ! empty( $submitted_ids ) ) {
            $placeholders = implode( ',', array_fill( 0, count( $submitted_ids ), '%d' ) );
            $wpdb->query( $wpdb->prepare(
                "DELETE FROM $table WHERE slider_id = %d AND id NOT IN ($placeholders)",
                array_merge( [ $post_id ], $submitted_ids )
            ) );
        } else {
            $wpdb->delete( $table, [ 'slider_id' => $post_id ] );
        }
    }

    public static function render_list_page() {
        $sliders = get_posts([
            'post_type' => 'ssp_slider', 'posts_per_page' => -1,
            'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC',
        ]);
        include SSP_PLUGIN_DIR . 'admin/views/list-page.php';
    }

    public static function render_add_page() {
        include SSP_PLUGIN_DIR . 'admin/views/add-page.php';
    }

    public static function render_edit_page() {
        $post_id = intval( $_GET['id'] ?? 0 );
        if ( ! $post_id ) { wp_safe_redirect( admin_url( 'admin.php?page=ssp-sliders' ) ); exit; }
        $post = get_post( $post_id );
        if ( ! $post || $post->post_type !== 'ssp_slider' ) wp_die( 'Слайдер не знайдено.' );

        global $wpdb;
        $slides   = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ssp_slides WHERE slider_id=%d ORDER BY slide_order ASC", $post_id
        ) );
        $settings = SSP_Metaboxes::get_settings( $post_id );
        include SSP_PLUGIN_DIR . 'admin/views/edit-page.php';
    }

    public static function edit_url( $id ) {
        return admin_url( 'admin.php?page=ssp-edit-slider&id=' . intval( $id ) );
    }

    public static function delete_url( $id ) {
        return wp_nonce_url(
            admin_url( 'admin-post.php?action=ssp_delete_slider&id=' . intval( $id ) ),
            'ssp_delete_' . intval( $id )
        );
    }

    public static function duplicate_slider( $slider_id ) {
        $post = get_post( $slider_id );
        if ( ! $post ) return false;
        $new_id = wp_insert_post([
            'post_title' => $post->post_title . ' (копія)',
            'post_type'  => 'ssp_slider', 'post_status' => 'publish',
        ]);
        if ( is_wp_error( $new_id ) ) return false;
        foreach ( ['_ssp_autoplay_speed','_ssp_transition_speed','_ssp_show_arrows','_ssp_show_dots',
                   '_ssp_autoplay','_ssp_transition_type','_ssp_height','_ssp_height_custom',
                   '_ssp_pause_on_hover','_ssp_random_order'] as $key ) {
            $v = get_post_meta( $slider_id, $key, true );
            if ( $v !== '' ) update_post_meta( $new_id, $key, $v );
        }
        global $wpdb;
        $table  = $wpdb->prefix . 'ssp_slides';
        $slides = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE slider_id=%d", $slider_id ) );
        foreach ( $slides as $s ) {
            $row = (array) $s;
            unset( $row['id'], $row['created_at'] );
            $row['slider_id'] = $new_id;
            $wpdb->insert( $table, $row );
        }
        return $new_id;
    }
}

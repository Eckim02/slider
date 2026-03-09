<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SSP_Shortcode {

    public static function init() {
        add_shortcode( 'smart_slider', [ __CLASS__, 'render' ] );
        add_shortcode( 'smart-slider', [ __CLASS__, 'render' ] ); // alias
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( [
            'id'    => 0,
            'class' => '',
        ], $atts, 'smart_slider' );

        $slider_id = intval( $atts['id'] );
        if ( ! $slider_id ) {
            return '<p style="color:red;">Smart Slider: не вказаний ID слайдера.</p>';
        }

        $post = get_post( $slider_id );
        if ( ! $post || $post->post_type !== 'ssp_slider' || $post->post_status !== 'publish' ) {
            return '<!-- Smart Slider: слайдер не знайдено або не опублікований -->';
        }

        global $wpdb;
        $table  = $wpdb->prefix . 'ssp_slides';
        $slides = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM $table WHERE slider_id = %d ORDER BY slide_order ASC",
            $slider_id
        ) );

        if ( empty( $slides ) ) {
            return '<!-- Smart Slider: немає слайдів -->';
        }

        $settings = SSP_Metaboxes::get_settings( $slider_id );

        // Random order
        if ( $settings['random_order'] ) {
            $slides = (array) $slides;
            shuffle( $slides );
        }

        // Determine height
        $height = $settings['height'];
        if ( $height === 'custom' ) {
            $height = $settings['height_custom'] ?: '500px';
        }

        $extra_class = sanitize_html_class( $atts['class'] );
        $uid         = 'ssp-' . $slider_id . '-' . wp_rand( 1000, 9999 );

        ob_start();
        ?>
        <div id="<?php echo esc_attr( $uid ); ?>"
             class="ssp-slider-wrapper <?php echo esc_attr( $extra_class ); ?>"
             data-autoplay="<?php echo esc_attr( $settings['autoplay'] ); ?>"
             data-speed="<?php echo esc_attr( $settings['autoplay_speed'] ); ?>"
             data-transition-speed="<?php echo esc_attr( $settings['transition_speed'] ); ?>"
             data-transition="<?php echo esc_attr( $settings['transition_type'] ); ?>"
             data-arrows="<?php echo esc_attr( $settings['show_arrows'] ); ?>"
             data-dots="<?php echo esc_attr( $settings['show_dots'] ); ?>"
             data-pause="<?php echo esc_attr( $settings['pause_on_hover'] ); ?>"
             style="height:<?php echo esc_attr( $height ); ?>">

            <!-- Slides -->
            <div class="ssp-slides">
                <?php foreach ( $slides as $i => $slide ) : ?>
                    <?php self::render_slide( $slide, $i ); ?>
                <?php endforeach; ?>
            </div>

            <!-- Arrows -->
            <?php if ( $settings['show_arrows'] ) : ?>
                <button class="ssp-arrow ssp-prev" aria-label="Попередній слайд">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>
                <button class="ssp-arrow ssp-next" aria-label="Наступний слайд">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>
            <?php endif; ?>

            <!-- Dots -->
            <?php if ( $settings['show_dots'] ) : ?>
                <div class="ssp-dots">
                    <?php foreach ( $slides as $i => $slide ) : ?>
                        <button class="ssp-dot <?php echo $i === 0 ? 'active' : ''; ?>"
                                data-index="<?php echo intval( $i ); ?>"
                                aria-label="Слайд <?php echo intval( $i ) + 1; ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Counter -->
            <div class="ssp-counter">
                <span class="ssp-current">1</span> / <span class="ssp-total"><?php echo count( $slides ); ?></span>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    private static function render_slide( $slide, $index ) {
        $is_active   = $index === 0 ? ' active' : '';
        $bg_image    = $slide->bg_image ? "background-image:url('" . esc_url( $slide->bg_image ) . "');" : '';
        $bg_color    = 'background-color:' . esc_attr( $slide->bg_color ) . ';';
        $text_color  = 'color:' . esc_attr( $slide->text_color ) . ';';
        $overlay_rgb = self::hex_to_rgb( $slide->overlay_color );
        $animation   = esc_attr( $slide->animation );

        $align_map = [
            'center'        => 'align-items:center;justify-content:center;text-align:center;',
            'left'          => 'align-items:center;justify-content:flex-start;text-align:left;padding-left:8%;',
            'right'         => 'align-items:center;justify-content:flex-end;text-align:right;padding-right:8%;',
            'top-left'      => 'align-items:flex-start;justify-content:flex-start;text-align:left;padding:60px 8% 0;',
            'top-center'    => 'align-items:flex-start;justify-content:center;text-align:center;padding-top:60px;',
            'bottom-left'   => 'align-items:flex-end;justify-content:flex-start;text-align:left;padding:0 8% 60px;',
            'bottom-center' => 'align-items:flex-end;justify-content:center;text-align:center;padding-bottom:60px;',
            'bottom-right'  => 'align-items:flex-end;justify-content:flex-end;text-align:right;padding:0 8% 60px;',
        ];
        $talign = $slide->text_align ?? 'center';
        $align_css = $align_map[$talign] ?? $align_map['center'];
        ?>
        <div class="ssp-slide<?php echo esc_attr( $is_active ); ?>"
             style="<?php echo $bg_color . $bg_image; ?>background-size:cover;background-position:center;display:flex;<?php echo $align_css;?>"
             data-animation="<?php echo $animation; ?>">

            <!-- Overlay -->
            <div class="ssp-overlay" style="background:rgba(<?php echo esc_attr( $overlay_rgb ); ?>,<?php echo floatval( $slide->overlay_opacity ); ?>);"></div>

            <!-- Content -->
            <div class="ssp-content" style="<?php echo $text_color; ?>text-align:inherit;">
                <?php if ( $slide->title_tag !== 'none' && $slide->title ) : ?>
                    <<?php echo esc_attr( $slide->title_tag ); ?> class="ssp-title ssp-anim" data-anim="<?php echo $animation; ?>">
                        <?php echo wp_kses_post( $slide->title ); ?>
                    </<?php echo esc_attr( $slide->title_tag ); ?>>
                <?php endif; ?>

                <?php if ( $slide->description ) : ?>
                    <p class="ssp-description ssp-anim" data-anim="<?php echo $animation; ?>" style="animation-delay:0.15s;">
                        <?php echo wp_kses_post( $slide->description ); ?>
                    </p>
                <?php endif; ?>

                <?php if ( $slide->btn_text && $slide->btn_url ) : ?>
                    <div class="ssp-btn-wrap ssp-anim" data-anim="<?php echo $animation; ?>" style="animation-delay:0.3s;">
                        <a href="<?php echo esc_url( $slide->btn_url ); ?>"
                           target="<?php echo esc_attr( $slide->btn_target ); ?>"
                           class="ssp-cta-btn"
                           style="background:<?php echo esc_attr( $slide->btn_bg_color ); ?>;color:<?php echo esc_attr( $slide->btn_text_color ); ?>;"
                           <?php echo $slide->btn_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>>
                            <?php echo esc_html( $slide->btn_text ); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    private static function hex_to_rgb( $hex ) {
        $hex = ltrim( $hex, '#' );
        if ( strlen( $hex ) === 3 ) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $r = hexdec( substr( $hex, 0, 2 ) );
        $g = hexdec( substr( $hex, 2, 2 ) );
        $b = hexdec( substr( $hex, 4, 2 ) );
        return "$r,$g,$b";
    }
}

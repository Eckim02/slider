<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SSP_Metaboxes {

    public static function init() {}

    public static function get_settings( $post_id ) {
        $g = function( $key, $default ) use ( $post_id ) {
            $v = get_post_meta( $post_id, $key, true );
            return ( $v !== '' && $v !== false ) ? $v : $default;
        };
        return [
            'autoplay_speed'   => $g( '_ssp_autoplay_speed',   5000 ),
            'transition_speed' => $g( '_ssp_transition_speed', 600 ),
            'show_arrows'      => $g( '_ssp_show_arrows',      1 ),
            'show_dots'        => $g( '_ssp_show_dots',        1 ),
            'autoplay'         => $g( '_ssp_autoplay',         1 ),
            'transition_type'  => $g( '_ssp_transition_type',  'slide' ),
            'height'           => $g( '_ssp_height',           '500px' ),
            'height_custom'    => $g( '_ssp_height_custom',    '' ),
            'pause_on_hover'   => $g( '_ssp_pause_on_hover',   1 ),
            'random_order'     => $g( '_ssp_random_order',     0 ),
        ];
    }

    public static function render_slide_panel( $slide, $index ) {
        $ix     = $index;
        $id     = $slide ? $slide->id                   : 0;
        $title  = $slide ? esc_attr($slide->title)      : '';
        $ttag   = $slide ? $slide->title_tag            : 'h2';
        $desc   = $slide ? esc_textarea($slide->description) : '';
        $btxt   = $slide ? esc_attr($slide->btn_text)   : '';
        $burl   = $slide ? esc_attr($slide->btn_url)    : '';
        $btgt   = $slide ? $slide->btn_target           : '_self';
        $talign = $slide ? $slide->text_align           : 'center';
        $bgimg  = $slide ? esc_attr($slide->bg_image)   : '';
        $bgcol  = $slide ? esc_attr($slide->bg_color)   : '#1a1a2e';
        $tcol   = $slide ? esc_attr($slide->text_color) : '#ffffff';
        $btnbg  = $slide ? esc_attr($slide->btn_bg_color)   : '#e94560';
        $btntc  = $slide ? esc_attr($slide->btn_text_color) : '#ffffff';
        $ovcol  = $slide ? esc_attr($slide->overlay_color)  : '#000000';
        $ovop   = $slide ? floatval($slide->overlay_opacity) : 0.4;
        $anim   = $slide ? $slide->animation            : 'fadeInUp';
        $num    = is_int($index) ? $index + 1 : 1;
        $tlabel = $title ? ': '.esc_html($slide->title??'') : '';
        ?>
        <div class="ssp-slide-item" data-slide-id="<?php echo esc_attr($id);?>"
             style="border:1px solid #ddd;border-radius:8px;margin-bottom:14px;background:#fff;overflow:hidden;">

            <!-- Header -->
            <div class="ssp-slide-header" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;padding:11px 16px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;user-select:none;">
                <strong class="ssp-slide-title-preview">📷 Слайд <?php echo esc_html($num.$tlabel);?></strong>
                <div style="display:flex;gap:10px;align-items:center;">
                    <span class="ssp-drag-handle" style="cursor:grab;font-size:18px;opacity:.8;" title="Перетягнути">⠿</span>
                    <span class="ssp-toggle-slide" style="font-size:16px;">▼</span>
                </div>
            </div>

            <!-- Body -->
            <div class="ssp-slide-body" style="padding:18px;">
                <input type="hidden" name="slides[<?php echo $ix;?>][id]"    value="<?php echo esc_attr($id);?>">
                <input type="hidden" name="slides[<?php echo $ix;?>][order]" value="<?php echo is_int($index)?$index:0;?>" class="ssp-order-input">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">

                    <!-- LEFT: Content -->
                    <div>
                        <h4 style="margin:0 0 10px;color:#444;font-size:13px;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #667eea;padding-bottom:5px;">📝 Контент</h4>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Тип заголовку</label><br>
                            <select name="slides[<?php echo $ix;?>][title_tag]" style="width:100%;margin-top:3px;padding:5px 7px;border:1px solid #ddd;border-radius:4px;">
                                <option value="h1"   <?php selected($ttag,'h1');?>>H1 — Головний</option>
                                <option value="h2"   <?php selected($ttag,'h2');?>>H2 — Другорядний</option>
                                <option value="none" <?php selected($ttag,'none');?>>Без заголовку</option>
                            </select>
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Заголовок</label><br>
                            <input type="text" name="slides[<?php echo $ix;?>][title]" value="<?php echo $title;?>"
                                   class="widefat ssp-title-input" placeholder="Текст заголовку" style="margin-top:3px;">
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Опис</label><br>
                            <textarea name="slides[<?php echo $ix;?>][description]" rows="3"
                                      class="widefat" placeholder="Короткий опис" style="margin-top:3px;resize:vertical;"><?php echo $desc;?></textarea>
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Текст кнопки CTA</label><br>
                            <input type="text" name="slides[<?php echo $ix;?>][btn_text]" value="<?php echo $btxt;?>"
                                   class="widefat js-btn-txt" placeholder="Докладніше →" style="margin-top:3px;">
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Посилання кнопки</label><br>
                            <input type="url" name="slides[<?php echo $ix;?>][btn_url]" value="<?php echo $burl;?>"
                                   class="widefat" placeholder="https://example.com" style="margin-top:3px;">
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Відкривати посилання</label><br>
                            <select name="slides[<?php echo $ix;?>][btn_target]" style="width:100%;margin-top:3px;padding:5px 7px;border:1px solid #ddd;border-radius:4px;">
                                <option value="_self"  <?php selected($btgt,'_self');?>>В тому ж вікні</option>
                                <option value="_blank" <?php selected($btgt,'_blank');?>>В новому вікні</option>
                            </select>
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">🎭 Анімація тексту</label><br>
                            <select name="slides[<?php echo $ix;?>][animation]" style="width:100%;margin-top:3px;padding:5px 7px;border:1px solid #ddd;border-radius:4px;">
                                <option value="fadeInUp"    <?php selected($anim,'fadeInUp');?>>↑ Знизу вгору</option>
                                <option value="fadeInDown"  <?php selected($anim,'fadeInDown');?>>↓ Зверху вниз</option>
                                <option value="fadeInLeft"  <?php selected($anim,'fadeInLeft');?>>← Зліва</option>
                                <option value="fadeInRight" <?php selected($anim,'fadeInRight');?>>→ Справа</option>
                                <option value="zoomIn"      <?php selected($anim,'zoomIn');?>>⊕ Зум</option>
                                <option value="none"        <?php selected($anim,'none');?>>— Без анімації</option>
                            </select>
                        </div>

                        <!-- NEW: Text alignment -->
                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">📐 Розташування тексту</label><br>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-top:5px;">
                                <?php
                                $aligns = [
                                    'center'       => ['⬛ Центр',         'center center'],
                                    'left'         => ['⬅ Ліво (центр)',   'left center'],
                                    'right'        => ['➡ Право (центр)',  'right center'],
                                    'top-left'     => ['↖ Ліво верх',      'left top'],
                                    'top-center'   => ['⬆ Центр верх',     'center top'],
                                    'bottom-left'  => ['↙ Ліво низ',       'left bottom'],
                                    'bottom-center'=> ['⬇ Центр низ',      'center bottom'],
                                    'bottom-right' => ['↘ Право низ',      'right bottom'],
                                ];
                                foreach($aligns as $val => [$label, $hint]):?>
                                <label style="display:flex;align-items:center;gap:5px;font-size:12px;cursor:pointer;background:#f5f5f5;border:1px solid #ddd;border-radius:4px;padding:4px 6px;<?php echo $talign===$val?'border-color:#667eea;background:#eef0fd;':'';?>">
                                    <input type="radio" name="slides[<?php echo $ix;?>][text_align]" value="<?php echo $val;?>" <?php checked($talign,$val);?> style="margin:0;">
                                    <?php echo $label;?>
                                </label>
                                <?php endforeach;?>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: Appearance -->
                    <div>
                        <h4 style="margin:0 0 10px;color:#444;font-size:13px;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #667eea;padding-bottom:5px;">🎨 Зовнішній вигляд</h4>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Фонове зображення</label>
                            <div style="display:flex;gap:6px;margin-top:3px;">
                                <input type="text" name="slides[<?php echo $ix;?>][bg_image]" value="<?php echo $bgimg;?>"
                                       class="widefat ssp-bg-image-url" placeholder="URL зображення">
                                <button type="button" class="button js-upload-img" style="white-space:nowrap;padding:0 8px;">📁</button>
                            </div>
                            <div class="ssp-img-preview" style="margin-top:5px;">
                                <?php if($bgimg):?><img src="<?php echo esc_attr($bgimg);?>" style="max-width:100%;max-height:65px;border-radius:4px;object-fit:cover;"><?php endif;?>
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:9px;">
                            <?php foreach([
                                ['bg_color',       'Колір фону',       $bgcol,  'js-c-bg'],
                                ['text_color',     'Колір тексту',     $tcol,   'js-c-text'],
                                ['btn_bg_color',   'Фон кнопки',       $btnbg,  'js-c-btn-bg'],
                                ['btn_text_color', 'Текст кнопки',     $btntc,  'js-c-btn-tc'],
                            ] as [$fname,$flabel,$fval,$fcls]):?>
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#555;display:block;"><?php echo $flabel;?></label>
                                <input type="color" name="slides[<?php echo $ix;?>][<?php echo $fname;?>]"
                                       value="<?php echo $fval;?>"
                                       class="<?php echo $fcls;?>"
                                       style="width:100%;height:34px;margin-top:3px;border:1px solid #ddd;border-radius:4px;cursor:pointer;padding:1px;">
                            </div>
                            <?php endforeach;?>
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">Колір накладки</label>
                            <input type="color" name="slides[<?php echo $ix;?>][overlay_color]" value="<?php echo $ovcol;?>"
                                   class="js-c-overlay" style="width:100%;height:34px;margin-top:3px;border:1px solid #ddd;border-radius:4px;cursor:pointer;padding:1px;">
                        </div>

                        <div style="margin-bottom:9px;">
                            <label style="font-size:12px;font-weight:600;color:#555;">
                                Прозорість накладки: <span class="js-op-val"><?php echo $ovop;?></span>
                            </label>
                            <input type="range" name="slides[<?php echo $ix;?>][overlay_opacity]"
                                   value="<?php echo $ovop;?>" min="0" max="1" step="0.05"
                                   class="widefat js-opacity" style="margin-top:3px;">
                        </div>

                        <!-- Static preview (JS updates colors/text, never appends) -->
                        <?php
                        $align_css = [
                            'center'        => 'align-items:center;justify-content:center;text-align:center;',
                            'left'          => 'align-items:center;justify-content:flex-start;text-align:left;',
                            'right'         => 'align-items:center;justify-content:flex-end;text-align:right;',
                            'top-left'      => 'align-items:flex-start;justify-content:flex-start;text-align:left;padding:8px;',
                            'top-center'    => 'align-items:flex-start;justify-content:center;text-align:center;padding-top:8px;',
                            'bottom-left'   => 'align-items:flex-end;justify-content:flex-start;text-align:left;padding:8px;',
                            'bottom-center' => 'align-items:flex-end;justify-content:center;text-align:center;padding-bottom:8px;',
                            'bottom-right'  => 'align-items:flex-end;justify-content:flex-end;text-align:right;padding:8px;',
                        ];
                        $cur_align_css = $align_css[$talign] ?? $align_css['center'];
                        ?>
                        <div class="ssp-preview-box"
                             style="border-radius:6px;overflow:hidden;height:78px;position:relative;display:flex;<?php echo $cur_align_css;?>background-color:<?php echo esc_attr($bgcol);?>;<?php echo $bgimg?"background-image:url('".esc_attr($bgimg)."');background-size:cover;background-position:center;":'';?>">
                            <div class="js-prev-overlay" style="position:absolute;inset:0;background:<?php echo esc_attr($ovcol);?>;opacity:<?php echo $ovop;?>;pointer-events:none;"></div>
                            <div style="position:relative;z-index:2;">
                                <div class="js-prev-title" style="color:<?php echo esc_attr($tcol);?>;font-weight:bold;font-size:11px;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px;"><?php echo $title?:'Попередній перегляд';?></div>
                                <div class="js-prev-btn" style="background:<?php echo esc_attr($btnbg);?>;color:<?php echo esc_attr($btntc);?>;padding:1px 6px;border-radius:2px;font-size:9px;margin-top:3px;display:<?php echo $btxt?'inline-block':'none';?>;"><?php echo esc_html($btxt);?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top:12px;text-align:right;border-top:1px solid #f0f0f0;padding-top:10px;">
                    <button type="button" class="button js-remove-slide" style="color:#dc3232;border-color:#dc3232;">🗑 Видалити слайд</button>
                </div>
            </div>
        </div>
        <?php
    }
}

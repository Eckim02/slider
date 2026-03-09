<?php if ( ! defined( 'ABSPATH' ) ) exit;
// Variables available: $post, $slides, $settings
$saved   = isset($_GET['saved']);
$created = isset($_GET['created']);
?>
<div class="wrap">

<?php if ($saved || $created): ?>
<div class="notice notice-success is-dismissible" style="display:flex;align-items:center;gap:12px;padding:12px 18px;">
    <strong><?php echo $created ? '✅ Слайдер створено!' : '✅ Збережено!'; ?></strong>
    Шорткод: <code>[smart_slider id="<?php echo esc_attr($post->ID); ?>"]</code>
    <button type="button" class="button js-copy" data-copy='[smart_slider id="<?php echo esc_attr($post->ID); ?>"]'>📋 Копіювати</button>
</div>
<?php endif; ?>

<p style="margin-bottom:12px;">
    <a href="<?php echo esc_url(admin_url('admin.php?page=ssp-sliders')); ?>" style="text-decoration:none;">← Всі слайдери</a>
</p>

<!-- ═══ MAIN SAVE FORM ═══ -->
<form method="post" id="ssp-edit-form">
    <?php wp_nonce_field('ssp_save_slider','ssp_nonce'); ?>
    <input type="hidden" name="ssp_action"  value="save">
    <input type="hidden" name="slider_id"   value="<?php echo esc_attr($post->ID); ?>">

    <!-- Header bar -->
    <div style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;padding:16px 24px;border-radius:10px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 4px 16px rgba(102,126,234,.3);">
        <div style="display:flex;align-items:center;gap:14px;flex:1;">
            <span style="font-size:22px;">🎞</span>
            <input type="text" name="slider_title" value="<?php echo esc_attr($post->post_title); ?>"
                   style="background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.4);color:#fff;font-size:18px;font-weight:700;padding:6px 12px;border-radius:6px;flex:1;max-width:400px;"
                   placeholder="Назва слайдера">
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <code style="background:rgba(0,0,0,.25);color:#fff;padding:4px 10px;border-radius:4px;font-size:13px;">[smart_slider id="<?php echo esc_attr($post->ID); ?>"]</code>
            <button type="button" class="button js-copy"
                    data-copy='[smart_slider id="<?php echo esc_attr($post->ID); ?>"]'
                    style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.4);">📋</button>
            <button type="submit" class="button" style="background:#fff;color:#667eea;border:none;font-weight:700;padding:8px 20px;font-size:14px;border-radius:6px;">
                💾 Зберегти
            </button>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;">

        <!-- ── Slides column ── -->
        <div style="background:#fff;border-radius:10px;border:1px solid #e0e0e0;padding:20px 24px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <h2 style="margin:0;font-size:17px;">🖼 Слайди</h2>
                <button type="button" id="js-add-slide" class="button button-primary">➕ Додати слайд</button>
            </div>

            <div id="ssp-slides-list">
                <?php if(empty($slides)): ?>
                    <p id="ssp-no-slides-msg" style="color:#888;text-align:center;padding:30px 0;">
                        Слайдів ще немає. Натисніть «Додати слайд».
                    </p>
                <?php endif; ?>
                <?php foreach($slides as $i => $slide):
                    SSP_Metaboxes::render_slide_panel($slide, $i);
                endforeach; ?>
            </div>
        </div>

        <!-- ── Sidebar ── -->
        <div style="position:sticky;top:32px;">

            <!-- Settings -->
            <div style="background:#fff;border-radius:10px;border:1px solid #e0e0e0;padding:20px 24px;margin-bottom:16px;">
                <h3 style="margin:0 0 16px;font-size:15px;border-bottom:2px solid #667eea;padding-bottom:8px;">⚙️ Налаштування</h3>
                <?php $s = $settings; ?>

                <div style="margin-bottom:12px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">⏱ Час показу (мс)</label>
                    <input type="number" name="ssp_autoplay_speed" value="<?php echo esc_attr($s['autoplay_speed']); ?>" min="500" max="30000" step="100" class="widefat">
                </div>
                <div style="margin-bottom:12px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">🎬 Швидкість переходу (мс)</label>
                    <input type="number" name="ssp_transition_speed" value="<?php echo esc_attr($s['transition_speed']); ?>" min="100" max="3000" step="100" class="widefat">
                </div>
                <div style="margin-bottom:12px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">🔁 Тип переходу</label>
                    <select name="ssp_transition_type" class="widefat">
                        <option value="slide" <?php selected($s['transition_type'],'slide');?>>Слайд</option>
                        <option value="fade"  <?php selected($s['transition_type'],'fade');?>>Затухання</option>
                        <option value="zoom"  <?php selected($s['transition_type'],'zoom');?>>Зум</option>
                    </select>
                </div>
                <div style="margin-bottom:12px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">📐 Висота</label>
                    <select name="ssp_height" class="widefat" id="ssp-height-sel">
                        <option value="400px" <?php selected($s['height'],'400px');?>>400px</option>
                        <option value="500px" <?php selected($s['height'],'500px');?>>500px</option>
                        <option value="600px" <?php selected($s['height'],'600px');?>>600px</option>
                        <option value="100vh" <?php selected($s['height'],'100vh');?>>100vh</option>
                        <option value="custom"<?php selected($s['height'],'custom');?>>Своя...</option>
                    </select>
                    <input type="text" name="ssp_height_custom" id="ssp-height-custom"
                           value="<?php echo esc_attr($s['height_custom']); ?>"
                           placeholder="напр. 70vh або 450px" class="widefat"
                           style="margin-top:6px;<?php echo $s['height']!=='custom'?'display:none;':'';?>">
                </div>

                <div style="background:#f8f8f8;border-radius:8px;padding:10px;display:flex;flex-direction:column;gap:8px;">
                    <?php foreach([
                        ['ssp_autoplay',       $s['autoplay'],       '▶️ Автоплей'],
                        ['ssp_show_arrows',    $s['show_arrows'],    '↔️ Стрілки'],
                        ['ssp_show_dots',      $s['show_dots'],      '⚫ Точки'],
                        ['ssp_pause_on_hover', $s['pause_on_hover'], '⏸ Пауза при наведенні'],
                        ['ssp_random_order',   $s['random_order'],   '🔀 Довільний порядок'],
                    ] as [$fn,$fv,$fl]): ?>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;">
                        <input type="checkbox" name="<?php echo $fn;?>" value="1" <?php checked($fv,1);?>>
                        <strong><?php echo $fl;?></strong>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Action buttons -->
            <div style="background:#fff;border-radius:10px;border:1px solid #e0e0e0;padding:16px 20px;display:flex;flex-direction:column;gap:8px;">
                <button type="submit" class="button button-primary widefat" style="padding:10px;font-size:14px;">💾 Зберегти зміни</button>
                <button type="button" id="js-btn-duplicate" class="button widefat" style="padding:8px;">📄 Дублювати слайдер</button>
                <a href="<?php echo esc_url(SSP_Post_Type::delete_url($post->ID)); ?>"
                   onclick="return confirm('Видалити слайдер та всі слайди? Незворотньо.');"
                   class="button widefat" style="color:#dc3232;border-color:#dc3232;padding:8px;text-align:center;">
                    🗑 Видалити слайдер
                </a>
            </div>
        </div>
    </div>
</form>

<!-- Duplicate form — outside main form -->
<form method="post" id="ssp-dup-form" style="display:none;">
    <?php wp_nonce_field('ssp_duplicate_slider','ssp_nonce'); ?>
    <input type="hidden" name="ssp_action" value="duplicate">
    <input type="hidden" name="slider_id"  value="<?php echo esc_attr($post->ID); ?>">
</form>

<!-- Slide HTML template (outside any form) -->
<template id="ssp-tpl">
<?php SSP_Metaboxes::render_slide_panel(null, '__IDX__'); ?>
</template>

</div><!-- .wrap -->

<script>
/* ── Smart Slider edit page JS ──────────────────────────────────────
   No external admin.js logic runs here — this file is the only JS.
   ──────────────────────────────────────────────────────────────────*/
(function($){
    var NEXT = <?php echo (int)count($slides); ?>;  // next index for new slides

    /* ── Helpers ─────────────────────────────── */
    function noMsg(){ $('#ssp-no-slides-msg').toggle($('#ssp-slides-list .ssp-slide-item').length===0); }

    function reindex(){
        $('#ssp-slides-list .ssp-slide-item').each(function(i){
            $(this).find('[name^="slides["]').each(function(){
                $(this).attr('name', $(this).attr('name').replace(/^slides\[\d+\]/, 'slides['+i+']'));
            });
            $(this).find('.ssp-order-input').val(i);
            var t=$(this).find('.ssp-title-input').val();
            $(this).find('.ssp-slide-title-preview').text('📷 Слайд '+(i+1)+(t?': '+t:''));
        });
    }

    /* ── Add slide ───────────────────────────── */
    function addSlide(){
        var html = document.getElementById('ssp-tpl').innerHTML
                     .replace(/__IDX__/g, String(NEXT));
        var $item = $(html);
        $('#ssp-no-slides-msg').hide();
        $item.hide().appendTo('#ssp-slides-list').slideDown(200, function(){
            $('html,body').animate({scrollTop:$item.offset().top-80},250);
        });
        $item.find('.ssp-slide-title-preview').text('📷 Слайд '+(NEXT+1));
        NEXT++;
        bindSlide($item);
    }

    // ONE binding — direct, not delegated
    document.getElementById('js-add-slide').addEventListener('click', addSlide);

    /* ── Remove slide ────────────────────────── */
    $(document).on('click','.js-remove-slide',function(){
        if(!confirm('Видалити цей слайд?')) return;
        $(this).closest('.ssp-slide-item').slideUp(180,function(){$(this).remove();reindex();noMsg();});
    });

    /* ── Sortable ────────────────────────────── */
    $('#ssp-slides-list').sortable({handle:'.ssp-drag-handle',placeholder:'ssp-slide-placeholder',axis:'y',tolerance:'pointer',stop:reindex});

    /* ── Collapse/expand ─────────────────────── */
    $(document).on('click','.ssp-slide-header',function(e){
        if($(e.target).closest('.ssp-drag-handle').length) return;
        var $w=$(this).closest('.ssp-slide-item');
        $w.toggleClass('is-collapsed');
        $(this).find('.ssp-toggle-slide').text($w.hasClass('is-collapsed')?'▶':'▼');
    });

    /* ── Per-slide bindings ──────────────────── */
    function bindSlide($w){
        // Media upload
        $w.find('.js-upload-img').on('click',function(){
            var $inp=$(this).siblings('.ssp-bg-image-url');
            var $prev=$(this).closest('div').find('.ssp-img-preview');
            var frame=wp.media({title:'Вибрати зображення',button:{text:'Використати'},multiple:false,library:{type:'image'}});
            frame.on('select',function(){
                var a=frame.state().get('selection').first().toJSON();
                $inp.val(a.url);
                $prev.html('<img src="'+a.url+'" style="max-width:100%;max-height:70px;border-radius:4px;object-fit:cover;">');
                preview($w);
            });
            frame.open();
        });

        // Opacity label
        $w.find('.js-opacity').on('input',function(){
            $(this).closest('label').find('.js-op-val').text(parseFloat($(this).val()).toFixed(2));
            preview($w);
        });

        // Title → header label + preview
        $w.find('.ssp-title-input').on('input',function(){
            var i=$('#ssp-slides-list .ssp-slide-item').index($w)+1;
            $w.find('.ssp-slide-title-preview').text('📷 Слайд '+i+($(this).val()?': '+$(this).val():''));
            preview($w);
        });

        // Colors → preview
        $w.find('input[type="color"]').on('input',function(){ preview($w); });

        // Btn text → preview
        $w.find('.js-btn-txt').on('input',function(){ preview($w); });
    }

    /* ── Live preview ────────────────────────── */
    function preview($w){
        var bg   =$w.find('.js-c-bg').val()||'#1a1a2e';
        var tc   =$w.find('.js-c-text').val()||'#fff';
        var bBg  =$w.find('.js-c-btn-bg').val()||'#e94560';
        var bTc  =$w.find('.js-c-btn-tc').val()||'#fff';
        var oc   =$w.find('.js-c-overlay').val()||'#000';
        var op   =parseFloat($w.find('.js-opacity').val())||0.4;
        var img  =$w.find('.ssp-bg-image-url').val();
        var ttl  =$w.find('.ssp-title-input').val()||'Попередній перегляд';
        var btn  =$w.find('.js-btn-txt').val();

        var $box=$w.find('.ssp-preview-box');
        $box.css({'background-color':bg,'background-image':img?'url('+img+')':'none','background-size':'cover','background-position':'center'});
        $w.find('.js-prev-overlay').css({background:oc,opacity:op});
        $w.find('.js-prev-title').css('color',tc).text(ttl);
        var $b=$w.find('.js-prev-btn');
        if(btn){$b.css({background:bBg,color:bTc}).text(btn).show();}
        else{$b.hide();}
    }

    /* ── Init existing slides ────────────────── */
    $('#ssp-slides-list .ssp-slide-item').each(function(){ bindSlide($(this)); });

    /* ── Duplicate ───────────────────────────── */
    document.getElementById('js-btn-duplicate').addEventListener('click',function(){
        if(confirm('Дублювати цей слайдер разом із усіма слайдами?'))
            document.getElementById('ssp-dup-form').submit();
    });

    /* ── Height custom toggle ────────────────── */
    $('#ssp-height-sel').on('change',function(){
        $('#ssp-height-custom').toggle($(this).val()==='custom');
    });

    /* ── Copy shortcode / any .js-copy button ── */
    $(document).on('click','.js-copy',function(){
        var txt=$(this).data('copy')||'';
        if(!txt) return;
        (navigator.clipboard
            ? navigator.clipboard.writeText(txt)
            : new Promise(function(res){
                var el=document.createElement('textarea');
                el.value=txt;document.body.appendChild(el);el.select();
                document.execCommand('copy');document.body.removeChild(el);res();
              })
        ).then(function(){
            var $b=$(this);
        }.bind(this)).catch(function(){});
        // feedback regardless
        var $b=$(this), orig=$b.text();
        $b.text('✅ Скопійовано!');
        setTimeout(function(){$b.text(orig);},2000);
    });

    noMsg();
})(jQuery);
</script>

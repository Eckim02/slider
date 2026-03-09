<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap ssp-list-wrapper">

    <?php if(isset($_GET['deleted'])): ?>
        <div class="notice notice-success is-dismissible"><p>✅ Слайдер видалено.</p></div>
    <?php endif; ?>

    <div class="ssp-admin-header">
        <div>
            <h1>🎞 Smart Slider Pro</h1>
            <p>Управління всіма слайдерами вашого сайту</p>
        </div>
        <a href="<?php echo esc_url(admin_url('admin.php?page=ssp-add-slider')); ?>"
           class="button button-primary" style="font-size:15px;padding:8px 20px;height:auto;background:#fff;color:#667eea;border-color:#fff;font-weight:700;">
            ➕ Новий слайдер
        </a>
    </div>

    <?php if(empty($sliders)): ?>
        <div style="text-align:center;padding:60px 20px;background:#fff;border-radius:10px;border:2px dashed #ddd;">
            <div style="font-size:56px;margin-bottom:16px;">🖼</div>
            <h2 style="color:#444;">Слайдерів ще немає</h2>
            <p style="color:#888;margin-bottom:24px;">Створіть перший слайдер і вставте його на сторінку за допомогою шорткоду.</p>
            <a href="<?php echo esc_url(admin_url('admin.php?page=ssp-add-slider')); ?>"
               class="button button-primary" style="font-size:15px;padding:10px 28px;height:auto;">➕ Створити перший слайдер</a>
        </div>
    <?php else: ?>
        <div class="ssp-slider-grid">
        <?php foreach($sliders as $slider):
            global $wpdb;
            $table     = $wpdb->prefix.'ssp_slides';
            $count     = (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE slider_id=%d",$slider->ID));
            $settings  = SSP_Metaboxes::get_settings($slider->ID);
            $shortcode = '[smart_slider id="'.$slider->ID.'"]';
            $edit_url  = SSP_Post_Type::edit_url($slider->ID);
            $del_url   = SSP_Post_Type::delete_url($slider->ID);
        ?>
        <div class="ssp-slider-card">
            <div class="ssp-card-header">
                <h3><?php echo esc_html($slider->post_title); ?></h3>
                <div style="opacity:.75;font-size:12px;margin-top:4px;">ID: <?php echo esc_html($slider->ID); ?></div>
            </div>
            <div class="ssp-card-body">
                <div class="ssp-card-meta">
                    <span>🖼 <?php echo $count; ?> слайд(ів)</span>
                    <span>⏱ <?php echo intval($settings['autoplay_speed'])/1000; ?>с</span>
                    <span><?php echo $settings['autoplay']?'▶️ Авто':'⏸ Ручне'; ?></span>
                </div>
                <div class="ssp-card-shortcode"><?php echo esc_html($shortcode); ?></div>
                <div class="ssp-card-actions">
                    <a href="<?php echo esc_url($edit_url); ?>" class="button button-primary button-small">✏️ Редагувати</a>
                    <button type="button" class="button button-small ssp-copy-btn" data-text="<?php echo esc_attr($shortcode); ?>">📋 Копіювати</button>
                    <a href="<?php echo esc_url($del_url); ?>"
                       onclick="return confirm('Видалити «<?php echo esc_js($slider->post_title); ?>»? Це незворотно.');"
                       class="button button-small" style="color:#dc3232;border-color:#dc3232;">🗑 Видалити</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>

        <div style="margin-top:32px;background:#fff;border-radius:10px;padding:20px 24px;border:1px solid #e0e0e0;">
            <h3 style="margin:0 0 8px;">📖 Як використовувати</h3>
            <p style="color:#555;margin:0;">Вставте шорткод <code>[smart_slider id="ID"]</code> у будь-який пост, сторінку або текстовий віджет.</p>
        </div>
    <?php endif; ?>
</div>

<script>
jQuery(function($){
    $(document).on('click','.ssp-copy-btn',function(){
        var t=$(this).data('text');
        navigator.clipboard?navigator.clipboard.writeText(t):void(function(){var e=document.createElement('textarea');e.value=t;document.body.appendChild(e);e.select();document.execCommand('copy');document.body.removeChild(e);})();
        var $b=$(this),o=$b.text();$b.text('✅ Скопійовано!');setTimeout(function(){$b.text(o);},2000);
    });
});
</script>

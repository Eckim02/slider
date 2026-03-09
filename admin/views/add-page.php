<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap">
    <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.10);overflow:hidden;">
        <div style="background:linear-gradient(135deg,#667eea,#764ba2);padding:28px 32px;color:#fff;">
            <h1 style="margin:0;font-size:22px;color:#fff;">➕ Новий слайдер</h1>
            <p style="margin:6px 0 0;opacity:.85;font-size:14px;">Введіть назву — потім налаштуєте слайди</p>
        </div>
        <div style="padding:32px;">
            <form method="post">
                <?php wp_nonce_field( 'ssp_create_slider', 'ssp_nonce' ); ?>
                <input type="hidden" name="ssp_action" value="create">
                <label style="display:block;margin-bottom:8px;font-weight:600;font-size:15px;">Назва слайдера</label>
                <input type="text" name="slider_title" class="widefat" autofocus
                       placeholder="напр. Головна сторінка — Головний банер"
                       style="font-size:15px;padding:10px 14px;height:auto;border-radius:6px;">
                <p style="color:#888;font-size:13px;margin:8px 0 24px;">Назва видна лише в адмінпанелі.</p>
                <input type="submit" class="button button-primary"
                       value="Створити та перейти до редагування →"
                       style="font-size:15px;padding:10px 24px;height:auto;border-radius:6px;">
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=ssp-sliders' ) ); ?>"
                   class="button" style="margin-left:10px;padding:10px 18px;height:auto;font-size:15px;border-radius:6px;">Скасувати</a>
            </form>
        </div>
    </div>
</div>

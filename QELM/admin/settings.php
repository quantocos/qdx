<?php

// SPDX-FileCopyrightText: 2026 QHIPL <dev@mcp.quantocos.com>
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to access this page.', 'qelm'));
}

$tiers = [
    'primitives'  => 'Primitives',
    'layout'      => 'Layout',
    'navigation'  => 'Navigation',
    'marketing'   => 'Marketing',
    'data'        => 'Data',
    'media'       => 'Media',
    'motion'      => 'Motion',
    'immersive'   => '3D & Immersive',
    'forms'       => 'Forms',
];

$disabled = QELM_Loader::get_disabled_widgets();

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('qelm_settings_save')) {
    $new_disabled = isset($_POST['disabled_widgets']) && is_array($_POST['disabled_widgets'])
        ? array_map('sanitize_text_field', $_POST['disabled_widgets'])
        : [];

    update_option('qelm_disabled_widgets', $new_disabled);
    $disabled = array_flip($new_disabled);

    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Settings saved.', 'qelm') . '</p></div>';
}
?>

<div class="wrap qelm-settings-wrap">
    <h1>QELM Settings</h1>

    <form method="post">
        <?php wp_nonce_field('qelm_settings_save'); ?>

        <?php foreach ($tiers as $tier_slug => $tier_name) : ?>
            <?php
            $dir = QELM_WIDGETS_PATH . $tier_slug . '/';
            $files = is_dir($dir) ? glob($dir . '*.php') : [];
            if ($files === false || $files === []) {
                continue;
            }
            ?>
            <div class="qelm-tier-group">
                <h2><?php echo esc_html($tier_name); ?></h2>

                <?php foreach ($files as $file) :
                    $widget_id = basename($file, '.php');
                    $is_disabled = isset($disabled[$widget_id]);
                ?>
                    <div class="qelm-widget-toggle">
                        <label for="widget-<?php echo esc_attr($widget_id); ?>">
                            <?php echo esc_html(str_replace('-', ' ', $widget_id)); ?>
                        </label>
                        <input
                            type="checkbox"
                            name="disabled_widgets[]"
                            value="<?php echo esc_attr($widget_id); ?>"
                            id="widget-<?php echo esc_attr($widget_id); ?>"
                            <?php checked($is_disabled); ?>
                        />
                        <span class="qelm-toggle-label">
                            <?php echo $is_disabled ? esc_html__('Disabled', 'qelm') : esc_html__('Active', 'qelm'); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <p class="submit">
            <button type="submit" class="button button-primary">
                <?php esc_html_e('Save Settings', 'qelm'); ?>
            </button>
        </p>
    </form>
</div>
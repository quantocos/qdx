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

$defaults = QELM_Tokens::get_default_tokens();
$saved = QELM_Tokens::get_client_overrides();
$all_tokens = array_merge($defaults, $saved);

// Group tokens for display
$groups = [
    'Brand'       => array_filter($all_tokens, fn($k) => str_starts_with($k, '--qelm-brand-'), ARRAY_FILTER_USE_KEY),
    'Surface'     => array_filter($all_tokens, fn($k) => str_contains($k, 'surface') || str_contains($k, '-bg') || str_contains($k, 'border'), ARRAY_FILTER_USE_KEY),
    'Typography'   => array_filter($all_tokens, fn($k) => str_starts_with($k, '--qelm-text') || str_starts_with($k, '--qelm-font'), ARRAY_FILTER_USE_KEY),
    'Spacing'      => array_filter($all_tokens, fn($k) => str_starts_with($k, '--qelm-space') || str_starts_with($k, '--qelm-section'), ARRAY_FILTER_USE_KEY),
    'Radius'       => array_filter($all_tokens, fn($k) => str_starts_with($k, '--qelm-radius'), ARRAY_FILTER_USE_KEY),
    'Shadow'       => array_filter($all_tokens, fn($k) => str_starts_with($k, '--qelm-shadow'), ARRAY_FILTER_USE_KEY),
    'Motion'       => array_filter($all_tokens, fn($k) => str_starts_with($k, '--qelm-dur') || str_starts_with($k, '--qelm-ease'), ARRAY_FILTER_USE_KEY),
    'Glass'        => array_filter($all_tokens, fn($k) => str_starts_with($k, '--qelm-glass'), ARRAY_FILTER_USE_KEY),
];

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('qelm_tokens_save')) {
    $overrides = [];
    $posted = $_POST['tokens'] ?? [];
    if (is_array($posted)) {
        foreach ($posted as $token => $value) {
            $token = sanitize_text_field($token);
            $value = sanitize_text_field($value);
            if (str_starts_with($token, '--qelm-') && $value !== '') {
                $overrides[$token] = $value;
            }
        }
    }
    QELM_Tokens::save_client_overrides($overrides);
    $saved = $overrides;
    $all_tokens = array_merge($defaults, $saved);

    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Tokens saved. Clear Elementor cache to see changes.', 'qelm') . '</p></div>';
}
?>

<div class="wrap qelm-settings-wrap">
    <h1>QELM Token Editor</h1>
    <p>Override design tokens per client. Changes are injected as CSS custom properties.</p>

    <form method="post">
        <?php wp_nonce_field('qelm_tokens_save'); ?>

        <?php foreach ($groups as $group_name => $tokens) : ?>
            <div class="qelm-tier-group">
                <h2><?php echo esc_html($group_name); ?></h2>

                <?php foreach ($tokens as $token => $default_value) :
                    $current = $saved[$token] ?? $default_value;
                ?>
                    <div class="qelm-widget-toggle">
                        <label for="token-<?php echo esc_attr(substr($token, 2)); ?>">
                            <code><?php echo esc_html($token); ?></code>
                        </label>
                        <input
                            type="text"
                            name="tokens[<?php echo esc_attr($token); ?>]"
                            value="<?php echo esc_attr($current); ?>"
                            id="token-<?php echo esc_attr(substr($token, 2)); ?>"
                            placeholder="<?php echo esc_attr($default_value); ?>"
                            style="max-width: 300px;"
                        />
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <p class="submit">
            <button type="submit" class="button button-primary">
                <?php esc_html_e('Save Tokens', 'qelm'); ?>
            </button>
        </p>
    </form>
</div>
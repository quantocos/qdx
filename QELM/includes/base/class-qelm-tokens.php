<?php

// SPDX-FileCopyrightText: 2026 QHIPL <dev@mcp.quantocos.com>
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

class QELM_Tokens
{
    private static ?array $client_overrides = null;

    public static function init(): void
    {
        add_action('wp_enqueue_scripts', [self::class, 'inject_client_tokens'], 20);
        add_action('elementor/editor/after_enqueue_scripts', [self::class, 'inject_client_tokens'], 20);
    }

    public static function inject_client_tokens(): void
    {
        $overrides = self::get_client_overrides();

        if ($overrides === []) {
            return;
        }

        $css = ':root {' . "\n";
        foreach ($overrides as $token => $value) {
            $css .= esc_attr($token) . ': ' . esc_attr($value) . ";\n";
        }
        $css .= "}\n";

        wp_add_inline_style('qelm-tokens', $css);
    }

    public static function get_client_overrides(): array
    {
        if (self::$client_overrides !== null) {
            return self::$client_overrides;
        }

        $saved = get_option('qelm_token_overrides', []);
        if (!is_array($saved)) {
            self::$client_overrides = [];
            return self::$client_overrides;
        }

        $valid_prefixes = ['--qelm-brand-', '--qelm-bg', '--qelm-surface', '--qelm-border', '--qelm-text', '--qelm-font-', '--qelm-clr-'];

        $overrides = [];
        foreach ($saved as $token => $value) {
            $token = sanitize_text_field($token);
            $value = sanitize_text_field($value);

            if (!str_starts_with($token, '--qelm-')) {
                continue;
            }

            $overrides[$token] = $value;
        }

        self::$client_overrides = $overrides;
        return self::$client_overrides;
    }

    public static function save_client_overrides(array $overrides): bool
    {
        $clean = [];
        foreach ($overrides as $token => $value) {
            $token = sanitize_text_field($token);
            $value = sanitize_text_field($value);

            if (!str_starts_with($token, '--qelm-')) {
                continue;
            }

            $clean[$token] = $value;
        }

        return update_option('qelm_token_overrides', $clean);
    }

    public static function get_default_tokens(): array
    {
        return [
            '--qelm-brand-primary'      => '#6c63ff',
            '--qelm-brand-secondary'    => '#f093fb',
            '--qelm-brand-accent'       => '#43e97b',
            '--qelm-bg'                 => '#0a0a0a',
            '--qelm-surface'            => '#111118',
            '--qelm-surface-2'          => '#1a1a24',
            '--qelm-border'             => 'rgba(255,255,255,0.08)',
            '--qelm-border-hover'       => 'rgba(255,255,255,0.16)',
            '--qelm-text'               => '#f5f5f5',
            '--qelm-text-muted'         => '#888899',
            '--qelm-text-inverse'       => '#0a0a0a',
            '--qelm-font-display'       => "'Inter', sans-serif",
            '--qelm-font-body'          => "'Inter', sans-serif",
            '--qelm-font-mono'          => "'JetBrains Mono', monospace",
        ];
    }
}
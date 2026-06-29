<?php

// SPDX-FileCopyrightText: 2026 QHIPL <dev@mcp.quantocos.com>
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

class QELM_Icons
{
    private static array $icon_sets = [
        'lucide' => 'Lucide',
    ];

    public static function init(): void
    {
        add_filter('elementor/icons_manager/add_icon_sets', [self::class, 'register_icon_sets']);
        add_action('elementor/editor/after_enqueue_scripts', [self::class, 'enqueue_editor_icons']);
    }

    public static function register_icon_sets(array $sets): array
    {
        foreach (self::$icon_sets as $slug => $name) {
            $svg_path = QELM_ASSETS_PATH . 'icons/' . $slug . '/' . $slug . '.svg';

            if (!file_exists($svg_path)) {
                continue;
            }

            $sets['qelm-' . $slug] = [
                'name'             => 'QELM — ' . $name,
                'label'            => 'QELM — ' . $name,
                'url'              => QELM_ASSETS_URL . 'icons/' . $slug . '/' . $slug . '.svg',
                'fetch_json'       => true,
                'prefix'           => 'qelm-' . $slug . '-',
                'displayPrefix'    => '',
                'labelIcon'        => 'eicon-star',
                'ver'              => QELM_VERSION,
                'native'           => false,
            ];
        }

        return $sets;
    }

    public static function enqueue_editor_icons(): void
    {
        foreach (self::$icon_sets as $slug => $name) {
            $css_path = QELM_ASSETS_PATH . 'icons/' . $slug . '/style.css';
            if (file_exists($css_path)) {
                wp_enqueue_style(
                    'qelm-icons-' . $slug,
                    QELM_ASSETS_URL . 'icons/' . $slug . '/style.css',
                    [],
                    QELM_VERSION
                );
            }
        }
    }

    public static function get_icon_sets(): array
    {
        return self::$icon_sets;
    }
}
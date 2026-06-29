<?php

// SPDX-FileCopyrightText: 2026 QHIPL <dev@mcp.quantocos.com>
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

class QELM_Loader
{
    private static array $widget_dirs = [
        'primitives',
        'layout',
        'navigation',
        'marketing',
        'data',
        'media',
        'motion',
        'immersive',
        'forms',
    ];

    public static function init(): void
    {
        add_action('elementor/elements/categories_registered', [self::class, 'register_categories']);
        add_action('elementor/widgets_register', [self::class, 'register_widgets']);
        add_action('wp_enqueue_scripts', [self::class, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [self::class, 'enqueue_admin_assets']);
        add_action('elementor/editor/after_enqueue_scripts', [self::class, 'enqueue_editor_assets']);
        add_action('admin_menu', [self::class, 'register_admin_pages']);

        require_once QELM_PATH . 'includes/base/class-qelm-assets.php';
        require_once QELM_PATH . 'includes/base/class-qelm-tokens.php';
        require_once QELM_PATH . 'includes/base/class-qelm-icons.php';

        QELM_Assets::init();
        QELM_Tokens::init();
        QELM_Icons::init();
    }

    public static function register_categories($manager): void
    {
        $categories = [
            'qelm-primitives'  => ['title' => 'QELM — Primitives',   'icon' => 'fa fa-circle'],
            'qelm-layout'      => ['title' => 'QELM — Layout',       'icon' => 'fa fa-th'],
            'qelm-navigation'  => ['title' => 'QELM — Navigation',   'icon' => 'fa fa-bars'],
            'qelm-marketing'   => ['title' => 'QELM — Marketing',    'icon' => 'fa fa-bullhorn'],
            'qelm-data'        => ['title' => 'QELM — Data',         'icon' => 'fa fa-chart-bar'],
            'qelm-media'       => ['title' => 'QELM — Media',        'icon' => 'fa fa-image'],
            'qelm-motion'      => ['title' => 'QELM — Motion',       'icon' => 'fa fa-magic'],
            'qelm-immersive'   => ['title' => 'QELM — 3D & Immersive','icon' => 'fa fa-cube'],
            'qelm-forms'       => ['title' => 'QELM — Forms',        'icon' => 'fa fa-wpforms'],
        ];

        foreach ($categories as $slug => $args) {
            $manager->add_category($slug, $args);
        }
    }

    public static function register_widgets($manager): void
    {
        $disabled = self::get_disabled_widgets();

        foreach (self::$widget_dirs as $dir) {
            $path = QELM_WIDGETS_PATH . $dir . '/';
            if (!is_dir($path)) {
                continue;
            }

            $files = glob($path . '*.php');
            if ($files === false) {
                continue;
            }

            foreach ($files as $file) {
                $widget_id = basename($file, '.php');
                if (isset($disabled[$widget_id])) {
                    continue;
                }

                require_once $file;

                $class_name = 'QELM_Widget_' . str_replace('-', '_',ucfirst($widget_id));
                if (!class_exists($class_name)) {
                    $parts = explode('-', $widget_id);
                    $class_name = 'QELM_Widget_' . implode('_', array_map('ucfirst', $parts));
                }

                if (class_exists($class_name)) {
                    $manager->register(new $class_name());
                }
            }
        }
    }

    public static function get_disabled_widgets(): array
    {
        $saved = get_option('qelm_disabled_widgets', []);
        if (!is_array($saved)) {
            return [];
        }
        return array_flip($saved);
    }

    public static function enqueue_frontend_assets(): void
    {
        wp_enqueue_style(
            'qelm-tokens',
            QELM_ASSETS_URL . 'css/qelm-tokens.css',
            [],
            QELM_VERSION
        );

        wp_enqueue_style(
            'qelm-base',
            QELM_ASSETS_URL . 'css/qelm-base.css',
            ['qelm-tokens'],
            QELM_VERSION
        );
    }

    public static function enqueue_admin_assets(string $hook): void
    {
        if (strpos($hook, 'qelm') === false) {
            return;
        }

        wp_enqueue_style(
            'qelm-admin',
            QELM_ASSETS_URL . 'css/admin.css',
            [],
            QELM_VERSION
        );
    }

    public static function enqueue_editor_assets(): void
    {
        wp_enqueue_style(
            'qelm-tokens',
            QELM_ASSETS_URL . 'css/qelm-tokens.css',
            [],
            QELM_VERSION
        );

        wp_enqueue_style(
            'qelm-base',
            QELM_ASSETS_URL . 'css/qelm-base.css',
            ['qelm-tokens'],
            QELM_VERSION
        );
    }

    public static function register_admin_pages(): void
    {
        add_submenu_page(
            'elementor',
            'QELM Settings',
            'QELM Settings',
            'manage_options',
            'qelm-settings',
            [self::class, 'render_settings_page']
        );
    }

    public static function render_settings_page(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        require_once QELM_PATH . 'admin/settings.php';
    }
}
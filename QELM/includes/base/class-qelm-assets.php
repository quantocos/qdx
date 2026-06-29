<?php

// SPDX-FileCopyrightText: 2026 QHIPL <dev@mcp.quantocos.com>
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

class QELM_Assets
{
    private static bool $gsap_registered = false;

    public static function init(): void
    {
        add_action('wp_enqueue_scripts', [self::class, 'register_assets'], 5);
        add_filter('elementor/frontend/before_enqueue_scripts', [self::class, 'maybe_enqueue_gsap']);
    }

    public static function register_assets(): void
    {
        wp_register_style(
            'qelm-tokens',
            QELM_ASSETS_URL . 'css/qelm-tokens.css',
            [],
            QELM_VERSION
        );

        wp_register_style(
            'qelm-base',
            QELM_ASSETS_URL . 'css/qelm-base.css',
            ['qelm-tokens'],
            QELM_VERSION
        );

        wp_register_script(
            'gsap',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
            [],
            '3.12.5',
            true
        );

        wp_register_script(
            'gsap-scroll-trigger',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
            ['gsap'],
            '3.12.5',
            true
        );

        wp_register_script(
            'gsap-flip',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/Flip.min.js',
            ['gsap'],
            '3.12.5',
            true
        );

        wp_register_script(
            'qelm-init',
            QELM_ASSETS_URL . 'js/qelm-gsap-init.js',
            ['gsap', 'gsap-scroll-trigger'],
            QELM_VERSION,
            true
        );

        wp_register_script(
            'chart-js',
            'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js',
            [],
            '4.4.0',
            true
        );
    }

    public static function maybe_enqueue_gsap(): void
    {
        if (self::$gsap_registered) {
            return;
        }

        if (self::page_has_motion_widgets()) {
            wp_enqueue_script('qelm-init');
            self::$gsap_registered = true;
        }
    }

    public static function enqueue_gsap(): void
    {
        if (self::$gsap_registered) {
            return;
        }

        wp_enqueue_script('qelm-init');
        self::$gsap_registered = true;
    }

    public static function enqueue_chart(): void
    {
        wp_enqueue_script('chart-js');
    }

    private static function page_has_motion_widgets(): bool
    {
        if (!class_exists('\Elementor\Plugin')) {
            return false;
        }

        $post_id = get_the_ID();
        if ($post_id === false) {
            return false;
        }

        $document = \Elementor\Plugin::$instance->documents->get($post_id);
        if ($document === false) {
            return false;
        }

        $data = $document->get_elements_data();
        if ($data === null) {
            return false;
        }

        return self::recursive_search($data);
    }

    private static function recursive_search(array $elements): bool
    {
        $motion_widgets = [
            'qelm-gsap-reveal',
            'qelm-gsap-counter',
            'qelm-gsap-parallax',
            'qelm-magnetic-button',
            'qelm-cursor-follower',
            'qelm-marquee-text',
            'qelm-typewriter',
            'qelm-morph-text',
        ];

        foreach ($elements as $element) {
            $widget_type = $element['widgetType'] ?? $element['elType'] ?? '';
            if (in_array($widget_type, $motion_widgets, true)) {
                return true;
            }

            if (!empty($element['elements'])) {
                if (self::recursive_search($element['elements'])) {
                    return true;
                }
            }
        }

        return false;
    }
}
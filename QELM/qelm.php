<?php

// SPDX-FileCopyrightText: 2026 QHIPL <dev@mcp.quantocos.com>
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

/**
 * Plugin Name: QELM — Quantocos Elementor Library
 * Description: Elementor Pro replacement + shadcn/Radix-equivalent widget library. Zero subscriptions. World-class interaction design encoded into drag-and-drop widgets.
 * Version: 1.0.0
 * Author: QHIPL
 * Author URI: https://mcp.quantocos.com/qmcp
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: qelm
 * Requires Plugins: elementor
 * Requires at least: 6.4
 * Requires PHP: 8.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('QELM_VERSION', '1.0.0');
define('QELM_PATH', plugin_dir_path(__FILE__));
define('QELM_URL', plugin_dir_url(__FILE__));
define('QELM_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('QELM_WIDGETS_PATH', QELM_PATH . 'includes/widgets/');
define('QELM_ASSETS_PATH', QELM_PATH . 'assets/');
define('QELM_ASSETS_URL', QELM_URL . 'assets/');

require_once QELM_PATH . 'includes/base/class-qelm-loader.php';
QELM_Loader::init();
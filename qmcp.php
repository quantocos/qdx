<?php

// SPDX-FileCopyrightText: 2026 QHIPL <dev@internal.quantocos.com>
// SPDX-License-Identifier: AGPL-3.0-or-later

declare(strict_types=1);

/**
 * Plugin Name: QMCP
 * Plugin URI: https://internal.quantocos.com
 * Description: MCP server that gives AI agents full access to WordPress through PHP execution and filesystem operations. Elementor design system intelligence layer by Quantocos.
 * Version: 1.7.1
 * Requires at least: 6.9
 * Requires PHP: 8.0
 * Author: QHIPL
 * Author URI: https://internal.quantocos.com
 * License: AGPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/agpl-3.0.html
 * Text Domain: qmcp
 * Copyright: QHIPL
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

if (!defined('ABSPATH')) {
    exit();
}

define(constant_name: 'QMCP_VERSION', value: '1.7.1');
define(constant_name: 'QMCP_MAX_EXECUTION_TIME', value: 30);
define('QMCP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('QMCP_SANDBOX_DIR', WP_CONTENT_DIR . '/qmcp-sandbox/');
define(constant_name: 'QMCP_VENDOR_AUTOLOAD', value: __DIR__ . '/vendor/autoload_packages.php');
define(constant_name: 'QMCP_MCP_ADAPTER_CLASS', value: 'WP\\MCP\\Core\\McpAdapter');

/**
 * Load bundled Composer dependencies and report the common source-ZIP install mistake clearly.
 *
 * @return WP_Error|null
 */
function qmcp_load_bundled_dependencies()
{
    if (!file_exists(QMCP_VENDOR_AUTOLOAD)) {
        return new WP_Error('qmcp_missing_vendor', __(
            'QMCP is installed without its bundled vendor directory. This usually means the GitHub/source ZIP was installed instead of the QMCP release build ZIP. The MCP Adapter cannot load, so QMCP will not register an MCP endpoint. Install the QMCP release build ZIP before using QMCP.',
            domain: 'qmcp',
        ));
    }

    try {
        require_once QMCP_VENDOR_AUTOLOAD;
    } catch (\Throwable $e) {
        return new WP_Error('qmcp_autoload_failed', sprintf(
            __(
                'QMCP could not load its bundled Composer dependencies. The MCP Adapter cannot load, so QMCP will not register an MCP endpoint. Reinstall the QMCP release build ZIP. Error: %s',
                domain: 'qmcp',
            ),
            $e->getMessage(),
        ));
    }

    if (!class_exists(QMCP_MCP_ADAPTER_CLASS)) {
        return new WP_Error('qmcp_mcp_adapter_missing', sprintf(
            __(
                'QMCP loaded its Composer autoloader, but the MCP Adapter class (%s) is not available. QMCP will not register an MCP endpoint. Reinstall the QMCP release build ZIP.',
                domain: 'qmcp',
            ),
            QMCP_MCP_ADAPTER_CLASS,
        ));
    }

    return null;
}

/**
 * Store a runtime MCP dependency error.
 */
function qmcp_set_mcp_dependency_error(WP_Error $error): void
{
    qmcp_mcp_dependency_error($error);
}

/**
 * Return the current MCP dependency error, if any.
 *
 * @return WP_Error|null
 */
function qmcp_get_mcp_dependency_error()
{
    return qmcp_mcp_dependency_error();
}

/**
 * Shared storage for the current MCP dependency error.
 *
 * @return WP_Error|null
 */
function qmcp_mcp_dependency_error(?WP_Error $error = null)
{
    static $current = null;

    if ($error !== null) {
        $current = $error;
    }

    return $current;
}

/**
 * Whether the bundled MCP Adapter is available for QMCP to initialize.
 */
function qmcp_is_mcp_adapter_available(): bool
{
    return qmcp_get_mcp_dependency_error() === null && class_exists(QMCP_MCP_ADAPTER_CLASS);
}

/**
 * Block activation when the distributable dependencies are missing.
 */
function qmcp_activation_check(): void
{
    $error = qmcp_get_mcp_dependency_error();
    if ($error === null) {
        return;
    }

    if (function_exists('deactivate_plugins')) {
        deactivate_plugins(plugin_basename(__FILE__));
    }

    wp_die(
        '<p>' . esc_html($error->get_error_message()) . '</p>',
        esc_html__('QMCP installation is incomplete', domain: 'qmcp'),
        ['back_link' => true],
    );
}

/**
 * Show a persistent admin error when QMCP cannot expose MCP.
 */
function qmcp_render_mcp_dependency_notice(): void
{
    if (!qmcp_current_user_can_manage()) {
        return;
    }

    $page = $_GET['page'] ?? null;
    if (
        is_string($page)
        && in_array($page, ['qmcp-connect', 'qmcp-abilities', 'qmcp-sandbox'], strict: true)
    ) {
        return;
    }

    $error = qmcp_get_mcp_dependency_error();
    if ($error === null) {
        return;
    }

    wp_admin_notice(esc_html($error->get_error_message()), [
        'type' => 'error',
        'dismissible' => false,
    ]);
}

/**
 * Return a clear REST error at the MCP endpoint when the adapter cannot register its own route.
 */
function qmcp_register_missing_mcp_endpoint(): void
{
    $error = qmcp_get_mcp_dependency_error();
    if ($error === null) {
        return;
    }

    $routes = rest_get_server()->get_routes();
    $callback = static fn() => new WP_Error('qmcp_mcp_adapter_unavailable', $error->get_error_message(), [
        'status' => 500,
    ]);

    foreach (['qmcp', 'mcp-adapter-default-server'] as $route_slug) {
        if (array_key_exists('/mcp/' . $route_slug, $routes)) {
            continue;
        }
        register_rest_route('mcp', '/' . $route_slug, [
            'methods' => WP_REST_Server::ALLMETHODS,
            'callback' => $callback,
            'permission_callback' => '__return_true',
        ]);
    }
}

/**
 * Initialize the MCP Adapter and convert runtime failures into visible admin notices.
 */
function qmcp_initialize_mcp_adapter(): bool
{
    if (!qmcp_is_mcp_adapter_available()) {
        return false;
    }

    try {
        \WP\MCP\Core\McpAdapter::instance();
        return true;
    } catch (\Throwable $e) {
        qmcp_set_mcp_dependency_error(
            new WP_Error('qmcp_mcp_adapter_init_failed', sprintf(
                __(
                    'QMCP found the MCP Adapter, but it failed during initialization. QMCP will not register an MCP endpoint. Error: %s',
                    domain: 'qmcp',
                ),
                $e->getMessage(),
            )),
        );
        return false;
    }
}

$qmcp_dependency_error = qmcp_load_bundled_dependencies();
if ($qmcp_dependency_error !== null) {
    qmcp_set_mcp_dependency_error($qmcp_dependency_error);
}

register_activation_hook(__FILE__, callback: 'qmcp_activation_check');
register_deactivation_hook(__FILE__, callback: 'qmcp_unschedule_gutenberg_cron');
add_action('admin_notices', callback: 'qmcp_render_mcp_dependency_notice');
add_action('network_admin_notices', callback: 'qmcp_render_mcp_dependency_notice');
add_action('rest_api_init', callback: 'qmcp_register_missing_mcp_endpoint', priority: 999);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/admin-page.php';
require_once __DIR__ . '/includes/connect-page.php';
require_once __DIR__ . '/includes/upload-link.php';
require_once __DIR__ . '/includes/admin-access-link.php';
require_once __DIR__ . '/includes/skills/bootstrap.php';
require_once __DIR__ . '/includes/instructions-admin.php';

\QMCP\Context\boot_context_admin();
require_once __DIR__ . '/includes/rest-shim.php';

add_action('admin_post_qmcp_toggle_ai_abilities', callback: 'qmcp_handle_admin_bar_toggle');
add_action('admin_post_qmcp_download_mcpb', callback: 'qmcp_handle_download_mcpb');

function qmcp_unschedule_gutenberg_cron(): void
{
    require_once __DIR__ . '/includes/abilities/gutenberg/bootstrap.php';
    \QMCP\Abilities\Gutenberg\unschedule_cleanup();
}

function qmcp_load_gutenberg_runtime(): void
{
    require_once __DIR__ . '/includes/abilities/gutenberg/bootstrap.php';
    require_once __DIR__ . '/includes/abilities/gutenberg/runtime.php';
    require_once __DIR__ . '/includes/abilities/gutenberg/rest.php';
    require_once __DIR__ . '/includes/gutenberg-finalizer-admin.php';
    \QMCP\GutenbergFinalizer\boot_gutenberg_finalizer_admin();
}

function qmcp_load_gutenberg_abilities(): void
{
    $gutenberg_dir = __DIR__ . '/includes/abilities/gutenberg/';
    require_once $gutenberg_dir . 'bootstrap.php';
    require_once $gutenberg_dir . 'runtime.php';
    require_once $gutenberg_dir . 'get-finalizer-runtime.php';
    require_once $gutenberg_dir . 'get-content.php';
    require_once $gutenberg_dir . 'write-content.php';
    require_once $gutenberg_dir . 'create-pending-batch.php';
    require_once $gutenberg_dir . 'add-pending-change.php';
    require_once $gutenberg_dir . 'enable-batch-finalization.php';
    require_once $gutenberg_dir . 'get-pending-batch.php';
    require_once $gutenberg_dir . 'list-pending-batches.php';
    require_once $gutenberg_dir . 'delete-pending-batch.php';
    require_once $gutenberg_dir . 'delete-pending-change.php';
    require_once $gutenberg_dir . 'get-finalization-url.php';
}

function qmcp_inject_custom_instructions(mixed $instructions): mixed
{
    if (!is_string($instructions)) {
        return $instructions;
    }

    // Stay out while a QMCP Pro that still manages custom instructions is
    // active: it injects its own copy (priority 5), so the base must not add a
    // second one. The base takes over once that Pro is gone or updated.
    if (\QMCP\Context\legacy_pro_context_loaded()) {
        return $instructions;
    }

    if (\QMCP\Context\instructions_custom_injection_suppressed()) {
        return $instructions;
    }

    if (!\QMCP\Context\instructions_is_enabled()) {
        return $instructions;
    }

    $custom = \QMCP\Context\instructions_get_content();
    if (trim($custom) === '') {
        return $instructions;
    }

    if (str_starts_with($instructions, $custom . "\n\n")) {
        return $instructions;
    }

    return $custom . "\n\n" . $instructions;
}

add_filter('qmcp_discover_abilities_instructions', callback: 'qmcp_inject_custom_instructions', priority: 6);

/**
 * Add the QMCP AI Abilities status and toggle to the WordPress admin bar.
 */
function qmcp_register_admin_bar_toggle(\WP_Admin_Bar $wp_admin_bar): void
{
    if (!qmcp_current_user_can_manage()) {
        return;
    }

    $dependency_error = qmcp_get_mcp_dependency_error();
    $configured_enabled = qmcp_is_enabled();
    $active = $configured_enabled && $dependency_error === null;
    $can_enable = $configured_enabled || $dependency_error === null;
    $target = $configured_enabled ? 'off' : 'on';
    $toggle_url = wp_nonce_url(
        admin_url('admin-post.php?action=qmcp_toggle_ai_abilities&qmcp_target=' . $target),
        action: 'qmcp_toggle_ai_abilities',
    );

    $wp_admin_bar->add_node([
        'id' => 'qmcp-mcp-status',
        'title' => match (true) {
            $active => esc_html__('QMCP ON', domain: 'qmcp'),
            $configured_enabled => esc_html__('QMCP ERROR', domain: 'qmcp'),
            default => esc_html__('QMCP', domain: 'qmcp'),
        },
        'href' => admin_url('admin.php?page=qmcp-connect'),
        'meta' => [
            'class' => match (true) {
                $active => 'qmcp-mcp-on',
                $configured_enabled => 'qmcp-mcp-error',
                default => 'qmcp-mcp-off',
            },
        ],
    ]);

    $wp_admin_bar->add_node([
        'id' => 'qmcp-mcp-status-label',
        'parent' => 'qmcp-mcp-status',
        'title' => match (true) {
            $active => esc_html__('AI Abilities: On', domain: 'qmcp'),
            $configured_enabled => esc_html__('AI Abilities: Error', domain: 'qmcp'),
            default => esc_html__('AI Abilities: Off', domain: 'qmcp'),
        },
    ]);

    if (!$can_enable) {
        $wp_admin_bar->add_node([
            'id' => 'qmcp-mcp-unavailable',
            'parent' => 'qmcp-mcp-status',
            'title' => esc_html__('AI Abilities unavailable', domain: 'qmcp'),
            'href' => admin_url('admin.php?page=qmcp-connect'),
        ]);
    }

    if ($can_enable) {
        $wp_admin_bar->add_node([
            'id' => 'qmcp-mcp-toggle',
            'parent' => 'qmcp-mcp-status',
            'title' => $configured_enabled
                ? esc_html__('Turn Off AI Abilities', domain: 'qmcp')
                : esc_html__('Turn On AI Abilities', domain: 'qmcp'),
            'href' => $toggle_url,
            'meta' => [
                'class' => $configured_enabled ? 'qmcp-mcp-toggle-off' : 'qmcp-mcp-toggle-on',
            ],
        ]);
    }

    $wp_admin_bar->add_node([
        'id' => 'qmcp-mcp-config',
        'parent' => 'qmcp-mcp-status',
        'title' => esc_html__('Configuration', domain: 'qmcp'),
        'href' => admin_url('admin.php?page=qmcp-connect'),
    ]);
}

/**
 * Style the admin-bar status chip and require confirmation before enabling from the dropdown.
 */
function qmcp_render_admin_bar_toggle_assets(): void
{
    if (!qmcp_current_user_can_manage() || !is_admin_bar_showing()) {
        return;
    }

    $looks_production = qmcp_looks_like_production();
    $confirm_message = $looks_production
        ? __(
            'This looks like a production site. AI Abilities are intended for staging or development sites. Continue anyway?',
            domain: 'qmcp',
        )
        : __('AI agents will be able to execute PHP code and access the filesystem. Continue?', domain: 'qmcp');
    ?>
    <style>
    #wp-admin-bar-qmcp-mcp-status.qmcp-mcp-on > .ab-item {
        background: #c00 !important;
        color: #fff !important;
    }
    #wp-admin-bar-qmcp-mcp-status.qmcp-mcp-error > .ab-item {
        background: #996800 !important;
        color: #fff !important;
    }
    #wp-admin-bar-qmcp-mcp-status-label > .ab-item {
        cursor: default;
        font-weight: 600;
    }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.querySelector('#wp-admin-bar-qmcp-mcp-toggle.qmcp-mcp-toggle-on > .ab-item');
        if (!toggle) {
            return;
        }
        toggle.addEventListener('click', function (event) {
            if (!window.confirm(<?php echo wp_json_encode($confirm_message); ?>)) {
                event.preventDefault();
            }
        });
    });
    </script>
    <?php
}

add_action('admin_bar_menu', callback: 'qmcp_register_admin_bar_toggle', priority: 999);
add_action('admin_head', callback: 'qmcp_render_admin_bar_toggle_assets');
add_action('wp_head', callback: 'qmcp_render_admin_bar_toggle_assets');

// Optional dev mock for the external-skills source. Gitignored. Loaded
// only when the constant is set (e.g. in wp-config.php) so it never ships
// to production builds.
if (
    defined('QMCP_DEV_MOCK_PRO')
    && constant('QMCP_DEV_MOCK_PRO') === true
    && file_exists(__DIR__ . '/includes/skills/dev-mock.php')
) {
    require_once __DIR__ . '/includes/skills/dev-mock.php';
}

// Add "Community" link to the plugin row meta on the Plugins page.
add_filter(
    'plugin_row_meta',
    /** @param string[] $plugin_meta */
    static function (array $plugin_meta, string $plugin_file): array {
        if ($plugin_file === plugin_basename(__FILE__)) {
            $plugin_meta[] =
                '<a href="https://www.facebook.com/groups/qmcp" target="_blank" rel="noopener noreferrer">'
                . esc_html__('Community', domain: 'qmcp')
                . '</a>';
        }
        return $plugin_meta;
    },
    priority: 10,
    accepted_args: 2,
);

// Suppress noisy admin notices on the Configuration page via CSS: hide notices that are not
// emitted by QMCP or QMCP Pro. Cheap and side-effect free, unlike iterating $wp_filter
// with Reflection (which causes memory blow-ups when Query Monitor captures every remove_action).
add_action('admin_head', static function () {
    if (($_GET['page'] ?? null) !== 'qmcp-connect') {
        return;
    }
    ?>
    <style id="qmcp-suppress-foreign-notices">
        .wrap > .notice:not(.qmcp-pro-notice):not(.qmcp-keep),
        #wpbody-content > .notice:not(.qmcp-pro-notice):not(.qmcp-keep),
        #wpbody-content > .updated:not(.qmcp-keep),
        #wpbody-content > .error:not(.qmcp-keep) {
            display: none !important;
        }
    </style>
    <?php
});

// Handle form actions early (before headers are sent) for PRG redirect.
add_action('admin_init', static function () {
    $page = $_GET['page'] ?? null;
    if ($page === 'qmcp-sandbox') {
        qmcp_handle_sandbox_actions();
    }
    if ($page === 'qmcp-connect') {
        qmcp_handle_revoke_password();
        qmcp_handle_dismiss_production_warning();
    }
    if ($page === 'qmcp-abilities') {
        qmcp_handle_ability_hub_actions();
    }
});

// Single-row toggle over AJAX so the page state (open sections) is preserved.
add_action('wp_ajax_qmcp_toggle_ability', callback: 'qmcp_handle_ability_toggle_ajax');

// Admin page stylesheets — card layouts matching Skills.
add_action('admin_enqueue_scripts', static function (string $hook): void {
    if ($hook === 'qmcp_page_qmcp-abilities') {
        wp_enqueue_style(
            'qmcp-hub-admin',
            (string) QMCP_PLUGIN_URL . 'includes/assets/hub.css',
            [],
            QMCP_VERSION,
        );
        wp_enqueue_script(
            'qmcp-hub-admin',
            (string) QMCP_PLUGIN_URL . 'includes/assets/hub.js',
            [],
            QMCP_VERSION,
            args: true,
        );
    }

    if ($hook === 'qmcp_page_qmcp-sandbox') {
        wp_enqueue_style(
            'qmcp-sandbox-admin',
            (string) QMCP_PLUGIN_URL . 'includes/assets/sandbox.css',
            [],
            QMCP_VERSION,
        );
    }
});

// Register admin menus.
add_action('admin_menu', static function () {
    // Top-level menu item (shows the Connect page).
    add_menu_page(
        page_title: __('Configuration', domain: 'qmcp'),
        menu_title: 'QMCP',
        capability: qmcp_manage_capability(),
        menu_slug: 'qmcp-connect',
        callback: 'qmcp_render_connect_page',
        icon_url: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAzMiAzMiI+PHBhdGggZmlsbD0iYmxhY2siIGQ9Ik01IDRoNi41bDkuNSAxNi41VjRIMjd2MjRoLTYuNUwxMSAxMS41VjI4SDVWNHoiLz48L3N2Zz4=',
        position: 3,
    );

    // Rename the auto-created first submenu entry to match the page title.
    add_submenu_page(
        parent_slug: 'qmcp-connect',
        page_title: __('Configuration', domain: 'qmcp'),
        menu_title: __('Configuration', domain: 'qmcp'),
        capability: qmcp_manage_capability(),
        menu_slug: 'qmcp-connect',
        callback: 'qmcp_render_connect_page',
    );

    // Abilities Hub sub-page.
    add_submenu_page(
        parent_slug: 'qmcp-connect',
        page_title: __('Abilities Hub', domain: 'qmcp'),
        menu_title: __('Abilities Hub', domain: 'qmcp'),
        capability: qmcp_manage_capability(),
        menu_slug: 'qmcp-abilities',
        callback: 'qmcp_render_settings_page',
    );

    // Sandbox sub-page.
    add_submenu_page(
        parent_slug: 'qmcp-connect',
        page_title: __('Sandbox', domain: 'qmcp'),
        menu_title: __('Sandbox', domain: 'qmcp'),
        capability: qmcp_manage_capability(),
        menu_slug: 'qmcp-sandbox',
        callback: 'qmcp_render_sandbox_page',
    );
});

$is_enabled = qmcp_is_enabled();

if (!$is_enabled && qmcp_is_domain_mismatch()) {
    add_action('admin_notices', static function () {
        if (!qmcp_current_user_can_manage()) {
            return;
        }
        /** @var string $locked */
        $locked = get_option('qmcp_ai_abilities_domain', default_value: '');
        wp_admin_notice(
            sprintf(
                esc_html__(
                    'QMCP AI Abilities were disabled because the site domain changed (enabled on %s). Re-enable them from the Configuration page if this is intentional.',
                    domain: 'qmcp',
                ),
                '<code>' . esc_html($locked) . '</code>',
            ),
            ['type' => 'warning', 'dismissible' => true],
        );
    });
}

if ($is_enabled) {
    qmcp_load_gutenberg_runtime();

    // Brand the default MCP server. Usage instructions are returned from the
    // discover-abilities tool instead of the initialize handshake.
    add_filter('mcp_adapter_default_server_config', static function (mixed $config): mixed {
        if (!is_array($config)) {
            return $config;
        }
        $config['server_id'] = 'qmcp';
        $config['server_route'] = 'qmcp';
        $config['server_name'] = 'QMCP';
        return $config;
    });

    // Register a legacy alias server at the old slug so configs that still point at
    // /wp-json/mcp/mcp-adapter-default-server keep working after the rename.
    add_action('mcp_adapter_init', callback: 'qmcp_register_legacy_mcp_server', priority: 20);

    // Initialize bundled MCP Adapter — its default server exposes our abilities automatically.
    if (!qmcp_initialize_mcp_adapter()) {
        $is_enabled = false;
    }
}

/**
 * Register a legacy alias of the canonical QMCP MCP server at the pre-rename slug.
 *
 * The canonical server is registered under `/mcp/qmcp`. Older client configs may still
 * point at `/mcp/mcp-adapter-default-server` from before the rename — this alias keeps them
 * working with identical behavior (same tools, same auto-discovered resources and prompts).
 */
function qmcp_register_legacy_mcp_server(mixed $adapter): void
{
    if (!$adapter instanceof \WP\MCP\Core\McpAdapter) {
        return;
    }

    if ($adapter->get_server('qmcp') === null) {
        return;
    }

    $adapter->create_server(
        'mcp-adapter-default-server',
        'mcp',
        'mcp-adapter-default-server',
        'QMCP (legacy alias)',
        'Legacy alias for the QMCP MCP server. New client configurations should use /wp-json/mcp/ai.',
        'v1.0.0',
        [\WP\MCP\Transport\HttpTransport::class],
        \WP\MCP\Infrastructure\ErrorHandling\ErrorLogMcpErrorHandler::class,
        \WP\MCP\Infrastructure\Observability\NullMcpObservabilityHandler::class,
        [
            'mcp-adapter/discover-abilities',
            'mcp-adapter/get-ability-info',
            'mcp-adapter/execute-ability',
        ],
        qmcp_discover_public_abilities('resource'),
        qmcp_discover_public_abilities('prompt'),
    );
}

/**
 * Replicate DefaultServerFactory::discover_abilities_by_type for reuse on the legacy alias.
 *
 * @return list<string>
 */
function qmcp_discover_public_abilities(string $type): array
{
    if (!function_exists('wp_get_abilities')) {
        return [];
    }

    $abilities = wp_get_abilities();
    $filtered = [];
    foreach ($abilities as $ability) {
        $meta = $ability->get_meta();
        if (!($meta['mcp']['public'] ?? false)) {
            continue;
        }
        $ability_type = (string) ($meta['mcp']['type'] ?? 'tool');
        if ($ability_type !== $type) {
            continue;
        }
        $filtered[] = $ability->get_name();
    }

    return $filtered;
}

if ($is_enabled) {
    // The `mcp-adapter/execute-ability` dispatcher wraps every ability return in
    // `{ success: true, data: <inner> }`. When the inner value is itself
    // `{ success: false, error: "..." }` the outer `success: true` masks a real
    // logical failure, and agents that check the top-level flag — a very
    // reasonable default — silently march past the error. Unwrap that shape
    // here so the adapter's backward-compat path (ToolsHandler) turns it into a
    // proper `isError: true` CallToolResult.
    //
    // ToolsHandler::create_error_result flattens the response to a bare
    // `content: [text(error)], structuredContent: null, isError: true` — every
    // sibling field on the ability's return is discarded. Validators attach
    // structured repair hints (`invalid_values`, `unknown_properties`,
    // `collision_paths`, `suggested_name`, `failed_paths`, `overwritten_paths`,
    // `errors`, `schemas`, `style_errors`, `dynamic_tag_errors`, `dropped_keys`,
    // `schema`, …) that the agent needs to self-correct without a
    // round-trip — so embed whatever else the ability returned as a JSON
    // suffix on the error message. The suffix rides inside the string and
    // survives the downstream flatten.
    add_filter(
        'mcp_adapter_tool_call_result',
        static function (mixed $result, array $args, string $tool_name): mixed {
            // Tool names are MCP-sanitized from ability slugs — `/` becomes `-`.
            if ($tool_name !== 'mcp-adapter-execute-ability') {
                return $result;
            }
            if (!is_array($result) || ($result['success'] ?? null) !== true) {
                return $result;
            }
            /** @var array<array-key, mixed>|null $data */
            $data = $result['data'] ?? null;
            if (!is_array($data) || ($data['success'] ?? null) !== false) {
                return $result;
            }
            /** @var string|null $error */
            $error = $data['error'] ?? null;
            if (!is_string($error) || trim($error) === '') {
                return $result;
            }

            $detail = $data;
            unset($detail['success'], $detail['error']);
            if ($detail !== []) {
                $encoded = wp_json_encode($detail, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                if (is_string($encoded)) {
                    $data['error'] = $error . "\n\nStructured detail (JSON):\n" . $encoded;
                }
            }

            return $data;
        },
        priority: 10,
        accepted_args: 3,
    );

    // Fix empty "properties" in JSON Schema: PHP json_encode outputs [] instead of {}.
    // MCP clients reject tools with invalid schemas, so we fix this in the REST response.
    add_filter('rest_pre_echo_response', static function (mixed $result): mixed {
        if (!is_array($result)) {
            return $result;
        }
        /** @var \stdClass|null $resultObj */
        $resultObj = $result['result'] ?? null;
        if (!$resultObj instanceof \stdClass) {
            return $result;
        }
        /** @var list<array<string, mixed>>|null $tools */
        $tools = $resultObj->tools ?? null;
        if (!is_array($tools)) {
            return $result;
        }
        foreach ($tools as &$tool) {
            foreach (['inputSchema', 'outputSchema'] as $key) {
                /** @var array<string, mixed>|null $schema */
                $schema = $tool[$key] ?? null;
                if (!is_array($schema) || ($schema['properties'] ?? null) !== []) {
                    continue;
                }
                $schema['properties'] = new \stdClass();
                $tool[$key] = $schema;
            }
        }
        $resultObj->tools = $tools;
        return $result;
    });

    // Info notice if the standalone MCP Adapter plugin is still active.
    if (function_exists('is_plugin_active') && is_plugin_active('mcp-adapter/mcp-adapter.php')) {
        add_action('admin_notices', static function () {
            if (!qmcp_current_user_can_manage()) {
                return;
            }
            wp_admin_notice(
                esc_html__(
                    'QMCP bundles the MCP Adapter. You can safely deactivate the standalone MCP Adapter plugin.',
                    domain: 'qmcp',
                ),
                [
                    'type' => 'info',
                    'dismissible' => true,
                ],
            );
        });
    }

    // Register ability categories.
    add_action('wp_abilities_api_categories_init', static function () {
        wp_register_ability_category('code-execution', [
            'label' => __('Code Execution', domain: 'qmcp'),
            'description' => __('Abilities that execute code on the WordPress server.', domain: 'qmcp'),
        ]);

        wp_register_ability_category('filesystem', [
            'label' => __('Filesystem', domain: 'qmcp'),
            'description' => __('Server filesystem operations.', domain: 'qmcp'),
        ]);

        wp_register_ability_category('admin-access', [
            'label' => __('Admin Access', domain: 'qmcp'),
            'description' => __('Temporary browser access to WordPress admin.', domain: 'qmcp'),
        ]);

        if (!wp_has_ability_category('mcp-adapter')) {
            wp_register_ability_category('mcp-adapter', [
                'label' => __('MCP Adapter', domain: 'qmcp'),
                'description' => __('Meta-abilities for MCP protocol bridging.', domain: 'qmcp'),
            ]);
        }

        wp_register_ability_category('gutenberg', [
            'label' => __('Gutenberg', domain: 'qmcp'),
            'description' => __(
                'Gutenberg content abilities, including the Block Editor Queue for native/static blocks that need browser JS finalization. At the start of Gutenberg work, check the queue runtime and ask the user to keep the Block Editor Queue page open when static/native blocks may be queued.',
                domain: 'qmcp',
            ),
        ]);
    });

    // Register abilities.
    add_action('wp_abilities_api_init', static function () {
        $dir = __DIR__ . '/includes/abilities/';
        require_once $dir . 'execute-php.php';
        require_once $dir . 'read-file.php';
        require_once $dir . 'write-file.php';
        require_once $dir . 'edit-file.php';
        require_once $dir . 'delete-file.php';
        require_once $dir . 'create-upload-link.php';
        require_once $dir . 'create-admin-access-link.php';
        require_once $dir . 'disable-file.php';
        require_once $dir . 'enable-file.php';
        require_once $dir . 'list-directory.php';
        require_once $dir . 'discover-abilities.php';
        require_once $dir . 'run-wp-cli.php';
        qmcp_load_gutenberg_abilities();
    });
}

add_action('wp_abilities_api_init', callback: 'qmcp_apply_ability_policy', priority: PHP_INT_MAX);

// Ensure sandbox directory exists.
wp_mkdir_p(QMCP_SANDBOX_DIR);

// Load sandbox plugins.
require_once __DIR__ . '/includes/sandbox-loader.php';

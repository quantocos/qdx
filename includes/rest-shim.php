<?php

// SPDX-FileCopyrightText: 2026 Ovation S.r.l. <dev@internal.quantocos.com>
// SPDX-License-Identifier: AGPL-3.0-or-later

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit();
}

add_action('rest_api_init', callback: 'qmcp_register_ability_run_rest_shim');

/**
 * Register a schema-agnostic POST runner for REST-visible WordPress abilities.
 */
function qmcp_register_ability_run_rest_shim(): void
{
    register_rest_route(
        route_namespace: 'qmcp/v1',
        route: '/abilities/(?P<namespace>[^/]+)/(?P<ability>[^/]+)/run',
        args: [
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => 'qmcp_rest_run_ability',
            'permission_callback' => 'qmcp_rest_run_ability_permission',
            'args' => [
                'namespace' => [
                    'type' => 'string',
                    'required' => true,
                ],
                'ability' => [
                    'type' => 'string',
                    'required' => true,
                ],
            ],
        ],
    );
}

/**
 * Enforce QMCP's enabled state and manage permission at the REST route boundary.
 */
function qmcp_rest_run_ability_permission(): bool|WP_Error
{
    if (!qmcp_is_enabled()) {
        return new WP_Error('qmcp_disabled', __('QMCP AI Abilities are disabled.', domain: 'qmcp'), [
            'status' => 403,
        ]);
    }

    if (!qmcp_current_user_can_manage()) {
        return new WP_Error(
            'qmcp_forbidden',
            __('You are not allowed to manage QMCP settings.', domain: 'qmcp'),
            ['status' => 403],
        );
    }

    return true;
}

/**
 * Execute a REST-visible ability with body JSON shaped as `{ "input": <any JSON> }`.
 */
function qmcp_rest_run_ability(WP_REST_Request $request): mixed
{
    if (!function_exists('wp_get_ability')) {
        return new WP_Error(
            'qmcp_abilities_api_unavailable',
            __('The WordPress Abilities API is unavailable.', domain: 'qmcp'),
            ['status' => 500],
        );
    }

    $ability_name = (string) $request['namespace'] . '/' . (string) $request['ability'];
    $ability = wp_get_ability($ability_name);
    if (!$ability instanceof WP_Ability) {
        return new WP_Error(
            'qmcp_ability_not_found',
            sprintf(__('Ability not found: %s', domain: 'qmcp'), $ability_name),
            ['status' => 404],
        );
    }

    if ($ability->get_meta_item('show_in_rest', false) !== true) {
        return new WP_Error(
            'qmcp_ability_hidden',
            sprintf(__('Ability is not exposed through REST: %s', domain: 'qmcp'), $ability_name),
            ['status' => 404],
        );
    }

    $body = $request->get_json_params();
    /** @var mixed $input */
    $input = array_key_exists('input', $body) ? $body['input'] : null;

    return $ability->execute($input);
}

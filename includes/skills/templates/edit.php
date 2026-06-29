<?php

// SPDX-FileCopyrightText: 2026 Ovation S.r.l. <dev@internal.quantocos.com>
// SPDX-License-Identifier: AGPL-3.0-or-later

declare(strict_types=1);

use QMCP\Skills\Admin;
use QMCP\Skills\Cpt;

if (!defined('ABSPATH')) {
    exit();
}

if (!Admin\current_user_can_manage()) {
    wp_die(__('You do not have permission to edit skills.', domain: 'qmcp'));
}

$skill_param = $_GET['skill'] ?? 'new';
$id_or_new = is_string($skill_param) ? $skill_param : 'new';
$is_new = $id_or_new === 'new';

$title = '';
$description = '';
$content = '';
$enable_prompt = true;
$enable_agentic = true;
$enabled = true;
$post_id = 0;

if (!$is_new) {
    /** @var mixed $maybe_post */
    $maybe_post = get_post((int) $id_or_new);
    if (!$maybe_post instanceof \WP_Post || $maybe_post->post_type !== Cpt\POST_TYPE) {
        wp_die(__('Skill not found.', domain: 'qmcp'));
    }

    /** @var \WP_Post $post */
    $post = $maybe_post;
    $post_id = (int) $post->ID;
    $title = $post->post_name !== '' ? $post->post_name : $post->post_title;
    $description = $post->post_excerpt;
    $content = $post->post_content;
    $enable_prompt = boolval(get_post_meta($post_id, Cpt\META_ENABLE_PROMPT, single: true));
    $enable_agentic = boolval(get_post_meta($post_id, Cpt\META_ENABLE_AGENTIC, single: true));
    $enabled = $post->post_status === 'publish';
}

$list_url = admin_url('admin.php?page=' . Admin\PAGE_SLUG);
$action_url = admin_url('admin-post.php');
$nonce_action = $is_new ? 'qmcp_skill_create' : 'qmcp_skill_update_' . $post_id;
$form_action = $is_new ? 'qmcp_skill_create' : 'qmcp_skill_update';

$heading_title = match (true) {
    $is_new => __('New skill', domain: 'qmcp'),
    $title !== '' => $title,
    default => __('Untitled', domain: 'qmcp'),
};
?>
<?php qmcp_render_admin_header(); ?>
<div class="wrap qmcp-skills-edit">
    <h1>
        <a href="<?php echo esc_url($list_url); ?>">← <?php esc_html_e('Skills', domain: 'qmcp'); ?></a>
        / <?php echo esc_html($heading_title); ?>
    </h1>

    <form method="post" action="<?php echo esc_url($action_url); ?>">
        <?php wp_nonce_field($nonce_action); ?>
        <input type="hidden" name="action" value="<?php echo esc_attr($form_action); ?>" />
        <?php if ($post_id > 0): ?>
            <input type="hidden" name="post_id" value="<?php echo (int) $post_id; ?>" />
        <?php endif; ?>

        <div class="qmcp-skills-edit-grid">
            <div class="qmcp-skills-edit-main">
                <div class="qmcp-skills-title-field">
                    <input
                        type="text"
                        name="title"
                        value="<?php echo esc_attr($title); ?>"
                        required
                        placeholder="<?php esc_attr_e('untitled-skill', domain: 'qmcp'); ?>"
                        class="qmcp-skills-title-input"
                        aria-label="<?php esc_attr_e('Title', domain: 'qmcp'); ?>"
                    />
                </div>
                <div class="qmcp-skills-field">
                    <label
                        for="qmcp-skills-description"
                        class="qmcp-skills-field-label"
                    ><?php esc_html_e('Description', domain: 'qmcp'); ?></label>
                    <textarea
                        name="description"
                        id="qmcp-skills-description"
                        rows="2"
                        required
                        class="large-text"
                        placeholder="<?php esc_attr_e(
                            'e.g. Builds a landing page from a brief, following the site\'s design system.',
                            domain: 'qmcp',
                        ); ?>"
                    ><?php echo esc_textarea($description); ?></textarea>
                    <div class="qmcp-skills-field-help">
                        <p><?php

                        printf(
                            /* translators: %s: emphasised word "when" */
                            esc_html__('Describe %s to use this skill, not what it does or how.', domain: 'qmcp'),
                            '<strong>' . esc_html__('when', domain: 'qmcp') . '</strong>',
                        );
                        ?></p>
                        <ul class="qmcp-skills-field-examples">
                            <li>
                                <span class="qmcp-skills-example-label"><?php

                                esc_html_e('Too vague', domain: 'qmcp');
                                ?></span>
                                <span class="qmcp-skills-example-text"><?php esc_html_e(
                                    'Helps with content.',
                                    domain: 'qmcp',
                                ); ?></span>
                            </li>
                            <li>
                                <span class="qmcp-skills-example-label is-better"><?php

                                esc_html_e('Better', domain: 'qmcp');
                                ?></span>
                                <span class="qmcp-skills-example-text"><?php esc_html_e(
                                    'Builds a landing page from a brief, following the site\'s design system.',
                                    domain: 'qmcp',
                                ); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="qmcp-skills-field">
                    <label
                        for="qmcp-skills-content"
                        class="qmcp-skills-field-label"
                    ><?php esc_html_e('Body', domain: 'qmcp'); ?></label>
                    <div class="qmcp-skills-md-toolbar" role="toolbar" aria-label="<?php

                    esc_attr_e('Markdown formatting', domain: 'qmcp');
                    ?>">
                        <button type="button" data-md="bold" title="<?php

                        esc_attr_e('Bold', domain: 'qmcp');
                        ?>"><strong>B</strong></button>
                        <button type="button" data-md="italic" title="<?php

                        esc_attr_e('Italic', domain: 'qmcp');
                        ?>"><em>I</em></button>
                        <button type="button" data-md="heading" title="<?php

                        esc_attr_e('Heading', domain: 'qmcp');
                        ?>">H</button>
                        <button type="button" data-md="list" title="<?php

                        esc_attr_e('Bulleted list', domain: 'qmcp');
                        ?>">•</button>
                        <button type="button" data-md="code" title="<?php

                        esc_attr_e('Inline code', domain: 'qmcp');
                        ?>"><code>&lt;/&gt;</code></button>
                        <button type="button" data-md="link" title="<?php

                        esc_attr_e('Link', domain: 'qmcp');
                        ?>">🔗</button>
                    </div>
                    <div class="qmcp-skills-body-wrap">
                        <textarea
                            name="content"
                            id="qmcp-skills-content"
                            rows="20"
                            class="large-text code"
                        ><?php echo esc_textarea($content); ?></textarea>
                        <?php if ($is_new): ?>
                            <div
                                class="qmcp-skills-body-hint"
                                data-qmcp-skills-body-hint
                                aria-hidden="true"
                            >
                                <p>
                                    <span class="qmcp-skills-body-hint-emoji">🤖</span>
                                    <strong><?php esc_html_e(
                                        'Pssst, you don\'t have to write this by hand.',
                                        domain: 'qmcp',
                                    ); ?></strong>
                                </p>
                                <p><?php

                                printf(
                                    /* translators: %s: example natural-language prompt */
                                    esc_html__('Just say to your AI: %s', domain: 'qmcp'),
                                    '<em>“'
                                    . esc_html__(
                                        'Create a QMCP skill that builds landing pages from a brief.',
                                        domain: 'qmcp',
                                    )
                                    . '”</em>',
                                );
                                ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="qmcp-skills-edit-sidebar">
                <h2><?php esc_html_e('Settings', domain: 'qmcp'); ?></h2>
                <p class="qmcp-skills-checkbox-row">
                    <label>
                        <input type="checkbox" name="enable_agentic" value="1" <?php checked($enable_agentic); ?> />
                        <strong><?php esc_html_e('AI uses it automatically', domain: 'qmcp'); ?></strong>
                    </label>
                    <small class="description"><?php esc_html_e(
                        'The AI discovers this skill from its description and runs it when the task matches.',
                        domain: 'qmcp',
                    ); ?></small>
                </p>
                <p class="qmcp-skills-checkbox-row">
                    <label>
                        <input type="checkbox" name="enable_prompt" value="1" <?php checked($enable_prompt); ?> />
                        <strong><?php esc_html_e('You can invoke it manually', domain: 'qmcp'); ?></strong>
                    </label>
                    <small class="description"><?php esc_html_e(
                        'Lets you call this skill directly from your AI client, instead of waiting for the AI to pick it.',
                        domain: 'qmcp',
                    ); ?></small>
                </p>
                <div class="qmcp-skills-save-row">
                    <label for="qmcp-skills-status" class="screen-reader-text"><?php

                    esc_html_e('Status', domain: 'qmcp');
                    ?></label>
                    <select id="qmcp-skills-status" name="status">
                        <option value="publish" <?php selected($enabled, current: true); ?>><?php

                        esc_html_e('Enabled', domain: 'qmcp');
                        ?></option>
                        <option value="draft" <?php selected($enabled, current: false); ?>><?php

                        esc_html_e('Disabled', domain: 'qmcp');
                        ?></option>
                    </select>
                    <button type="submit" class="button button-primary"><?php esc_html_e(
                        'Save',
                        domain: 'qmcp',
                    ); ?></button>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
(function () {
    // Body placeholder — visible only when content is empty.
    function wireBodyHint(cm) {
        var hint = document.querySelector('[data-qmcp-skills-body-hint]');
        if (!hint || !cm) {
            return;
        }
        var update = function () {
            if (cm.getValue().length > 0) {
                hint.classList.add('is-hidden');
            } else {
                hint.classList.remove('is-hidden');
            }
        };
        cm.on('change', update);
        update();
    }

    // Title normalisation (on blur + submit).
    var titleInput = document.querySelector('input[name="title"]');
    if (titleInput) {
        var normalize = function (raw) {
            return raw
                .toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^a-z0-9_-]/g, '')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
        };
        var applyTitle = function () {
            var raw = titleInput.value;
            var normalized = normalize(raw);
            if (normalized !== raw) {
                titleInput.value = normalized;
            }
        };
        titleInput.addEventListener('blur', applyTitle);
        var form = titleInput.form;
        if (form) {
            form.addEventListener('submit', applyTitle);
        }
    }

    // Markdown toolbar — wraps the current selection (or inserts a
    // template) into the CodeMirror instance exposed as
    // window.qmcpSkillsEditor.
    function wireToolbar(cm) {
        var toolbar = document.querySelector('.qmcp-skills-md-toolbar');
        if (!toolbar || !cm) {
            return;
        }
        toolbar.addEventListener('click', function (event) {
            var btn = event.target.closest('button[data-md]');
            if (!btn) {
                return;
            }
            event.preventDefault();
            var action = btn.getAttribute('data-md');
            var selection = cm.getSelection();
            var hasSelection = selection.length > 0;
            var cursor = cm.getCursor();
            switch (action) {
                case 'bold':
                    cm.replaceSelection('**' + (hasSelection ? selection : 'bold text') + '**');
                    break;
                case 'italic':
                    cm.replaceSelection('*' + (hasSelection ? selection : 'italic text') + '*');
                    break;
                case 'code':
                    cm.replaceSelection('`' + (hasSelection ? selection : 'code') + '`');
                    break;
                case 'link':
                    cm.replaceSelection('[' + (hasSelection ? selection : 'text') + '](https://)');
                    break;
                case 'heading': {
                    var lineNo = cursor.line;
                    var line = cm.getLine(lineNo);
                    var match = line.match(/^(#{1,5})\s/);
                    var newLine;
                    if (match) {
                        newLine = '#'.repeat(match[1].length + 1) + ' ' + line.slice(match[0].length);
                        if (match[1].length >= 5) {
                            newLine = line.replace(/^#+\s/, '');
                        }
                    } else {
                        newLine = '# ' + line;
                    }
                    cm.replaceRange(newLine, { line: lineNo, ch: 0 }, { line: lineNo, ch: line.length });
                    break;
                }
                case 'list': {
                    var lineNo2 = cursor.line;
                    var line2 = cm.getLine(lineNo2);
                    var newLine2 = /^- /.test(line2) ? line2.slice(2) : '- ' + line2;
                    cm.replaceRange(newLine2, { line: lineNo2, ch: 0 }, { line: lineNo2, ch: line2.length });
                    break;
                }
            }
            cm.focus();
        });
    }

    function wireBodyExtras(cm) {
        wireToolbar(cm);
        wireBodyHint(cm);
    }

    if (window.qmcpSkillsEditor) {
        wireBodyExtras(window.qmcpSkillsEditor);
    } else {
        window.addEventListener('qmcp-skills-editor-ready', function () {
            wireBodyExtras(window.qmcpSkillsEditor);
        });
    }
})();
</script>

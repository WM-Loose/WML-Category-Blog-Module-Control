<?php
/**
 * Copyright (C) 2026 WM-Loose Webdesign & Medien.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
/**
 * @package     Joomla.Plugin
 * @subpackage  System.wmmodulecontrol
 */

namespace Joomla\Plugin\System\WmModuleControl\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Event\Module\ModuleEvent;
use Joomla\Event\SubscriberInterface;

/**
 * Controls module and module-position visibility on category blog/article views.
 *
 * Configured modules are suppressed during module rendering. If this leaves an
 * Astroid module-position wrapper empty, a small frontend cleanup removes that
 * wrapper and any now-empty Astroid column, then recalculates the widths of the
 * remaining columns in the affected row.
 */
final class WmModuleControl extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    /** Whether this request suppressed at least one configured module. */
    private bool $hasSuppressedModules = false;

    public static function getSubscribedEvents(): array
    {
        return [
            'onRenderModule' => 'onRenderModule',
            'onAfterRender'  => 'onAfterRender',
        ];
    }

    /**
     * Hide configured modules on pages using the configured category-blog Itemid.
     */
    public function onRenderModule(ModuleEvent $event): void
    {
        if (!$this->getApplication()->isClient('site')) {
            return;
        }

        $input = $this->getApplication()->getInput();

        if ($input->getCmd('option') !== 'com_content') {
            return;
        }

        $view   = $input->getCmd('view');
        $itemId = $input->getInt('Itemid');

        // Keep category blog overview pages unchanged.
        if (!$itemId || $view === 'category') {
            return;
        }

        $module = $event->getModule();

        if (!$module) {
            return;
        }

        $rules = $this->params->get('rules', []);

        if (is_object($rules)) {
            $rules = (array) $rules;
        }

        if (!is_array($rules)) {
            return;
        }

        $moduleId       = (int) ($module->id ?? 0);
        $modulePosition = trim((string) ($module->position ?? ''));

        foreach ($rules as $rule) {
            if (is_object($rule)) {
                $rule = (array) $rule;
            }

            if (!is_array($rule)) {
                continue;
            }

            $ruleModuleId       = (int) ($rule['module_id'] ?? 0);
            $ruleModulePosition = trim((string) ($rule['module_position'] ?? ''));
            $menuItemId         = (int) ($rule['menu_item_id'] ?? 0);

            if ($menuItemId < 1 || $itemId !== $menuItemId) {
                continue;
            }

            $matchesModule = $ruleModuleId > 0 && $moduleId === $ruleModuleId;
            $matchesPosition = $ruleModulePosition !== ''
                && $modulePosition !== ''
                && strcasecmp($modulePosition, $ruleModulePosition) === 0;

            if ($matchesModule || $matchesPosition) {
                // Prevent Joomla from rendering this module's content/chrome.
                $module->content = '';
                $this->hasSuppressedModules = true;
                return;
            }
        }
    }

    /**
     * Remove empty Astroid wrappers left by suppressed modules and reflow rows.
     *
     * This runs only after a configured module was actually suppressed, so
     * unrelated pages and category-blog overview pages are not modified.
     */
    public function onAfterRender(): void
    {
        if (!$this->hasSuppressedModules || !$this->getApplication()->isClient('site')) {
            return;
        }

        $input = $this->getApplication()->getInput();

        if ($input->getCmd('option') !== 'com_content' || $input->getCmd('view') === 'category') {
            return;
        }

        $script = <<<'JS'
<script>
(function () {
    'use strict';

    var positions = document.querySelectorAll('.astroid-module-position');
    var affectedColumns = new Set();
    var rowWidths = new Map();

    function hasContent(element) {
        for (var node = element.firstChild; node; node = node.nextSibling) {
            if (node.nodeType === Node.TEXT_NODE && node.textContent.trim() !== '') {
                return true;
            }

            if (node.nodeType === Node.ELEMENT_NODE && hasContent(node)) {
                return true;
            }
        }

        return false;
    }

    function rememberRow(column) {
        var row = column.parentElement;

        if (!row || !row.classList.contains('astroid-row')) {
            return;
        }

        if (!rowWidths.has(row)) {
            var widths = new Map();
            var rowWidth = row.getBoundingClientRect().width;

            Array.prototype.forEach.call(row.children, function (child) {
                if (child.classList.contains('astroid-column')) {
                    var width = child.getBoundingClientRect().width;
                    widths.set(child, rowWidth > 0 ? width / rowWidth : 0);
                }
            });

            rowWidths.set(row, widths);
        }

        affectedColumns.add(column);
    }

    // Empty Astroid position wrappers are the visible remnants seen after
    // Joomla has suppressed the module content.
    Array.prototype.forEach.call(positions, function (position) {
        if (!hasContent(position)) {
            var column = position.closest('.astroid-column');

            if (column) {
                rememberRow(column);
            }

            position.remove();
        }
    });

    // Remove only columns that were associated with an empty module position
    // and that contain no remaining text or elements with content.
    Array.from(affectedColumns)
        .sort(function (a, b) {
            return b.querySelectorAll('*').length - a.querySelectorAll('*').length;
        })
        .forEach(function (column) {
            if (!column.isConnected || hasContent(column)) {
                return;
            }

            var row = column.parentElement;
            column.remove();

            if (row && row.classList.contains('astroid-row')) {
                row.classList.add('wm-module-control-expanded-row');
            }
        });

    // Redistribute the original column widths over the columns that remain.
    // Bootstrap/Astroid mobile widths remain untouched; this rule applies only
    // at desktop layout widths (lg and above).
    rowWidths.forEach(function (widths, row) {
        if (!row.isConnected || !row.classList.contains('wm-module-control-expanded-row')) {
            return;
        }

        var remaining = Array.prototype.filter.call(row.children, function (child) {
            return child.classList.contains('astroid-column');
        });
        var total = 0;

        remaining.forEach(function (column) {
            total += widths.get(column) || 0;
        });

        if (total <= 0) {
            return;
        }

        remaining.forEach(function (column) {
            var original = widths.get(column) || 0;
            var percentage = (original / total) * 100;
            column.style.setProperty('--wm-module-control-column-width', percentage.toFixed(4) + '%');
        });
    });

    if (rowWidths.size) {
        var style = document.createElement('style');
        style.textContent = '@media (min-width: 992px) {' +
            '.wm-module-control-expanded-row > .astroid-column {' +
            'flex: 0 0 var(--wm-module-control-column-width) !important;' +
            'width: var(--wm-module-control-column-width) !important;' +
            'max-width: var(--wm-module-control-column-width) !important;' +
            '}' +
            '}';
        document.head.appendChild(style);
    }
})();
</script>
JS;

        $app  = $this->getApplication();
        $body = $app->getBody();

        if (!is_string($body) || $body === '') {
            return;
        }

        if (stripos($body, '</body>') !== false) {
            $body = preg_replace('~</body>~i', $script . "\n</body>", $body, 1);
        } else {
            $body .= $script;
        }

        $app->setBody($body);
    }
}

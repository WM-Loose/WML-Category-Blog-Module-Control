<?php
/**
 * Copyright (C) 2026 WM-Loose Webdesign & Medien.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Joomla\Plugin\System\WmModuleControl\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Event\Module\AfterCleanModuleListEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Event\SubscriberInterface;

/**
 * Controls module visibility on Category Blog/List article pages.
 * Modules are removed from Joomla's cleaned module list before rendering.
 * Optional Astroid cleanup removes empty position wrappers and columns.
 */
final class WmModuleControl extends CMSPlugin implements SubscriberInterface
{
    use DatabaseAwareTrait;

    protected $autoloadLanguage = true;

    private bool $hasSuppressedModules = false;

    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterCleanModuleList' => 'onAfterCleanModuleList',
            'onAfterRender'          => 'onAfterRender',
        ];
    }

    /** Filter modules before Joomla renders them. */
    public function onAfterCleanModuleList(AfterCleanModuleListEvent $event): void
    {
        $app = $this->getApplication();

        if (!$app->isClient('site')) {
            return;
        }

        $input = $app->getInput();
        if ($input->getCmd('option') !== 'com_content' || $input->getCmd('view') !== 'article') {
            return;
        }

        $itemId = $input->getInt('Itemid');
        $menuItem = $itemId ? $app->getMenu()->getItem($itemId) : null;
        $isSupportedMenu = $menuItem && $this->isSupportedMenuItem($menuItem);

        $articleId = $input->getInt('id');
        if (!$articleId || !$isSupportedMenu) {
            return;
        }

        $rules = $this->normaliseConfigValue($this->params->get('rules', []));
        if (!is_array($rules)) {
            return;
        }

        $excludedModules = [];
        $excludedPositions = [];

        foreach ($rules as $rule) {
            if (!is_array($rule)) continue;

            $ruleMenuIds = $this->toIntList($rule['menu_items'] ?? []);
            $singleMenuId = (int) ($rule['menu_item_id'] ?? $rule['menuitem'] ?? 0);
            if ($singleMenuId > 0) $ruleMenuIds[] = $singleMenuId;
            $matches = in_array($itemId, $ruleMenuIds, true);

            if (!$matches) continue;

            // Build exclusions per rule, then apply only that rule's article-level
            // restoration. This prevents one rule's exception from overriding
            // exclusions imposed independently by another matching rule.
            $ruleExcludedModules = $this->toIntList($rule['modules'] ?? []);
            $legacyModuleId = (int) ($rule['module_id'] ?? 0);
            if ($legacyModuleId > 0) $ruleExcludedModules[] = $legacyModuleId;

            $ruleExcludedPositions = [];
            foreach ((array) ($rule['positions'] ?? []) as $positionRule) {
                if (is_object($positionRule)) $positionRule = (array) $positionRule;
                if (is_array($positionRule) && !empty($positionRule['position'])) {
                    $ruleExcludedPositions[] = trim((string) $positionRule['position']);
                } elseif (is_string($positionRule) && trim($positionRule) !== '') {
                    $ruleExcludedPositions[] = trim($positionRule);
                }
            }
            $legacyPosition = trim((string) ($rule['module_position'] ?? ''));
            if ($legacyPosition !== '') $ruleExcludedPositions[] = $legacyPosition;

            $articleExclusions = $this->toIntList($rule['article_exclusions'] ?? []);
            if (in_array($articleId, $articleExclusions, true)) {
                $restoreModules = [];
                $restorePositions = [];
                foreach ((array) ($rule['restore_targets'] ?? []) as $restoreTarget) {
                    $restoreTarget = trim((string) $restoreTarget);
                    if (preg_match('/^module:(\d+)$/', $restoreTarget, $match)) {
                        $restoreModules[] = (int) $match[1];
                    } elseif (str_starts_with($restoreTarget, 'position:')) {
                        $position = trim(substr($restoreTarget, 9));
                        if ($position !== '') $restorePositions[] = $position;
                    }
                }
                $ruleExcludedModules = array_values(array_diff($ruleExcludedModules, $restoreModules));
                $ruleExcludedPositions = array_values(array_diff($ruleExcludedPositions, $restorePositions));
            }

            $excludedModules = array_merge($excludedModules, $ruleExcludedModules);
            $excludedPositions = array_merge($excludedPositions, $ruleExcludedPositions);
        }

        $excludedModules = array_values(array_unique(array_filter($excludedModules)));
        $excludedPositions = array_values(array_unique(array_filter($excludedPositions)));

        if (!$excludedModules && !$excludedPositions) return;

        $modules = $event->getModules();
        $filteredModules = array_values(array_filter(
            $modules,
            static function ($module) use ($excludedModules, $excludedPositions): bool {
                $moduleId = isset($module->id) ? (int) $module->id : 0;
                $position = isset($module->position) ? trim((string) $module->position) : '';

                if ($moduleId > 0 && in_array($moduleId, $excludedModules, true)) {
                    return false;
                }
                if ($position !== '' && in_array($position, $excludedPositions, true)) {
                    return false;
                }
                return true;
            }
        ));

        if (count($filteredModules) !== count($modules)) {
            $event->updateModules($filteredModules);
            $this->hasSuppressedModules = true;
        }
    }

    /** Remove empty Astroid wrappers left by module-list filtering. */
    public function onAfterRender(): void
    {
        if (!$this->hasSuppressedModules || !$this->getApplication()->isClient('site')) {
            return;
        }

        $input = $this->getApplication()->getInput();
        if ($input->getCmd('option') !== 'com_content' || $input->getCmd('view') !== 'article') {
            return;
        }

        $app = $this->getApplication();
        $body = $app->getBody();
        if (!is_string($body) || $body === '') {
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
            if (node.nodeType === Node.TEXT_NODE && node.textContent.trim() !== '') return true;
            if (node.nodeType === Node.ELEMENT_NODE && hasContent(node)) return true;
        }
        return false;
    }

    function rememberRow(column) {
        var row = column.parentElement;
        if (!row || !row.classList.contains('astroid-row')) return;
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

    Array.prototype.forEach.call(positions, function (position) {
        if (!hasContent(position)) {
            var column = position.closest('.astroid-column');
            if (column) rememberRow(column);
            position.remove();
        }
    });

    Array.from(affectedColumns)
        .sort(function (a, b) { return b.querySelectorAll('*').length - a.querySelectorAll('*').length; })
        .forEach(function (column) {
            if (!column.isConnected || hasContent(column)) return;
            var row = column.parentElement;
            column.remove();
            if (row && row.classList.contains('astroid-row')) row.classList.add('wm-module-control-expanded-row');
        });

    rowWidths.forEach(function (widths, row) {
        if (!row.isConnected || !row.classList.contains('wm-module-control-expanded-row')) return;
        var remaining = Array.prototype.filter.call(row.children, function (child) {
            return child.classList.contains('astroid-column');
        });
        var total = 0;
        remaining.forEach(function (column) { total += widths.get(column) || 0; });
        if (total <= 0) return;
        remaining.forEach(function (column) {
            var percentage = ((widths.get(column) || 0) / total) * 100;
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
            '}' + '}';
        document.head.appendChild(style);
    }
})();
</script>
JS;

        if (stripos($body, '</body>') !== false) {
            $body = preg_replace('~</body>~i', $script . "\n</body>", $body, 1);
        } else {
            $body .= $script;
        }
        $app->setBody($body);
    }

    private function isSupportedMenuItem(object $menuItem): bool
    {
        if (($menuItem->type ?? '') !== 'component' || empty($menuItem->link)) {
            return false;
        }
        $query = parse_url((string) $menuItem->link, PHP_URL_QUERY);
        if (!$query) return false;
        parse_str($query, $parameters);
        if (($parameters['option'] ?? '') !== 'com_content' || ($parameters['view'] ?? '') !== 'category') {
            return false;
        }
        return in_array(($parameters['layout'] ?? 'default'), ['blog', 'default', 'list'], true);
    }

    private function normaliseConfigValue(mixed $value): mixed
    {
        if (is_object($value)) $value = get_object_vars($value);
        if (is_array($value)) {
            foreach ($value as $key => $item) $value[$key] = $this->normaliseConfigValue($item);
        }
        return $value;
    }

    private function toIntList(mixed $value): array
    {
        if (is_object($value)) $value = get_object_vars($value);
        if (!is_array($value)) $value = ($value === null || $value === '') ? [] : [$value];
        return array_values(array_unique(array_filter(array_map('intval', $value), static fn ($id) => $id > 0)));
    }
}
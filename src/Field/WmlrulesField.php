<?php
/**
 * Copyright (C) 2026 WM-Loose Webdesign & Medien.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Joomla\Plugin\System\WmModuleControl\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\Field\SubformField;
use Joomla\CMS\Language\Text;

/**
 * Renders the repeatable module rules as a full-width field.
 * The standard Joomla renderField() wrapper creates a separate label column;
 * this field owns its markup so the heading sits above the rule editor.
 */
final class WmlrulesField extends SubformField
{
    protected $type = 'Wmlrules';

    public function renderField($options = []): string
    {
        $heading = Text::_('PLG_SYSTEM_WMMODULECONTROL_RULES_LABEL');
        $description = trim((string) $this->getAttribute('description', ''));
        $description = $description !== '' ? Text::_($description) : '';

        $html = '<section class="wml-module-rules w-100">';
        $html .= '<h3 class="h4 mb-3">' . $this->escape($heading) . '</h3>';

        if ($description !== '') {
            $html .= '<p class="mb-3">' . $this->escape($description) . '</p>';
        }

        $html .= '<div class="wml-module-rules__editor w-100">' . $this->getInput() . '</div>';
        $html .= $this->renderOverview();
        $html .= '</section>';

        return $html;
    }

    /** Render a read-only overview of the currently saved/loaded rules. */
    private function renderOverview(): string
    {
        $rules = $this->normalise($this->value);
        if (is_string($rules)) {
            $decoded = json_decode($rules, true);
            if (json_last_error() === JSON_ERROR_NONE) $rules = $decoded;
        }
        if (is_object($rules)) $rules = get_object_vars($rules);
        if (!is_array($rules)) $rules = [];

        // Some Joomla subform values wrap repeatable rows in a "row" key.
        if (isset($rules['row']) && is_array($rules['row'])) $rules = $rules['row'];
        $rules = array_values(array_filter($rules, 'is_array'));

        $html = '<details class="wml-rule-overview mt-4">';
        $html .= '<summary class="wml-rule-overview__summary">' . $this->escape(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_TITLE')) . '</summary>';
        $html .= '<div class="wml-rule-overview__content">';
        $html .= '<p class="wml-rule-overview__intro">' . $this->escape(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_DESC')) . '</p>';

        if (!$rules) {
            $html .= '<p class="alert alert-info mb-0">' . $this->escape(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_EMPTY')) . '</p>';
        } else {
            foreach ($rules as $index => $rule) {
                $html .= $this->renderRuleCard($rule, $index + 1);
            }
        }

        $html .= '</div></details>';
        $html .= '<style>
.wml-rule-overview{border:1px solid var(--border-color,#dfe3e7);border-radius:8px;background:var(--card-bg,#fff);overflow:hidden}
.wml-rule-overview__summary{cursor:pointer;list-style:none;padding:14px 18px;font-weight:600;color:var(--body-color,#27313b);display:flex;align-items:center;gap:10px}
.wml-rule-overview__summary::-webkit-details-marker{display:none}
.wml-rule-overview__summary:before{content:"＋";color:#1aa4e0;font-size:18px;font-weight:700}
.wml-rule-overview[open]>.wml-rule-overview__summary:before{content:"−"}
.wml-rule-overview__content{padding:0 18px 18px;border-top:1px solid var(--border-color,#dfe3e7)}
.wml-rule-overview__intro{margin:14px 0;color:var(--text-muted,#68737d)}
.wml-rule-card{border:1px solid var(--border-color,#dfe3e7);border-radius:7px;margin-top:14px;overflow:hidden}
.wml-rule-card__head{background:var(--atum-bg-dark,#f3f6f8);padding:10px 14px;font-weight:600}
.wml-rule-card__body{padding:14px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
.wml-rule-card__group{min-width:0}.wml-rule-card__label{font-size:.82rem;font-weight:700;color:var(--text-muted,#68737d);margin-bottom:5px;text-transform:uppercase;letter-spacing:.025em}
.wml-rule-card__group ul{margin:0;padding-left:18px}.wml-rule-card__group li{margin:3px 0;overflow-wrap:anywhere}
.wml-rule-card__exception{border-left:3px solid #1aa4e0;padding-left:10px}.wml-rule-card__none{color:var(--text-muted,#68737d);font-style:italic}
</style>';
        return $html;
    }

    private function renderRuleCard(array $rule, int $number): string
    {
        $menuIds = $this->intList($rule['menu_items'] ?? []);
        $moduleIds = $this->intList($rule['modules'] ?? []);
        $articleIds = $this->intList($rule['article_exclusions'] ?? []);
        $restoreTargets = is_array($rule['restore_targets'] ?? null) ? $rule['restore_targets'] : [];
        $positions = [];
        foreach ((array) ($rule['positions'] ?? []) as $position) {
            if (is_object($position)) $position = get_object_vars($position);
            if (is_array($position)) $position = $position['position'] ?? '';
            $position = trim((string) $position);
            if ($position !== '') $positions[] = $position;
        }

        $menus = $this->lookupTitles('#__menu', 'id', 'title', $menuIds, 'client_id = 0');
        $modules = $this->lookupTitles('#__modules', 'id', 'title', $moduleIds, 'client_id = 0');
        $articles = $this->lookupTitles('#__content', 'id', 'title', $articleIds);

        $restoreLabels = [];
        $restoreModuleIds = [];
        $restorePositions = [];
        foreach ($restoreTargets as $target) {
            $target = trim((string) $target);
            if (preg_match('/^module:(\d+)$/', $target, $match)) $restoreModuleIds[] = (int) $match[1];
            elseif (str_starts_with($target, 'position:')) $restorePositions[] = trim(substr($target, 9));
        }
        $restoreModuleTitles = $this->lookupTitles('#__modules', 'id', 'title', $restoreModuleIds, 'client_id = 0');
        foreach ($restoreModuleTitles as $id => $title) $restoreLabels[] = $title . ' (' . $id . ')';
        foreach ($restorePositions as $position) if ($position !== '') $restoreLabels[] = 'Position: ' . $position;

        $html = '<article class="wml-rule-card">';
        $html .= '<div class="wml-rule-card__head">' . $this->escape(Text::sprintf('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_RULE', $number)) . '</div>';
        $html .= '<div class="wml-rule-card__body">';
        $html .= $this->overviewGroup(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_MENUS'), array_values($menus));
        $html .= $this->overviewGroup(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_MODULES'), array_map(static fn($id, $title) => $title . ' (' . $id . ')', array_keys($modules), array_values($modules)));
        $html .= $this->overviewGroup(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_POSITIONS'), array_values(array_unique($positions)));
        $html .= $this->overviewGroup(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_ARTICLES'), array_values($articles), true);
        $html .= $this->overviewGroup(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_RESTORED'), $restoreLabels, true);
        $html .= '</div></article>';
        return $html;
    }

    private function overviewGroup(string $label, array $items, bool $exception = false): string
    {
        $class = 'wml-rule-card__group' . ($exception ? ' wml-rule-card__exception' : '');
        $html = '<div class="' . $class . '"><div class="wml-rule-card__label">' . $this->escape($label) . '</div>';
        if (!$items) return $html . '<div class="wml-rule-card__none">' . $this->escape(Text::_('PLG_SYSTEM_WMMODULECONTROL_OVERVIEW_NONE')) . '</div></div>';
        $html .= '<ul>';
        foreach ($items as $item) $html .= '<li>' . $this->escape((string) $item) . '</li>';
        return $html . '</ul></div>';
    }

    private function lookupTitles(string $table, string $key, string $title, array $ids, string $extraWhere = ''): array
    {
        if (!$ids) return [];
        try {
            $db = \Joomla\CMS\Factory::getContainer()->get(\Joomla\Database\DatabaseInterface::class);
            $query = $db->getQuery(true)->select([$db->quoteName($key), $db->quoteName($title)])->from($db->quoteName($table))->whereIn($db->quoteName($key), $ids);
            if ($extraWhere !== '') $query->where($extraWhere);
            $db->setQuery($query);
            $result = [];
            foreach ($db->loadObjectList() as $row) $result[(int) $row->{$key}] = (string) $row->{$title};
            return $result;
        } catch (\Throwable $exception) {
            return [];
        }
    }

    private function intList(mixed $value): array
    {
        if (is_object($value)) $value = get_object_vars($value);
        if (!is_array($value)) $value = ($value === null || $value === '') ? [] : [$value];
        return array_values(array_unique(array_filter(array_map('intval', $value), static fn($id) => $id > 0)));
    }

    private function normalise(mixed $value): mixed
    {
        if (is_object($value)) $value = get_object_vars($value);
        if (is_array($value)) foreach ($value as $key => $item) $value[$key] = $this->normalise($item);
        return $value;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

}
<?php
/** Copyright (C) 2026 WM-Loose Webdesign & Medien. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Joomla\Plugin\System\WmModuleControl\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\Database\DatabaseInterface;

/** Article selector for categories assigned to the rule's selected Category Blog/List menu items. */
final class ArticleexclusionsField extends ListField
{
    protected $type = 'Articleexclusions';

    protected function getOptions(): array
    {
        $options = parent::getOptions();
        $menuIds = $this->toIntList($this->form?->getValue('menu_items'));
        if (!$menuIds) return $options;

        try {
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $menuQuery = $db->getQuery(true)
                ->select([$db->quoteName('id'), $db->quoteName('link')])
                ->from($db->quoteName('#__menu'))
                ->where($db->quoteName('client_id') . ' = 0')
                ->where($db->quoteName('published') . ' = 1')
                ->whereIn($db->quoteName('id'), $menuIds);
            $db->setQuery($menuQuery);
            $categoryIds = [];
            foreach ($db->loadObjectList() as $menu) {
                $queryString = parse_url(html_entity_decode((string) $menu->link, ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY);
                if (!$queryString) continue;
                parse_str($queryString, $params);
                if (($params['option'] ?? '') !== 'com_content' || ($params['view'] ?? '') !== 'category') continue;
                $layout = $params['layout'] ?? 'default';
                if (!in_array($layout, ['blog', 'default', 'list'], true)) continue;
                $categoryId = (int) ($params['id'] ?? 0);
                if ($categoryId > 0) $categoryIds[$categoryId] = true;
            }
            if (!$categoryIds) return $options;

            $categoryQuery = $db->getQuery(true)
                ->select([$db->quoteName('id'), $db->quoteName('lft'), $db->quoteName('rgt')])
                ->from($db->quoteName('#__categories'))
                ->where($db->quoteName('extension') . ' = ' . $db->quote('com_content'))
                ->whereIn($db->quoteName('id'), array_keys($categoryIds));
            $db->setQuery($categoryQuery);
            $bounds = $db->loadObjectList();
            if (!$bounds) return $options;

            $conditions = [];
            foreach ($bounds as $category) {
                $conditions[] = '(' . $db->quoteName('cat.lft') . ' >= ' . (int) $category->lft
                    . ' AND ' . $db->quoteName('cat.rgt') . ' <= ' . (int) $category->rgt . ')';
            }
            $articleQuery = $db->getQuery(true)
                ->select([$db->quoteName('content.id', 'value'), $db->quoteName('content.title', 'title'), $db->quoteName('cat.title', 'category_title')])
                ->from($db->quoteName('#__content', 'content'))
                ->innerJoin($db->quoteName('#__categories', 'cat') . ' ON ' . $db->quoteName('cat.id') . ' = ' . $db->quoteName('content.catid'))
                ->where($db->quoteName('cat.extension') . ' = ' . $db->quote('com_content'))
                ->where('(' . implode(' OR ', $conditions) . ')')
                ->order($db->quoteName('cat.lft') . ' ASC, ' . $db->quoteName('content.title') . ' ASC');
            $db->setQuery($articleQuery);
            foreach ($db->loadObjectList() as $article) {
                $options[] = (object) [
                    'value' => (string) $article->value,
                    'text' => (string) $article->title . ' – ' . (string) $article->category_title . ' (' . (int) $article->value . ')',
                ];
            }
        } catch (\Throwable $exception) {
            // Fail safely without exposing unrelated articles.
        }
        return $options;
    }

    private function toIntList(mixed $value): array
    {
        if (is_object($value)) $value = get_object_vars($value);
        if (!is_array($value)) $value = ($value === null || $value === '') ? [] : [$value];
        return array_values(array_unique(array_filter(array_map('intval', $value), static fn ($id) => $id > 0)));
    }
}
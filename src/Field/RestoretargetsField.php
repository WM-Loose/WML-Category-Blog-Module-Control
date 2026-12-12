<?php
/** Copyright (C) 2026 WM-Loose Webdesign & Medien. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Joomla\Plugin\System\WmModuleControl\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\Database\DatabaseInterface;

/** Selects only the modules and positions excluded by this rule. */
final class RestoretargetsField extends ListField
{
    protected $type = 'Restoretargets';

    protected function getOptions(): array
    {
        $options = parent::getOptions();
        $moduleIds = $this->toIntList($this->form?->getValue('modules'));

        if ($moduleIds) {
            try {
                $db = Factory::getContainer()->get(DatabaseInterface::class);
                $query = $db->getQuery(true)
                    ->select([$db->quoteName('id'), $db->quoteName('title')])
                    ->from($db->quoteName('#__modules'))
                    ->where($db->quoteName('client_id') . ' = 0')
                    ->whereIn($db->quoteName('id'), $moduleIds)
                    ->order($db->quoteName('title') . ' ASC');
                $db->setQuery($query);
                foreach ($db->loadObjectList() as $module) {
                    $options[] = (object) [
                        'value' => 'module:' . (int) $module->id,
                        'text'  => 'Modul: ' . (string) $module->title . ' (' . (int) $module->id . ')',
                    ];
                }
            } catch (\Throwable $exception) {
                // Leave the field empty rather than interrupting plugin configuration.
            }
        }

        $positions = $this->form?->getValue('positions');
        if (is_object($positions)) $positions = get_object_vars($positions);
        foreach ((array) $positions as $position) {
            if (is_object($position)) $position = get_object_vars($position);
            if (is_array($position)) $position = $position['position'] ?? '';
            $position = trim((string) $position);
            if ($position !== '') {
                $options[] = (object) [
                    'value' => 'position:' . $position,
                    'text'  => 'Position: ' . $position,
                ];
            }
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
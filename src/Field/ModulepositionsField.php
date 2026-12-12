<?php
/** Copyright (C) 2026 WM-Loose Webdesign & Medien. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Joomla\Plugin\System\WmModuleControl\Field;
\defined('_JEXEC') or die;
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
final class ModulepositionsField extends ListField
{
    protected $type = 'Modulepositions';
    protected function getOptions(): array
    {
        $positions = [];
        $templateRoot = JPATH_SITE . '/templates';
        foreach (Folder::folders($templateRoot) as $template) {
            $manifest = $templateRoot . '/' . $template . '/templateDetails.xml';
            if (!is_file($manifest) || !is_readable($manifest)) continue;
            $xml = simplexml_load_file($manifest);
            if ($xml === false || !isset($xml->positions->position)) continue;
            foreach ($xml->positions->position as $position) {
                $name = trim((string) $position);
                if ($name !== '') $positions[$name] = $name;
            }
        }
        try {
            $db = Factory::getDbo();
            $query = $db->getQuery(true)->select('DISTINCT ' . $db->quoteName('position'))->from($db->quoteName('#__modules'))
                ->where($db->quoteName('client_id') . ' = 0')->where($db->quoteName('position') . ' <> ' . $db->quote(''));
            $db->setQuery($query);
            foreach ((array) $db->loadColumn() as $name) {
                $name = trim((string) $name);
                if ($name !== '') $positions[$name] = $name;
            }
        } catch (\Throwable $exception) {
            // Keep template manifest positions if the database lookup is unavailable.
        }
        natcasesort($positions);
        $options = [(object) ['value' => '', 'text' => Text::_('PLG_SYSTEM_WMMODULECONTROL_NO_POSITION')]];
        foreach ($positions as $name) $options[] = (object) ['value' => $name, 'text' => $name];
        return $options;
    }
}

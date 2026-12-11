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

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Event\Module\ModuleEvent;
use Joomla\Event\SubscriberInterface;

/**
 * Controls module visibility on category blog and article views.
 *
 * A configured module is allowed on the selected category-blog menu item.
 * When Joomla carries that menu Itemid into an individual article view,
 * the module output is cleared before Joomla applies the module chrome.
 */
final class WmModuleControl extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array
    {
        return [
            'onRenderModule' => 'onRenderModule',
        ];
    }

    /**
     * Hide configured modules outside the selected category-blog view.
     */
    public function onRenderModule(ModuleEvent $event): void
    {
        if (!$this->getApplication()->isClient('site')) {
            return;
        }

        $app = $this->getApplication();
        $input = $app->getInput();

        if ($input->getCmd('option') !== 'com_content') {
            return;
        }

        $view = $input->getCmd('view');
        $itemId = $input->getInt('Itemid');

        if (!$itemId || $view === 'category') {
            return;
        }

        $module = $event->getModule();

        if (!$module || empty($module->id)) {
            return;
        }

        $rules = $this->params->get('rules', []);

        if (is_object($rules)) {
            $rules = (array) $rules;
        }

        if (!is_array($rules)) {
            return;
        }

        foreach ($rules as $rule) {
            if (is_object($rule)) {
                $rule = (array) $rule;
            }

            if (!is_array($rule)) {
                continue;
            }

            $moduleId = (int) ($rule['module_id'] ?? 0);
            $menuItemId = (int) ($rule['menu_item_id'] ?? 0);

            if ($moduleId > 0 && $menuItemId > 0
                && (int) $module->id === $moduleId
                && $itemId === $menuItemId
            ) {
                // Empty content prevents Joomla from outputting the module
                // and its template module chrome.
                $module->content = '';
                return;
            }
        }
    }
}

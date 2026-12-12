<?php
/** Copyright (C) 2026 WM-Loose Webdesign & Medien. SPDX-License-Identifier: GPL-2.0-or-later */
defined('_JEXEC') or die;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Joomla\Plugin\System\WmModuleControl\Extension\WmModuleControl;
return new class implements ServiceProviderInterface {
    public function register(Container $container): void {
        $container->set(PluginInterface::class, function (Container $container) {
            $plugin = new WmModuleControl((array) PluginHelper::getPlugin('system', 'wmmodulecontrol'), $container->get(DispatcherInterface::class));
            $plugin->setApplication(Factory::getApplication());
            $plugin->setDatabase($container->get(DatabaseInterface::class));
            return $plugin;
        });
    }
};

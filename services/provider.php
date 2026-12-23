<?php
defined('_JEXEC') or die;

use Hcc\Plugin\Aiassistant\Hcc\Extension\Hcc;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class implements ServiceProviderInterface {
	public function register(Container $container): void
	{
		$container->set(PluginInterface::class, static function (Container $container) {
			return new Hcc($container->get(DispatcherInterface::class), (array) PluginHelper::getPlugin('aiassistant', 'hcc'));
		});
	}
};

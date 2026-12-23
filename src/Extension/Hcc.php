<?php
namespace Hcc\Plugin\Aiassistant\Hcc\Extension;

defined('_JEXEC') or die;

use Hcc\Plugin\Aiassistant\Hcc\Service\HccIntegration;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\EventInterface;
use Joomla\Event\SubscriberInterface;

final class Hcc extends CMSPlugin implements SubscriberInterface
{
	public static function getSubscribedEvents(): array
	{
		return [
			'onAiAssistantPrepare' => 'prepare',
			'onAiAssistantValidate' => 'validate',
		];
	}

	private function integration(): HccIntegration
	{
		$integration = new HccIntegration();
		$integration->configure(
			(bool) $this->params->get('agenda_enabled', 1),
			(string) $this->params->get('preferred_host', 'opensource.hcc.nl'),
			(int) $this->params->get('cache_seconds', 900)
		);
		return $integration;
	}

	public function prepare(EventInterface $event): void
	{
		if ($event->getArgument('reply') !== null) {
			return;
		}
		$result = $this->integration()->prepare(
			(array) $event->getArgument('messages'),
			(string) $event->getArgument('language'),
			(string) $event->getArgument('webApiKey')
		);
		$instructions = (string) $this->params->get('instructions', '');
		$context = (string) $event->getArgument('context');
		$event->setArgument('context', $context . "\n" . $instructions . "\n" . $result['context']);
		if ($result['reply'] !== null) {
			$event->setArgument('reply', $result['reply']);
		}
	}

	public function validate(EventInterface $event): void
	{
		$event->setArgument('reply', $this->integration()->validate(
			(string) $event->getArgument('reply'),
			(string) $event->getArgument('language')
		));
	}
}

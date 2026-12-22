<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Service\Settings;
use Symfony\Component\Console\ConsoleEvents;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Twig\Environment;
use Twig\Extension\CoreExtension;

class AppListener implements EventSubscriberInterface
{
    public function __construct(
        private readonly ParameterBagInterface $parameterBag,
        private readonly Environment $twig,
        private readonly Settings $settings,
    ) {
    }

    protected function defineConstants(): void
    {
        if (defined('BASE_PATH')) {
            return;
        }

        define('IS_WINDOWS', strtoupper(substr(PHP_OS, 0, 3)) === 'WIN');
        define('BASE_PATH', realpath($this->parameterBag->get('kernel.project_dir')));

        define('PRODUCT_IMAGES_PATH', $this->parameterBag->get('paths.product_images'));
        define('PRODUCT_IMAGES_SUBDIR', $this->parameterBag->get('product_images_subdir'));
    }

    public function onRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $this->twig->getExtension(CoreExtension::class)->setTimezone(
            $this->settings->get(Settings::TIMEZONE)
        );

        $this->defineConstants();
    }

    public function onCommand(): void
    {
        $this->defineConstants();
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onRequest'],
            ConsoleEvents::COMMAND => ['onCommand'],
        ];
    }
}

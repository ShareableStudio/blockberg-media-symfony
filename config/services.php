<?php

/**
 * This file is part of Blockberg Media.
 *
 * @copyright 2026 Shareable.Studio
 * @author    Yang <yang@shareable.studio>
 * @link      https://blockberg.dev
 * @license   MIT (see LICENSE)
 */

declare(strict_types=1);

use Blockberg\Media\Config;
use Blockberg\Media\MediaLibrary;
use Blockberg\Media\Symfony\ConfigFactory;
use Blockberg\Media\Symfony\MediaController;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\param;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_iterator;

// An application that needs more, such as a folder for each user, defines Blockberg\Media\Config itself.
return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    // Not shared: a worker serves many users, and a Config may depend on the one signed in.
    $services->set(Config::class)
        ->factory([ConfigFactory::class, 'create'])
        ->share(false)
        ->args([
            param('blockberg_media.folder'),
            param('blockberg_media.url'),
            param('blockberg_media.access'),
            param('blockberg_media.options'),
            service('security.authorization_checker'),
            service('security.csrf.token_manager'),
            service('event_dispatcher'),
            tagged_iterator('blockberg_media.floe'),
        ]);
    $services->set(MediaLibrary::class)->share(false)->args([service(Config::class)]);
    $services->set(MediaController::class)->share(false)->args([service(MediaLibrary::class)])->public()->tag('controller.service_arguments');
};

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

use Blockberg\Media\Symfony\MediaController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

// Add a `prefix` where it is imported to move it, for example below /admin and its firewall.
return static function (RoutingConfigurator $routes): void {
    $routes->add('blockberg_media', '/blockberg-media')->controller(MediaController::class)->methods(['GET', 'POST']);
};

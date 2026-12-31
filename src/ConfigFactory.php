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

namespace Blockberg\Media\Symfony;

use Blockberg\Media\Access\DenyAll;
use Blockberg\Media\Config;
use Blockberg\Media\Floe\Floe;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

/** @internal */
final class ConfigFactory
{
    /**
     * @param array<string, mixed> $options
     * @param iterable<Floe>     $floes
     */
    public static function create(
        string $folder,
        string $url,
        ?string $attribute,
        array $options,
        AuthorizationCheckerInterface $checker,
        CsrfTokenManagerInterface $tokens,
        EventDispatcherInterface $events,
        iterable $floes,
    ): Config {
        return new Config(...$options + [
            'folder' => $folder,
            'url' => $url,
            'access' => $attribute === null ? new DenyAll() : new SecurityAccess($checker, $attribute),
            'csrf' => new SecurityCsrf($tokens),
            'events' => $events,
            'floes' => iterator_to_array($floes, false),
        ]);
    }
}

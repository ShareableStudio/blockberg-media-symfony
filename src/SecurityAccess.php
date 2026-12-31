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

use Blockberg\Media\Access\Access;
use Blockberg\Media\Access\Permission;
use Blockberg\Media\Storage\StoragePath;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

/** Asks a security attribute of the application. For a `Config` of your own too. */
final class SecurityAccess implements Access
{
    public function __construct(
        private readonly AuthorizationCheckerInterface $checker,
        private readonly string $attribute,
    ) {
    }

    public function allows(Permission $permission, StoragePath $path): bool
    {
        return $this->checker->isGranted($this->attribute, new MediaAccess($permission, $path));
    }
}

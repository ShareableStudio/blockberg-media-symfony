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

use Blockberg\Media\Access\Permission;
use Blockberg\Media\Storage\StoragePath;

/** What a voter is asked about: may the user do this, there? */
final class MediaAccess
{
    public function __construct(
        public readonly Permission $permission,
        public readonly StoragePath $path,
    ) {
    }
}

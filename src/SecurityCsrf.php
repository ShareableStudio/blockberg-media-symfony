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

use Blockberg\Media\Security\Csrf;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

/** The token manager of Symfony. For a `Config` of your own too. */
final class SecurityCsrf implements Csrf
{
    private const ID = 'blockberg_media';

    public function __construct(
        private readonly CsrfTokenManagerInterface $tokens,
    ) {
    }

    public function token(): string
    {
        return $this->tokens->getToken(self::ID)->getValue();
    }

    public function check(string $token): bool
    {
        return $this->tokens->isTokenValid(new CsrfToken(self::ID, $token));
    }
}

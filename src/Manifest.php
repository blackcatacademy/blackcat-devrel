<?php

declare(strict_types=1);

namespace BlackCat\Devrel;

/**
 * Auto-generated descriptor stub to anchor blackcat-devrel source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-devrel';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'See ECOSYSTEM.md for canonical role description.',
            'integrations' => 'Documented in ECOSYSTEM.md integrations column.',
            'status' => 'bootstrap',
        ];
    }
}

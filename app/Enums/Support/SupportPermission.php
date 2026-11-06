<?php

namespace App\Enums\Support;

/** Permisos del módulo de soporte. Los clientes NO necesitan permiso. */
final class SupportPermission
{
    public const AGENT = 'support.agent';
    public const MANAGE = 'support.manage';
    public const REPORTS = 'support.reports';
    public const SETTINGS = 'support.settings';

    public static function all(): array
    {
        return [self::AGENT, self::MANAGE, self::REPORTS, self::SETTINGS];
    }
}

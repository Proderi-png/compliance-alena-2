<?php

namespace App\Enums\Support;

enum TicketStatus: string
{
    case Open = 'open';
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case WaitingCustomer = 'waiting_customer';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Abierto',
            self::Assigned => 'Asignado',
            self::InProgress => 'En proceso',
            self::WaitingCustomer => 'En espera del cliente',
            self::Resolved => 'Resuelto',
            self::Closed => 'Cerrado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Open => 'warning',
            self::Assigned, self::InProgress => 'info',
            self::WaitingCustomer => 'gray',
            self::Resolved => 'success',
            self::Closed => 'gray',
        };
    }

    /** Estados en los que el ticket sigue en manos del equipo. */
    public static function active(): array
    {
        return [self::Open, self::Assigned, self::InProgress, self::WaitingCustomer];
    }

    public static function values(): array
    {
        return array_map(fn (self $s) => $s->value, self::cases());
    }
}

<?php

namespace App\Services\Support;

use App\Enums\Support\TicketStatus;
use App\Models\Support\Message;
use App\Models\Support\Ticket;
use Illuminate\Support\Collection;

/**
 * Punto único de notificaciones por correo del módulo de soporte.
 *
 * ESQUELETO: los métodos están vacíos a propósito; el bloque 6 del plan los implementa
 * (correos en cola, sin romper el flujo si el envío falla). Las firmas ya son las definitivas.
 */
class TicketNotificationService
{
    /** Confirmación al cliente con el código del ticket. */
    public function ticketCreated(Ticket $ticket): void
    {
    }

    /** Aviso a TODOS los usuarios con support.agent / support.manage (menos el solicitante). */
    public function newUnassigned(Ticket $ticket): void
    {
    }

    /** Al cliente: quién atiende su ticket. */
    public function ticketAssigned(Ticket $ticket): void
    {
    }

    /** Al cliente: cambio de estado (resuelto, cerrado y reabierto tienen su propio correo). */
    public function statusChanged(Ticket $ticket, TicketStatus $from): void
    {
    }

    /** A la contraparte de quien responde. Nunca se llama para notas internas. */
    public function newReply(Ticket $ticket, Message $message): void
    {
    }

    /** Al cliente: resuelto, con la fecha límite para responder y aviso de calificación. */
    public function ticketResolved(Ticket $ticket): void
    {
    }

    /** Al agente asignado (o a todos los agentes si no hay asignado). */
    public function ticketReopened(Ticket $ticket): void
    {
    }

    /** Al cliente: cerrado (por tiempo, spam, duplicado o administrativo). */
    public function ticketClosed(Ticket $ticket): void
    {
    }

    /** Al cliente, antes del cierre automático. */
    public function closeReminder(Ticket $ticket): void
    {
    }

    /** A los supervisores: tickets sin asignar pasado el umbral. */
    public function unassignedEscalation(Collection $tickets): void
    {
    }

    /** A los agentes: resumen horario de tickets que siguen sin asignar. */
    public function unassignedDigest(Collection $tickets): void
    {
    }

    /** A los supervisores: un ticket superó el máximo de reaperturas. */
    public function tooManyReopens(Ticket $ticket): void
    {
    }

    /** A los agentes: tickets huérfanos tras quitarle support.agent a alguien. */
    public function ticketsOrphaned(Collection $tickets): void
    {
    }
}

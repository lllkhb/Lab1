<?php

namespace App\Policies;

use App\Models\Flight;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('tickets.view-own') || $user->can('tickets.view-all');
    }

    public function view(User $user, Ticket $ticket): Response
    {
        if ($user->can('tickets.view-all')) {
            return Response::allow();
        }

        return $user->can('tickets.view-own') && (int) $ticket->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Це не ваш квиток.');
    }

    public function create(User $user, Flight $flight): Response
    {
        if (!$user->can('tickets.buy')) {
            return Response::deny('Купувати квитки можуть лише пасажири.');
        }

        if ($flight->hasDeparted()) {
            return Response::deny('Рейс уже вилетів — продаж квитків закрито.');
        }

        return $flight->tariffs()->exists()
            ? Response::allow()
            : Response::deny('Для цього рейсу ще немає тарифів.');
    }
}

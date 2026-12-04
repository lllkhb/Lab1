@extends('layouts.app')
@section('title', 'Квитки')
@section('content')
    <h1>@can('tickets.view-all') Продані квитки @else Мої квитки @endcan</h1>

    <table>
        <thead>
        <tr>
            <th>№</th><th>Рейс</th><th>Виліт</th><th>Тариф</th><th>Місце</th><th>Ціна</th>
            @can('tickets.view-all')<th>Покупець</th>@endcan
        </tr>
        </thead>
        <tbody>
        @forelse ($tickets as $ticket)
            <tr>
                <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->id }}</a></td>
                <td>{{ $ticket->flight->departure_airport }} → {{ $ticket->flight->arrival_airport }}</td>
                <td>{{ $ticket->flight->departure_date->format('d.m.Y') }} {{ substr($ticket->flight->departure_time, 0, 5) }}</td>
                <td>{{ $ticket->tariff->name }}</td>
                <td>{{ $ticket->seat_number }}</td>
                <td>{{ number_format($ticket->price, 2, '.', ' ') }} грн</td>
                @can('tickets.view-all')<td>{{ $ticket->user->email }}</td>@endcan
            </tr>
        @empty
            <tr><td colspan="7">Квитків немає.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $tickets->links() }}
@endsection

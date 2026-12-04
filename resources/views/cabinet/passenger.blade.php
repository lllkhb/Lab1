@extends('layouts.app')
@section('title', 'Особистий кабінет')
@section('content')
    <h1>Особистий кабінет</h1>
    <p>Вітаємо, {{ auth()->user()->name }}! Ваші куплені квитки:</p>

    <table>
        <thead><tr><th>№</th><th>Рейс</th><th>Виліт</th><th>Місце</th><th>Ціна</th></tr></thead>
        <tbody>
        @forelse ($tickets as $ticket)
            <tr>
                <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->id }}</a></td>
                <td>{{ $ticket->flight->departure_airport }} → {{ $ticket->flight->arrival_airport }}</td>
                <td>{{ $ticket->flight->departure_date->format('d.m.Y') }} {{ substr($ticket->flight->departure_time, 0, 5) }}</td>
                <td>{{ $ticket->seat_number }}</td>
                <td>{{ number_format($ticket->price, 2, '.', ' ') }} грн</td>
            </tr>
        @empty
            <tr><td colspan="5">Ви ще не купили жодного квитка.</td></tr>
        @endforelse
        </tbody>
    </table>

    <p><a href="{{ route('flight.index') }}">Обрати рейс і купити квиток</a></p>
@endsection

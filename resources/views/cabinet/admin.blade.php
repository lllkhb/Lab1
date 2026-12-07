@extends('layouts.app')
@section('title', 'Кабінет адміністратора')
@section('content')
    <h1>Кабінет адміністратора</h1>
    <p>Користувачів: {{ $users }} · Рейсів: {{ $flights }} · Продано квитків: {{ $tickets }}
        · Дохід: {{ number_format($revenue, 2, '.', ' ') }} грн</p>

    <h2>Останні продажі</h2>
    <table>
        <thead><tr><th>№</th><th>Покупець</th><th>Рейс</th><th>Ціна</th></tr></thead>
        <tbody>
        @forelse ($latest as $ticket)
            <tr>
                <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->id }}</a></td>
                <td>{{ $ticket->user->email }}</td>
                <td>{{ $ticket->flight->departure_airport }} → {{ $ticket->flight->arrival_airport }}</td>
                <td>{{ number_format($ticket->price, 2, '.', ' ') }} грн</td>
            </tr>
        @empty
            <tr><td colspan="4">Продажів ще немає.</td></tr>
        @endforelse
        </tbody>
    </table>

    <p>
        <a href="{{ route('flight.admin') }}">Рейси</a> ·
        <a href="{{ route('filters.index') }}">Мітки блогу</a> ·
        <a href="{{ route('users.index') }}">Користувачі й ролі</a> ·
        <a href="{{ route('stats.pages') }}">Статистика</a>
    </p>
@endsection

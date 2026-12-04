@extends('layouts.app')
@section('title', 'Квиток №' . $ticket->id)
@section('content')
    <h1>Квиток №{{ $ticket->id }}</h1>
    <p><strong>Рейс:</strong> {{ $ticket->flight->departure_airport }} → {{ $ticket->flight->arrival_airport }}</p>
    <p><strong>Виліт:</strong> {{ $ticket->flight->departure_date->format('d.m.Y') }} о {{ substr($ticket->flight->departure_time, 0, 5) }}</p>
    <p><strong>Тариф:</strong> {{ $ticket->tariff->name }} ({{ $ticket->tariff->class_name }}, {{ $ticket->tariff->baggage }})</p>
    <p><strong>Місце:</strong> {{ $ticket->seat_number }}</p>
    <p><strong>Ціна:</strong> {{ number_format($ticket->price, 2, '.', ' ') }} грн</p>
    @can('tickets.view-all')
        <p><strong>Покупець:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})</p>
    @endcan
    <a href="{{ route('tickets.index') }}">← До списку квитків</a>
@endsection

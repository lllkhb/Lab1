@extends('layouts.app')
@section('title', 'Купівля квитка')
@section('content')
    <h1>Купівля квитка: {{ $flight->departure_airport }} → {{ $flight->arrival_airport }}</h1>
    <p>Виліт {{ $flight->departure_date->format('d.m.Y') }} о {{ substr($flight->departure_time, 0, 5) }}</p>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('tickets.store', $flight) }}">
        @csrf
        <label for="tariff_id">Тариф</label>
        <select id="tariff_id" name="tariff_id">
            @foreach ($flight->tariffs as $tariff)
                <option value="{{ $tariff->id }}" @selected(old('tariff_id') == $tariff->id)>
                    {{ $tariff->name }} ({{ $tariff->baggage }}) — {{ number_format($tariff->pivot->price, 2, '.', ' ') }} грн
                </option>
            @endforeach
        </select>

        <label for="seat_number">Місце (напр. 12A)</label>
        <input type="text" id="seat_number" name="seat_number" maxlength="3" value="{{ old('seat_number') }}">
        @if ($taken)
            <p>Зайняті місця: {{ implode(', ', $taken) }}</p>
        @endif

        <button type="submit">Купити</button>
    </form>
@endsection

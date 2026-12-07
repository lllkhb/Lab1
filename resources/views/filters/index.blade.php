@extends('layouts.app')

@section('title', 'Довідник міток')

@section('content')
    <h1>Довідник міток</h1>

    <p>
        <a href="{{ route('filters.create') }}" class="btn-primary">Додати мітку</a>
    </p>

    <table>
        <thead>
        <tr>
            <th>Назва</th>
            <th>Опис</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($filters as $filter)
            <tr>
                <td><strong>{{ $filter->filter_name }}</strong></td>
                <td>{{ $filter->filter_description ?: '—' }}</td>
                <td>
                    <a href="{{ route('filters.edit', $filter) }}">Редагувати</a>

                    <form action="{{ route('filters.destroy', $filter) }}" method="POST"
                          onsubmit="return confirm('Ви дійсно бажаєте видалити цю мітку?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">Міток ще немає. Додайте першу кнопкою вище.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection

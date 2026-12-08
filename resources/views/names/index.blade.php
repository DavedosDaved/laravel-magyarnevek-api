@extends('layouts.app')

@section('title', 'Nevek')

@section('content')
    <h1>Nevek</h1>

    <form method="GET" action="{{ route('names.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Keresés a nevek között">
        <select name="sex">
            <option value="">Mindegy</option>
            <option value="1" @selected(request('sex') == '1')>Férfi</option>
            <option value="2" @selected(request('sex') == '2')>Női</option>
            <option value="3" @selected(request('sex') == '3')>Uniszex</option>
        </select>
        <button>Keresés</button>
    </form>

    <ul>
        @forelse($entities as $entity)
            <li>
                <a href="{{ route('names.show', $entity->name) }}">{{ $entity->name }}</a>
                ({{ [1 => 'férfi', 2 => 'női', 3 => 'uniszex'][$entity->sex ?? 0] ?? '-' }})
            </li>
        @empty
            <li>Nincs találat.</li>
        @endforelse
    </ul>

    @if($nextPageToken)
        <p>
            <a href="{{ route('names.index', array_merge(request()->only('search', 'sex'), ['pageToken' => $nextPageToken])) }}">Következő oldal</a>
        </p>
    @endif
@endsection

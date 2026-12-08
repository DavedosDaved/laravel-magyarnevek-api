@extends('layouts.app')

@section('title', $letter . ' betűvel kezdődő nevek')

@section('content')
    <h1>{{ $letter }} betűvel kezdődő nevek</h1>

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
        <p><a href="{{ route('firstletters.show', ['letter' => $letter, 'pageToken' => $nextPageToken]) }}">Következő oldal</a></p>
    @endif

    <p><a href="{{ route('firstletters.index') }}">Vissza a kezdőbetűkhöz</a></p>
@endsection

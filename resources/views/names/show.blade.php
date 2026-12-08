@extends('layouts.app')

@section('title', $entity->name)

@section('content')
    <h1>{{ $entity->name }}</h1>

    <p>Nem: {{ [1 => 'férfi', 2 => 'női', 3 => 'uniszex'][$entity->sex ?? 0] ?? '-' }}</p>
    <p>Kiejtés: {{ $entity->phonetic ?? '-' }}</p>
    <p>Anyakönyvezhető: {{ ($entity->certificate ?? false) ? 'igen' : 'nem' }}</p>
    <p>Leírás: {{ $entity->description ?? '-' }}</p>

    <h2>Névnapok</h2>
    <ul>
        @forelse($namedays as $day)
            <li>{{ $day->hu }}@if($day->main ?? false) (fő névnap)@endif</li>
        @empty
            <li>Nincs adat.</li>
        @endforelse
    </ul>

    <p><a href="{{ route('names.index') }}">Vissza a nevekhez</a></p>
@endsection

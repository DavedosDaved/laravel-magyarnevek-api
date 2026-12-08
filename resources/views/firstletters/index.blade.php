@extends('layouts.app')

@section('title', 'Kezdőbetűk')

@section('content')
    <h1>Kezdőbetűk</h1>

    <div class="letters">
        @foreach($letters as $letter)
            <a href="{{ route('firstletters.show', $letter) }}">{{ $letter }}</a>
        @endforeach
    </div>
@endsection

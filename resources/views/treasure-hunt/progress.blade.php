@extends('layouts.app')

@section('content')
    <h1>User Progress</h1>
    <ul>
        @foreach($progress as $item)
            <li>{{ $item->treasureHunt->name }} - Clue {{ $item->current_clue_id }} unlocked</li>
        @endforeach
    </ul>
@endsection
